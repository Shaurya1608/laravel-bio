<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .email-wrapper { background-color: #f4f4f4; padding: 30px; }
        .email-body { background: #fff; padding: 30px; max-width: 600px; margin: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #2c7be5; margin-bottom: 5px; }
        .section-title { font-weight: bold; font-size: 16px; margin: 20px 0 10px; border-bottom: 2px solid #2c7be5; padding-bottom: 5px; color: #2c7be5; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 10px 14px; border: 1px solid #eee; font-size: 14px; }
        td:first-child { background-color: #f9f9f9; font-weight: bold; width: 55%; }
        .total-row td { background-color: #2c7be5; color: #fff; font-weight: bold; font-size: 15px; }
        .subtotal-row td { background-color: #f0f0f0; }
        .discount-row td { background-color: #f0fff4; }
        .discount-row td:first-child { color: #065f46; }
        .discount-row td:last-child { color: #16a34a; font-weight: bold; }
        .gst-row td { background-color: #fffbeb; }
        .original-row td { background-color: #f9f9f9; }
        .savings-box { margin-top: 12px; background: #f0fff4; border: 1px dashed #86efac; border-radius: 6px; padding: 12px 16px; font-size: 13px; color: #065f46; }
        .savings-box b { font-size: 15px; }
        .status { color: green; font-weight: bold; }
        .help-box { margin-top: 25px; background: #f0f7ff; border-left: 4px solid #2c7be5; padding: 15px 20px; border-radius: 4px; font-size: 14px; }
        .footer { margin-top: 20px; font-size: 12px; color: #aaa; text-align: center; }
        .badge { padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-free { background: #d1fae5; color: #065f46; }
        .badge-discount { background: #dbeafe; color: #1e40af; }
    </style>
</head>

@php
    extract($details);

    $gstRate        = 0.18;
    $couponDiscount = $coupon_discount ?? 0;    // ← fix here
    $isFreeCoupon   = $is_free_coupon  ?? false; // ← this was already correct
    $couponCode     = $coupon_used     ?? null;

    $taxableSubtotal = round($total_amount / (1 + $gstRate), 2);
    $gstAmount       = round($total_amount - $taxableSubtotal, 2);

    $originalAmount  = $couponDiscount > 0
                        ? round($taxableSubtotal / (1 - $couponDiscount / 100), 2)
                        : $taxableSubtotal;

    $discountAmt     = round($originalAmount - $taxableSubtotal, 2);
    $grandTotal      = $total_amount;

    $qty        = (isset($quantity) && $quantity > 0) ? $quantity : 1;
    $totalUnits = ($exhibition_qty + $trading_qty + $meeting_qty);
@endphp

<body>
    <div class="email-wrapper">
        <div class="email-body">

            <h2>Registration Confirmed 🎉</h2>
            <p>Dear <b>{{ $contactPerson }}</b>,</p>
            <p>Thank you for choosing <b>{{ $companyName }}</b>. We are pleased to confirm that your registration has been successfully processed and your payment has been received.</p>

            {{-- ── Order Details ─────────────────────────────────────────────── --}}
            <div class="section-title">Order Details</div>
            <table>

                @if(!$is_delegate)
                    {{-- Original price per item (before discount) --}}
                    @if($exhibition_qty > 0)
                    <tr class="original-row">
                        <td>Exhibition Stall &nbsp;<small style="font-weight:normal;color:#666;">(Qty: {{ $exhibition_qty }})</small></td>
                        <td>INR {{ $totalUnits > 0 ? number_format($originalAmount / $totalUnits * $exhibition_qty, 2) : number_format($originalAmount, 2) }}</td>
                    </tr>
                    @endif

                    @if($trading_qty > 0)
                    <tr class="original-row">
                        <td>Trading Table &nbsp;<small style="font-weight:normal;color:#666;">(Qty: {{ $trading_qty }})</small></td>
                        <td>INR {{ $totalUnits > 0 ? number_format($originalAmount / $totalUnits * $trading_qty, 2) : number_format($originalAmount, 2) }}</td>
                    </tr>
                    @endif

                    @if($meeting_qty > 0)
                    <tr class="original-row">
                        <td>Meeting Room &nbsp;<small style="font-weight:normal;color:#666;">(Qty: {{ $meeting_qty }})</small></td>
                        <td>INR {{ $totalUnits > 0 ? number_format($originalAmount / $totalUnits * $meeting_qty, 2) : number_format($originalAmount, 2) }}</td>
                    </tr>
                    @endif

                @else
                    {{-- Delegate Pass --}}
                    <tr class="original-row">
                        <td>{{ $typeLabel }} &nbsp;<small style="font-weight:normal;color:#666;">(Qty: {{ $qty }})</small></td>
                        <td>INR {{ number_format($originalAmount, 2) }}</td>
                    </tr>
                @endif

                {{-- Original Total --}}
                <tr class="subtotal-row">
                    <td>Original Amount</td>
                    <td>INR {{ number_format($originalAmount, 2) }}</td>
                </tr>

                {{-- Discount row --}}
                @if(!empty($couponCode))
                <tr class="discount-row">
                    <td>
                        Discount — Coupon: <b>{{ strtoupper($couponCode) }}</b>
                        @if($isFreeCoupon)
                            &nbsp;<span class="badge badge-free">FREE ACCESS</span>
                        @elseif($couponDiscount > 0)
                            &nbsp;<span class="badge badge-discount">{{ $couponDiscount }}% OFF</span>
                        @endif
                    </td>
                    <td>
                        @if($isFreeCoupon)
                            − INR {{ number_format($originalAmount, 2) }}
                        @elseif($couponDiscount > 0)
                            − INR {{ number_format($discountAmt, 2) }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @endif

                {{-- Subtotal after discount (taxable) --}}
                <tr class="subtotal-row">
                    <td>
                        Subtotal
                        @if(!empty($couponCode) && $couponDiscount > 0)
                            <small style="font-weight:normal;">(after {{ $couponDiscount }}% discount)</small>
                        @endif
                    </td>
                    <td>INR {{ number_format($taxableSubtotal, 2) }}</td>
                </tr>

                {{-- GST breakdown --}}
                <tr class="gst-row">
                    <td>
                        GST @ 18%
                        <br>
                        <small style="font-weight:normal;color:#888;">
                            CGST 9% — INR {{ number_format($gstAmount / 2, 2) }}
                            &nbsp;|&nbsp;
                            SGST 9% — INR {{ number_format($gstAmount / 2, 2) }}
                        </small>
                    </td>
                    <td style="vertical-align:top;">INR {{ number_format($gstAmount, 2) }}</td>
                </tr>

                {{-- Grand Total --}}
                <tr class="total-row">
                    <td>Grand Total &nbsp;<small style="font-weight:normal;opacity:0.85;">(incl. GST)</small></td>
                    <td>INR {{ number_format($grandTotal, 2) }}</td>
                </tr>

            </table>

            {{-- ── Savings box ───────────────────────────────────────────────── --}}
            @if(!empty($couponCode) && $couponDiscount > 0 && !$isFreeCoupon)
            <div class="savings-box">
                🎉 &nbsp;You saved <b>INR {{ number_format($discountAmt, 2) }}</b>
                @if($couponDiscount > 0)
                    ({{ $couponDiscount }}% discount)
                @endif
                using coupon <b>{{ strtoupper($couponCode) }}</b>!
            </div>
            @endif

            {{-- ── Payment Info ──────────────────────────────────────────────── --}}
            <div class="section-title">Payment Information</div>
            <table>
                <tr>
                    <td>Payment ID</td>
                    <td>{{ $payment_id }}</td>
                </tr>
                <tr>
                    <td>Payment Status</td>
                    <td class="status">{{ $status }}</td>
                </tr>
                @if(!empty($couponCode))
                <tr>
                    <td>Coupon Used</td>
                    <td>
                        {{ strtoupper($couponCode) }}
                        @if($isFreeCoupon)
                            &nbsp;<span class="badge badge-free">FREE</span>
                        @elseif($couponDiscount > 0)
                            &nbsp;<span class="badge badge-discount">{{ $couponDiscount }}% OFF</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Amount Saved</td>
                    <td style="color:green;font-weight:bold;">INR {{ number_format($discountAmt, 2) }}</td>
                </tr>
                @endif
            </table>

            {{-- ── Customer Info ─────────────────────────────────────────────── --}}
            <div class="section-title">Your Details</div>
            <table>
                <tr>
                    <td>Contact Person</td>
                    <td>{{ $contactPerson }}</td>
                </tr>
                <tr>
                    <td>Company Name</td>
                    <td>{{ $companyName }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $email }}</td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td>{{ $phone }}</td>
                </tr>
            </table>

            <p style="margin-top: 20px;">Our team will get in touch with you shortly. We look forward to seeing you at the event!</p>

            {{-- ── Help Box ───────────────────────────────────────────────────── --}}
            <div class="help-box">
                <b>Need help?</b><br>
                Please connect with <b>Yashasvi Sharma</b> at<br>
                📞 <a href="tel:+918527552425">+91-8527552425</a><br>
                📧 <a href="mailto:marketing@snailintegral.com">marketing@snailintegral.com</a>
            </div>

            <div class="footer">
                <p>This is an automated email. Please do not reply directly to this email.</p>
            </div>

        </div>
    </div>
</body>
</html>