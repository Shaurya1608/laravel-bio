<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .email-body { padding: 20px; border: 1px solid #eee; max-width: 600px; }
        .btn {
            display: inline-block;
            padding: 12px 28px;
            background-color: #2e7d32;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 16px;
        }
    </style>
</head>
@php
    extract($details);
    $slug = $main_category === 'Exhibition' ? 'exhibition-access' : 'delegate-access';
    $paymentUrl = url("{$slug}") . "?id={$id}&pn=2";
@endphp
<body>
    <div class="email-body">
        {!! $mess !!}

        <p>Your details have been recorded. Please continue to the payment page to complete your registration.</p>

        <a href="{{ $paymentUrl }}" class="btn">Proceed to Payment</a>
    </div>
</body>
</html>