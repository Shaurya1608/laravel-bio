<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Utility;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret    = config('services.razorpay.webhook_secret');

        Log::info('Razorpay Webhook Hit', [
            'signature_present' => !empty($signature),
            'payload_length'    => strlen($payload),
            'secret_loaded'     => !empty($secret),
        ]);

        try {
            // ── 1. Verify signature ───────────────────────────────────────────
            $utility = new Utility();
            $utility->verifyWebhookSignature($payload, $signature, $secret);

            $event     = json_decode($payload, true);
            $eventType = $event['event'] ?? 'unknown';

            Log::info('Razorpay Webhook Verified', ['event' => $eventType]);

            // ── 2. Route to correct handler ───────────────────────────────────
            match ($eventType) {
                'payment.captured' => $this->handleCaptured($event),
                'payment.failed'   => $this->handleFailed($event),
                'refund.created'   => $this->handleRefund($event),
                default            => Log::info('Webhook: unhandled event', ['event' => $eventType]),
            };

            // Always return 200 — otherwise Razorpay retries for 24 hours
            return response()->json(['status' => 'ok'], 200);

        } catch (SignatureVerificationError $e) {
            Log::error('Webhook Signature Failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid signature'], 400);

        } catch (\Exception $e) {
            Log::error('Webhook Server Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // payment.captured
    // ─────────────────────────────────────────────────────────────────────────
    private function handleCaptured(array $event): void
    {
        $payment   = $event['payload']['payment']['entity'];
        $orderId   = $payment['order_id'];
        $paymentId = $payment['id'];

        Log::info('Webhook: payment.captured', [
            'order_id'   => $orderId,
            'payment_id' => $paymentId,
        ]);

        // ── Skip free coupon payments — handled directly in store2/store2New ──
        if (empty($orderId) || str_starts_with($orderId, 'free_')) {
            Log::info('Webhook: skipping free coupon order', ['order_id' => $orderId]);
            return;
        }

        // ── Retry loop: wait for store2New() to fully save form data ──────────
        // store2New runs after payment in the browser — there can be a race
        $record      = null;
        $attempts    = 0;
        $maxAttempts = 10; // 10 × 3s = 30 seconds max wait

        while (!$record && $attempts < $maxAttempts) {
            $record = DB::table('sponsorships')
                ->where('razorpay_order_id', $orderId)
                ->where('total_amount', '>', 0)
                ->first();

            if (!$record) {
                $attempts++;
                Log::info("Webhook: waiting for record ({$attempts}/{$maxAttempts})", [
                    'order_id' => $orderId,
                ]);
                sleep(3);
            }
        }

        // ── Still not found after retries — save for manual reprocessing ──────
        if (!$record) {
            $anyRecord = DB::table('sponsorships')
                ->where('razorpay_order_id', $orderId)
                ->first();

            Log::warning('Webhook: record not found or total_amount=0 after retries', [
                'order_id'      => $orderId,
                'record_exists' => !is_null($anyRecord),
                'total_amount'  => $anyRecord->total_amount ?? 'N/A',
            ]);

            DB::table('failed_webhooks')->insertOrIgnore([
                'order_id'   => $orderId,
                'payment_id' => $paymentId,
                'payload'    => json_encode($payment),
                'reason'     => 'Record not found or total_amount=0 after ' . $maxAttempts . ' retries',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        // ── Idempotency guard ─────────────────────────────────────────────────
        // If already paid, only send email if not sent yet (atomic lock in sendEmails).
        if ($record->payment_status === 'paid') {
            Log::info('Webhook: record already marked paid', [
                'order_id'   => $orderId,
                'id'         => $record->id,
                'email_sent' => $record->email_sent,
            ]);

            if (!$record->email_sent) {
                Log::info('Webhook: email not sent yet — attempting now', ['id' => $record->id]);
                $record = DB::table('sponsorships')->where('id', $record->id)->first();
                $this->sendEmails($record, $paymentId);
            } else {
                Log::info('Webhook: email already sent, skipping', ['id' => $record->id]);
            }

            return;
        }

        // ── Mark as paid ──────────────────────────────────────────────────────
        DB::table('sponsorships')
            ->where('id', $record->id)
            ->update([
                'payment_id'     => $paymentId,
                'payment_status' => 'paid',
                'updated_at'     => now(),
            ]);

        Log::info('Webhook: Sponsorship marked PAID', [
            'id'         => $record->id,
            'order_id'   => $orderId,
            'payment_id' => $paymentId,
        ]);

        // ── Re-fetch fresh record for email ───────────────────────────────────
        $record = DB::table('sponsorships')->where('id', $record->id)->first();

        Log::info('Webhook: Record before email', [
            'total_amount'   => $record->total_amount,
            'exhibition_qty' => $record->exhibition_qty,
            'trading_qty'    => $record->trading_qty,
            'meeting_qty'    => $record->meeting_qty,
            'category'       => $record->category,
        ]);

        // ── Send emails ───────────────────────────────────────────────────────
        $this->sendEmails($record, $paymentId);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // payment.failed
    // ─────────────────────────────────────────────────────────────────────────
    private function handleFailed(array $event): void
    {
        $payment = $event['payload']['payment']['entity'];
        $orderId = $payment['order_id'];

        DB::table('sponsorships')
            ->where('razorpay_order_id', $orderId)
            ->where('payment_status', '!=', 'paid') // never overwrite paid
            ->update([
                'payment_status' => 'failed',
                'updated_at'     => now(),
            ]);

        Log::info('Webhook: payment marked FAILED', ['order_id' => $orderId]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // refund.created
    // ─────────────────────────────────────────────────────────────────────────
    private function handleRefund(array $event): void
    {
        $refund    = $event['payload']['refund']['entity'];
        $paymentId = $refund['payment_id'];

        DB::table('sponsorships')
            ->where('payment_id', $paymentId)
            ->update([
                'payment_status' => 'refunded',
                'updated_at'     => now(),
            ]);

        Log::info('Webhook: payment marked REFUNDED', ['payment_id' => $paymentId]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Send emails
    // ─────────────────────────────────────────────────────────────────────────
    public function sendEmails($record, string $paymentId): void
    {
        // ── ATOMIC LOCK — only one process can flip email_sent 0→1 ───────────
            $locked = DB::table('sponsorships')
                ->where('id', $record->id)
                ->where('email_sent', 0)
                ->update(['email_sent' => 1]);
            if (!$locked) {
                Log::info('sendEmails: lock not acquired — email already sent or being sent by another process', [
                    'id' => $record->id,
                ]);
                return;
            }
            Log::info('sendEmails: lock acquired, proceeding to send', ['id' => $record->id]);
    
            $category       = ucwords($record->category);
            $delegatePasses = ['Premium Pass', 'Regular Pass', 'Standard Pass'];
            $typeLabel      = in_array($category, $delegatePasses)
                ? "$category Delegate"
                : "$category Sponsorship";
    
            // ── Coupon fetch ──────────────────────────────────────────────────────
            $couponDiscount = 0;
            $isFreeByCode   = false;
            $couponCode     = $record->coupon_used ?? null;
    
            if ($couponCode) {
                $coupon = DB::table('coupons')
                    ->where('coupon_code', $couponCode)
                    ->first();
    
                if ($coupon) {
                    $couponDiscount = (int) $coupon->discount_value;
                    $isFreeByCode   = ($coupon->is_free === 'yes');
                }
            }
            // ─────────────────────────────────────────────────────────────────────
    
            $mailData = [
                'contactPerson'  => $record->contact_person,
                'companyName'    => $record->company_name,
                'category'       => $category,
                'typeLabel'      => $typeLabel,
                'phone'          => $record->phone,
                'email'          => $record->email,
                'payment_id'     => $paymentId,
                'total_amount'   => $record->total_amount,
                'status'         => 'Paid',
                'exhibition_qty' => $record->exhibition_qty ?? 0,
                'trading_qty'    => $record->trading_qty    ?? 0,
                'meeting_qty'    => $record->meeting_qty    ?? 0,
                'quantity'       => ($record->quantity ?? 0) > 0 ? $record->quantity : 1,
                'is_delegate'    => in_array($category, $delegatePasses),
                // ── Coupon fields ─────────────────────────────────────────────────
                'coupon_used'     => $couponCode,
                'coupon_discount' => $couponDiscount,
                'is_free_coupon'  => $isFreeByCode,
            ];
    
            Log::info('sendEmails: mailData prepared', $mailData);
    
            try {
                // ── Email to USER ─────────────────────────────────────────────────
                (new PHPMailerController)->sendmail(
                    'mail.sponsor_user',
                    $record->email,
                    'Registration Confirmed - ' . $category,
                    $mailData
                );
                // ── Email to ADMIN ────────────────────────────────────────────────
                (new PHPMailerController)->sendmail(
                    'mail.sponsor_admin',
                    'snailintegral@gmail.com',
                    'Registration Confirmed - ' . $category,
                    $mailData,
                    'shammtechits@gmail.com'
                );
                Log::info('sendEmails: emails sent successfully', ['email' => $record->email]);
    
            } catch (\Exception $mailEx) {
                // ── Roll back the lock so a retry can re-attempt sending ──────────
                DB::table('sponsorships')
                    ->where('id', $record->id)
                    ->update(['email_sent' => 0]);
                Log::error('sendEmails: email failed — lock released for retry', [
                    'error' => $mailEx->getMessage(),
                    'id'    => $record->id,
                ]);
            }
    }
}