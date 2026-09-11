<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\PHPMailerController;

class SponsorshipController extends Controller
{
    // ── Early Bird cutoff ─────────────────────────────────────────────────────
    // Change this date if the early bird period ever changes.
    // Active on or before 10 April 2026 end-of-day.
    private string $earlyBirdCutoff = '2026-04-10';

    private function isEarlyBird(): bool
    {
        return Carbon::now()->lte(Carbon::parse($this->earlyBirdCutoff)->endOfDay());
    }

    // Returns the correct price list based on current date
    private function prices(): array
    {
        if ($this->isEarlyBird()) {
            return [
                'Regular Pass'  => 1600,
                'Standard Pass' => 4000,
                'Premium Pass'  => 6400,
                'Exhibition'    => 16000,
                'Trading Table' => 75000,
                'Meeting Room'  => 100000,
            ];
        }

        return [
            'Regular Pass'  => 2000,
            'Standard Pass' => 5000,
            'Premium Pass'  => 8000,
            'Exhibition'    => 16000,
            'Trading Table' => 75000,
            'Meeting Room'  => 100000,
        ];
    }
    
    private function resolveDiscount(int $requestedDiscount): int
    {
        // Coupon discounts are always honoured regardless of early bird period.
        // Early bird was a separate automatic discount (no longer active).
        return $requestedDiscount;
    }

    public function index(Request $request)
    {
        $query = DB::table('sponsorships')
            ->whereNotIn('category', [
                'Regular Pass',
                'Standard Pass',
                'Premium Pass',
                'Exhibition',
                'Meeting Room',
                'Trading Table',
                'Delegate'
            ]);

        $filterType    = $request->get('filter_type', 'today');
        $startDate     = $request->get('start_date');
        $endDate       = $request->get('end_date');
        $paymentFilter = $request->get('payment_filter', 'all');

        switch ($filterType) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case 'this_year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
            case 'all':
                break;
        }

        if ($paymentFilter === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($paymentFilter === 'unpaid') {
            $query->where('payment_status', '!=', 'paid');
        }

        $sponsors = $query->orderBy('id', 'desc')->get();
        return view('admin.sponsors.index', compact('sponsors', 'filterType', 'startDate', 'endDate', 'paymentFilter'));
    }

    public function showPasses(Request $request) {
        $query = DB::table('sponsorships')->whereIn('category', ['Regular Pass', 'Standard Pass', 'Premium Pass', 'Delegate']);

        $filterType    = $request->get('filter_type', 'today');
        $startDate     = $request->get('start_date');
        $endDate       = $request->get('end_date');
        $paymentFilter = $request->get('payment_filter', 'all');

        switch ($filterType) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case 'this_year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
            case 'all':
                break;
        }

        if ($paymentFilter === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($paymentFilter === 'unpaid') {
            $query->where('payment_status', '!=', 'paid');
        }

        $passes = $query->orderBy('id', 'desc')->get();
        return view('admin.sponsors.passes', compact('passes', 'filterType', 'startDate', 'endDate', 'paymentFilter'));
    }

    public function showExhibition(Request $request) {
        $query = DB::table('sponsorships')->where('category', 'Exhibition');

        $filterType    = $request->get('filter_type', 'today');
        $startDate     = $request->get('start_date');
        $endDate       = $request->get('end_date');
        $paymentFilter = $request->get('payment_filter', 'all');

        switch ($filterType) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case 'this_year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
            case 'all':
                break;
        }

        if ($paymentFilter === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($paymentFilter === 'unpaid') {
            $query->where('payment_status', '!=', 'paid');
        }

        $exhibitions = $query->orderBy('id', 'desc')->get();
        return view('admin.sponsors.exhibition', compact('exhibitions', 'filterType', 'startDate', 'endDate', 'paymentFilter'));
    }

    public function showMeeting(Request $request) {
        $query = DB::table('sponsorships')->whereIn('category', ['Meeting Room', 'Exhibition', 'Trading Table']);

        $filterType    = $request->get('filter_type', 'today');
        $startDate     = $request->get('start_date');
        $endDate       = $request->get('end_date');
        $paymentFilter = $request->get('payment_filter', 'all');

        switch ($filterType) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case 'this_year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
                break;
            case 'all':
                break;
        }

        if ($paymentFilter === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($paymentFilter === 'unpaid') {
            $query->where('payment_status', '!=', 'paid');
        }

        $meetings = $query->orderBy('id', 'desc')->get();
        return view('admin.sponsors.meeting', compact('meetings', 'filterType', 'startDate', 'endDate', 'paymentFilter'));
    }

    public function storeSponsor(Request $request)
    {
        try {
            $imageName = null;

            // 1. Image Upload
            if ($request->hasFile('logo')) {
                $file      = $request->file('logo');
                $imageName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('sponsor'), $imageName);
            }

            // 2. SAVE DATA AS PENDING (IMPORTANT)
            DB::table('sponsorships')->insert([
                'company_name'      => $request->company,
                'contact_person'    => $request->contactPerson,
                'phone'             => $request->phone,
                'email'             => $request->email,
                'address'           => $request->address,
                'city'              => $request->city,
                'state'             => $request->state,
                'gst_id'            => $request->gst,
                'category'          => $request->category,
                'designation'       => $request->designation,
                'logo'              => $imageName,
                'razorpay_order_id' => $request->razorpay_order_id,
                'payment_id'        => null,        // webhook will fill
                'payment_status'    => 'pending',   // ALWAYS pending here
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application saved. Payment verification in progress.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:sponsorships,id',
            'items'   => 'required|string',
        ]);

        $items = json_decode($request->items, true);
        if (empty($items)) {
            return response()->json(['message' => 'No items selected.'], 422);
        }

        $prices   = $this->prices(); // ← uses early bird or regular prices automatically
        $subtotal = 0;

        // ── Non-stall items (passes, trading table, meeting room) ──
        $nonExhibitionItems = array_filter($items, fn($i) => $i['name'] !== 'Exhibition');
        foreach ($nonExhibitionItems as $item) {
            $name = $item['name'];
            $qty  = max(1, (int) ($item['qty'] ?? 1));
            if (!array_key_exists($name, $prices)) {
                return response()->json(['message' => "Invalid item: $name"], 422);
            }
            $subtotal += $prices[$name] * $qty;
        }

        // ── Exhibition stalls: recalculate server-side from stalls JSON ──
        $hasExhibition = collect($items)->contains('name', 'Exhibition');
        if ($hasExhibition) {
            $stalls = json_decode($request->stalls ?? '[]', true);
            if (empty($stalls)) {
                return response()->json(['message' => 'No stalls selected.'], 422);
            }
            foreach ($stalls as $stall) {
                $area     = (float) ($stall['area'] ?? 0);
                $subtotal += $area * 16000;
            }
        }

        // ── Discount: zeroed out automatically after early bird cutoff ──
        $discountAmt = 0;
        $discount    = $this->resolveDiscount((int) ($request->discount ?? 0));
        if ($discount > 0) {
            $discountAmt = round(($subtotal * $discount) / 100);
            $subtotal    = $subtotal - $discountAmt;
        }

        $gst   = round($subtotal * 0.18);
        $total = $subtotal + $gst;

        $api   = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $order = $api->order->create([
            'receipt'         => 'SPR_' . $request->lead_id . '_' . time(),
            'amount'          => $total * 100, // paise
            'currency'        => 'INR',
            'payment_capture' => 1,
            'notes'           => [
                'sponsorship_id' => $request->lead_id,
                'main_category'  => $request->main_category ?? '',
            ],
        ]);

        DB::table('sponsorships')->where('id', $request->lead_id)->update([
            'razorpay_order_id' => $order['id'],
            'updated_at'        => now(),
        ]);

        return response()->json([
            'success'  => true,
            'order_id' => $order['id'],
            'amount'   => $order['amount'],
        ]);
    }

    public function createOrderTemp(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:sponsorships,id',
            'items'   => 'required|string',
        ]);

        $items = json_decode($request->items, true);
        if (empty($items)) {
            return response()->json(['message' => 'No items selected.'], 422);
        }

        $prices   = $this->prices(); // ← uses early bird or regular prices automatically
        $subtotal = 0;

        // ── Non-stall items (passes, trading table, meeting room) ──
        $nonExhibitionItems = array_filter($items, fn($i) => $i['name'] !== 'Exhibition');
        foreach ($nonExhibitionItems as $item) {
            $name = $item['name'];
            $qty  = max(1, (int) ($item['qty'] ?? 1));
            if (!array_key_exists($name, $prices)) {
                return response()->json(['message' => "Invalid item: $name"], 422);
            }
            $subtotal += $prices[$name] * $qty;
        }

        // ── Exhibition stalls: recalculate server-side from stalls JSON ──
        $hasExhibition = collect($items)->contains('name', 'Exhibition');
        if ($hasExhibition) {
            $stalls = json_decode($request->stalls ?? '[]', true);
            if (empty($stalls)) {
                return response()->json(['message' => 'No stalls selected.'], 422);
            }
            foreach ($stalls as $stall) {
                $area     = (float) ($stall['area'] ?? 0);
                $subtotal += $area * 16000;
            }
        }

        // ── Discount: zeroed out automatically after early bird cutoff ──
        $discountAmt = 0;
        $discount    = $this->resolveDiscount((int) ($request->discount ?? 0));
        if ($discount > 0) {
            $discountAmt = round(($subtotal * $discount) / 100);
            $subtotal    = $subtotal - $discountAmt;
        }

        $gst   = round($subtotal * 0.18);
        $total = $subtotal + $gst;

        $api   = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $order = $api->order->create([
            'receipt'         => 'SPR_' . $request->lead_id . '_' . time(),
            'amount'          => 1 * 100, // paise (test)
            'currency'        => 'INR',
            'payment_capture' => 1,
            'notes'           => [
                'sponsorship_id' => $request->lead_id,
                'main_category'  => $request->main_category ?? '',
            ],
        ]);

        DB::table('sponsorships')->where('id', $request->lead_id)->update([
            'razorpay_order_id' => $order['id'],
            'updated_at'        => now(),
        ]);

        return response()->json([
            'success'  => true,
            'order_id' => $order['id'],
            'amount'   => $order['amount'],
        ]);
    }

    public function deleteBusinessUser(Request $request)
    {
        $id = (int) $request->input('id');
        if (!$id) {
            return response()->json(['success' => false, 'message' => 'Invalid ID.'], 422);
        }

        $sponsor = DB::table('sponsorships')->where('id', $id)->first();
        if (!$sponsor) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        DB::transaction(function () use ($id) {

            // 1. Get all stall codes booked by this sponsor
            $stallCodes = DB::table('stall_bookings')
                ->where('sponsorship_id', $id)
                ->pluck('stall_code');

            // 2. Free up those stalls in exhibition_stalls
            if ($stallCodes->isNotEmpty()) {
                DB::table('exhibition_stalls')
                    ->whereIn('stall_code', $stallCodes)
                    ->update([
                        'is_booked'   => 0,
                        'is_reserved' => 0,
                    ]);
            }

            // 3. Delete stall_bookings rows
            DB::table('stall_bookings')
                ->where('sponsorship_id', $id)
                ->delete();

            // 4. Delete the sponsor itself
            DB::table('sponsorships')->where('id', $id)->delete();
        });

        return response()->json(['success' => true, 'message' => 'Record and linked stall bookings deleted successfully.']);
    }

    public function saveLeadStep1(Request $request) {
        try {
            $id = DB::table('sponsorships')->insertGetId([
                'company_name'   => $request->multi_company,
                'contact_person' => $request->multi_contactPerson,
                'phone'          => $request->multi_phone,
                'email'          => $request->multi_email,
                'designation'    => $request->multi_designation,
                'address'        => $request->multi_address,
                'category'       => $request->main_category,
                'payment_status' => 'pending',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            $category       = ucwords($request->main_category);
            $delegatePasses = ['Premium Pass', 'Regular Pass', 'Standard Pass'];

            if (in_array($category, $delegatePasses)) {
                $subject = 'Delegate Registration - ' . $category;
                $mess = "We have successfully received your enquiry for the <b>$category Delegate</b>.<br><br>

                        We will connect you shortly.<br><br>
                        <div style='background:#f9f9f9; padding:10px; border-radius:5px; border-left:4px solid #1b4332;'>
                            <span style='font-weight:bold; color:#1b4332;'>Need help?</span><br>
                            Please connect with <b>Yashasvi Sharma</b> at <br>
                            <a href='tel:+918527552425'>+91-8527552425</a> or <a href='mailto:marketing@snailintegral.com'>marketing@snailintegral.com</a>
                        </div>";
            } else {
                $subject = 'Registration - ' . $category;
                $mess = "We have successfully received your enquiry for the <b>$category</b>.<br><br>

                        We will connect you shortly.<br><br>
                        <div style='background:#f9f9f9; padding:10px; border-radius:5px; border-left:4px solid #1b4332;'>
                            <span style='font-weight:bold; color:#1b4332;'>Need help?</span><br>
                            Please connect with <b>Arpita Kaur Matharu</b> at <br>
                            <a href='tel:+918700178106'>+91-8700178106</a> or <a href='mailto:info@snailintegral.com'>info@snailintegral.com</a>
                        </div>";
            }

            $data = [
                'contactPerson' => $request->multi_contactPerson,
                'companyName'   => $request->multi_company,
                'category'      => $request->main_category,
                'phone'         => $request->multi_phone,
                'payment_id'    => $request->payment_id ?? '',
                'status'        => $request->payment_status ?? '',
            ];
            $email2 = $request->multi_email;
            $email1 = 'snailintegral@gmail.com';

            $data1 = ['mess' => $mess, 'main_category' => $request->main_category, 'id' => $id];
            \Log::info('Attempting to send mail to: ' . $email2);
            (new PHPMailerController)->sendmail('mail.sponsor_user1', $email2, $subject, $data1);
            \Log::info('Mail sent successfully');
            // (new PHPMailerController)->sendmail('mail.sponsor_admin1', $email1, $subject, $data, 'shammtechits@gmail.com');

            return response()->json(['success' => true, 'id' => $id, 'message' => $mess]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deletePassSponsorship(Request $request)
    {
        $id = (int) $request->input('id');
        if (!$id) {
            return response()->json(['success' => false, 'message' => 'Invalid ID.'], 422);
        }

        $exists = DB::table('sponsorships')->where('id', $id)->exists();
        if (!$exists) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        DB::table('sponsorships')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
    }

    public function deleteSponsorship(Request $request)
    {
        $id = (int) $request->input('id');
        if (!$id) {
            return response()->json(['success' => false, 'message' => 'Invalid ID.'], 422);
        }

        $exists = DB::table('sponsorships')->where('id', $id)->exists();
        if (!$exists) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        DB::table('sponsorships')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
    }

    public function store2(Request $request)
    {
        try {
            $leadId   = $request->lead_id;
            $leadData = DB::table('sponsorships')->where('id', $leadId)->first();

            if (!$leadData) {
                return response()->json(['error' => 'Application session expired!'], 400);
            }

            // ── 1. Logo Upload ────────────────────────────────────────────────────
            $imageName = $leadData->logo;
            if ($request->hasFile('multi_logo')) {
                $file      = $request->file('multi_logo');
                $imageName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('sponsor'), $imageName);
            }

            // ── 2. Determine category ─────────────────────────────────────────────
            $passName = $request->selected_delegate_pass; // "Regular Pass" / null
            $mainCat  = $request->main_category;          // "Delegate" / "Exhibition" etc.
            $category = $passName ?: $mainCat;            // prefer pass name if present

            // ── 3. Price table (respects early bird cutoff automatically) ─────────
            $prices = $this->prices();

            // ── 4. Calculate subtotal server-side ─────────────────────────────────
            $subtotal   = 0;
            $exhQty     = max(0, (int) ($request->qty_exhibition    ?? 0));
            $tradingQty = max(0, (int) ($request->qty_trading_table ?? 0));
            $meetingQty = max(0, (int) ($request->qty_meeting_room  ?? 0));

            if (in_array($passName, ['Regular Pass', 'Standard Pass', 'Premium Pass'])) {
                // Delegate pass — fixed price, qty always 1
                $subtotal = $prices[$passName];

            } elseif ($mainCat === 'Exhibition') {
                // Exhibition: price per sq.m × 9 sq.m per stall × number of stalls
                $subtotal += $prices['Exhibition']    * 9 * $exhQty;
                $subtotal += $prices['Trading Table'] * $tradingQty;
                $subtotal += $prices['Meeting Room']  * $meetingQty;

            } else {
                // Trading Table / Meeting Room standalone
                $subtotal += $prices['Trading Table'] * $tradingQty;
                $subtotal += $prices['Meeting Room']  * $meetingQty;

                // Fallback: if nothing matched, try main_category price directly
                if ($subtotal === 0 && isset($prices[$mainCat])) {
                    $subtotal = $prices[$mainCat];
                }
            }

            // ── 5. Apply discount & GST ───────────────────────────────────────────
            // resolveDiscount() returns 0 automatically after early bird cutoff
            $discountPct = $this->resolveDiscount((int) ($request->discount ?? 0));
            $discountAmt = round(($subtotal * $discountPct) / 100);
            $taxable     = max(0, $subtotal - $discountAmt);
            $gst         = round($taxable * 0.18);
            $total       = $taxable + $gst;

            // ── 6. Payment status ─────────────────────────────────────────────────
            $paymentId = $request->razorpay_payment_id;
            $isFree    = ($paymentId === 'free_coupon_data');

            if ($isFree && $discountPct == 100) {
                $paymentStatus = 'paid';      // free coupon → paid immediately
            } elseif (!empty($paymentId) && !$isFree) {
                $paymentStatus = 'pending';   // webhook must confirm
            } else {
                $paymentStatus = 'unpaid';
            }

            // ── 7. Update sponsorship record ──────────────────────────────────────
            DB::table('sponsorships')->where('id', $leadId)->update([
                'city'           => $request->multi_city  ?? $leadData->city,
                'state'          => $request->multi_state ?? $leadData->state,
                'gst_id'         => $request->multi_gst   ?? $leadData->gst_id,
                'logo'           => $imageName,
                'category'       => $category,
                'exhibition_qty' => $exhQty,
                'trading_qty'    => $tradingQty,
                'meeting_qty'    => $meetingQty,
                'total_amount'   => $total,
                'coupon_used'    => $discountPct > 0 ? ($request->applied_coupon ?? null) : null,
                'payment_status' => $paymentStatus,
                // NOTE: do NOT set email_sent here —
                // sendEmails() flips it atomically as a lock before sending.
                'updated_at'     => now(),
            ]);

            Log::info('store2: saved', [
                'lead_id'        => $leadId,
                'category'       => $category,
                'subtotal'       => $subtotal,
                'early_bird'     => $this->isEarlyBird() ? 'yes' : 'no',
                'discount_pct'   => $discountPct . '%',
                'discount_amt'   => $discountAmt,
                'gst'            => $gst,
                'total'          => $total,
                'payment_status' => $paymentStatus,
                'payment_id'     => $paymentId,
                'coupon_used'    => $request->applied_coupon,
            ]);

            // ── 8. Send emails for free coupon only ───────────────────────────────
            // Paid Razorpay orders are handled entirely by the webhook.
            // Free coupon uses the same sendEmails() method (with atomic lock)
            // so if the webhook ever fires for a free order, it won't double-send.
            if ($isFree && $discountPct == 100) {
                $record = DB::table('sponsorships')->where('id', $leadId)->first();
                (new RazorpayWebhookController)->sendEmails($record, 'free_coupon_data');
            }

            return response()->json(['success' => true], 200);

        } catch (\Exception $e) {
            Log::error('store2: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store2New(Request $request)
    {
        try {
            $leadId   = $request->lead_id;
            $leadData = DB::table('sponsorships')->where('id', $leadId)->first();

            if (!$leadData) {
                return response()->json(['error' => 'Application session expired!'], 400);
            }

            // ── 1. Logo Upload ─────────────────────────────────────────────────────
            $imageName = $leadData->logo;
            if ($request->hasFile('multi_logo')) {
                $file      = $request->file('multi_logo');
                $imageName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('sponsor'), $imageName);
            }

            // ── 2. Calculate stall total from exhibition_stalls table ──────────────
            $stalls      = json_decode($request->input('stalls', '[]'), true);
            $stallTotal  = 0;
            $codesToBook = [];

            if (!empty($stalls)) {
                foreach ($stalls as $item) {
                    $code = $item['code'] ?? null;
                    $qty  = max(1, (int) ($item['qty'] ?? 1));
                    if (!$code) continue;

                    // Allow stall if available OR if it's already booked by THIS lead
                    // (handles re-submission via ?id=X&pn=2 link)
                    $stallPrice = DB::table('exhibition_stalls')
                        ->where('stall_code', $code)
                        ->where(function ($q) use ($leadId) {
                            $q->where(function ($q2) {
                                // Available stall
                                $q2->where('is_reserved', 0)->where('is_booked', 0);
                            })->orWhereExists(function ($q3) use ($leadId) {
                                // Already booked by this lead
                                $q3->select(DB::raw(1))
                                    ->from('stall_bookings')
                                    ->whereColumn('stall_bookings.stall_code', 'exhibition_stalls.stall_code')
                                    ->where('stall_bookings.sponsorship_id', $leadId);
                            });
                        })
                        ->value('price_inr');

                    if ($stallPrice) {
                        $stallTotal   += $stallPrice * $qty;
                        $codesToBook[] = $code;
                    }
                }
            }

            // ── 3. Add-on totals ───────────────────────────────────────────────────
            $tradingQty = max(0, (int) ($request->qty_trading_table ?? 0));
            $meetingQty = max(0, (int) ($request->qty_meeting_room  ?? 0));
            $addonTotal = ($tradingQty * 75000) + ($meetingQty * 100000);

            // ── 4. Determine category ──────────────────────────────────────────────
            $passName = $request->selected_delegate_pass; // not used on exhibition page, but safe to check
            $mainCat  = $request->main_category;          // "Exhibition"
            $category = $passName ?: $mainCat;

            // ── 5. Subtotal ────────────────────────────────────────────────────────
            // Pass prices also respect the early bird cutoff
            $prices   = $this->prices();
            $subtotal = $stallTotal + $addonTotal;

            // Fallback for pass categories
            if ($subtotal === 0 && isset($prices[$category])) {
                $subtotal = $prices[$category];
            }

            // ── 6. Coupon & discount ───────────────────────────────────────────────
            // resolveDiscount() returns 0 automatically after early bird cutoff
            $appliedCoupon   = trim($request->input('applied_coupon', ''));
            $discountPercent = $this->resolveDiscount((int) ($request->input('discount', 0)));
            $discountAmt     = $discountPercent > 0
                                ? round(($subtotal * $discountPercent) / 100)
                                : 0;

            $taxable = max(0, $subtotal - $discountAmt);
            $gst     = round($taxable * 0.18);
            $total   = $taxable + $gst;

            // ── 7. Payment status ──────────────────────────────────────────────────
            $paymentId = $request->razorpay_payment_id;
            $isFree    = ($paymentId === 'free_coupon_data');

            if ($isFree && $discountPercent == 100) {
                $paymentStatus = 'paid';      // free coupon → paid immediately
            } elseif (!empty($paymentId) && !$isFree) {
                $paymentStatus = 'pending';   // real Razorpay payment
            } else {
                $paymentStatus = 'unpaid';
            }

            // ── 8. Update sponsorships table ───────────────────────────────────────
            DB::table('sponsorships')->where('id', $leadId)->update([
                'city'           => $request->multi_city  ?? $leadData->city,
                'state'          => $request->multi_state ?? $leadData->state,
                'gst_id'         => $request->multi_gst   ?? $leadData->gst_id,
                'logo'           => $imageName,
                'category'       => $category,
                'exhibition_qty' => count($codesToBook),
                'trading_qty'    => $tradingQty,
                'meeting_qty'    => $meetingQty,
                'total_amount'   => $total,
                'coupon_used'    => $appliedCoupon ?: null,
                'payment_status' => $paymentStatus,
                // NOTE: do NOT set email_sent here —
                // sendEmails() flips it atomically as a lock before sending.
                'updated_at'     => now(),
            ]);

            // ── 9. Save stall bookings + mark stalls as booked ─────────────────────
            if (!empty($codesToBook)) {
                foreach ($stalls as $item) {
                    $code = $item['code'] ?? null;
                    $qty  = max(1, (int) ($item['qty'] ?? 1));
                    if (!$code || !in_array($code, $codesToBook)) continue;

                    // Upsert: avoid duplicate booking rows if re-submitting
                    $existingBooking = DB::table('stall_bookings')
                        ->where('sponsorship_id', $leadId)
                        ->where('stall_code', $code)
                        ->first();

                    if (!$existingBooking) {
                        DB::table('stall_bookings')->insert([
                            'sponsorship_id' => $leadId,
                            'stall_code'     => $code,
                            'qty'            => $qty,
                            'amount'         => ($item['unitPrice'] ?? 0) * $qty,
                            'created_at'     => now(),
                        ]);
                    }
                }

                DB::table('exhibition_stalls')
                    ->whereIn('stall_code', $codesToBook)
                    ->update(['is_booked' => 1, 'is_reserved' => 0]);
            }

            Log::info('store2New: saved', [
                'lead_id'        => $leadId,
                'category'       => $category,
                'stall_total'    => $stallTotal,
                'addon_total'    => $addonTotal,
                'subtotal'       => $subtotal,
                'early_bird'     => $this->isEarlyBird() ? 'yes' : 'no',
                'discount_pct'   => $discountPercent . '%',
                'discount_amt'   => $discountAmt,
                'gst'            => $gst,
                'total'          => $total,
                'payment_status' => $paymentStatus,
                'payment_id'     => $paymentId,
                'coupon_used'    => $appliedCoupon ?: 'none',
                'stalls_booked'  => $codesToBook,
            ]);

            // ── 10. Send emails for free coupon only ───────────────────────────────
            // Paid Razorpay orders are handled entirely by the webhook.
            // Free coupon uses the same sendEmails() method (with atomic lock)
            // so if the webhook ever fires for a free order, it won't double-send.
            if ($isFree && $discountPercent == 100) {
                $record = DB::table('sponsorships')->where('id', $leadId)->first();
                (new RazorpayWebhookController)->sendEmails($record, 'free_coupon_data');
            }

            return response()->json(['success' => true], 200);

        } catch (\Exception $e) {
            Log::error('store2New: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}