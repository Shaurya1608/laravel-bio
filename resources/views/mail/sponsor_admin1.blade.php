<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sponsorship Confirmation</title>
</head>
@php
    extract($details);
@endphp
<body style="margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8f9fa;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f8f9fa;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">

                    <tr>
                        <td align="center" style="background-color: #1b5e20; padding: 50px 20px;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 30px; font-weight: 700; letter-spacing: -0.5px;">Success!</h1>
                            <p style="color: #e8f5e9; margin-top: 10px; font-size: 16px; opacity: 0.9;">Your application is confirmed.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 40px 30px 40px; color: #374151; line-height: 1.7;">
                            <h2 style="font-size: 20px; color: #111827; margin-top: 0;">Dear {{ $contactPerson }},</h2>
                            <p style="font-size: 16px; margin-bottom: 25px;">We are delighted to confirm that we have successfully received the sponsorship application from <strong>{{ $companyName }}</strong>.</p>

                            <div style="background-color: #f0fdf4; border: 1px solid #dcfce7; border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                                <h3 style="margin: 0 0 15px 0; color: #166534; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Application Summary</h3>
                                <table width="100%" style="font-size: 15px; color: #374151;">
                                    <tr>
                                        <td style="padding: 6px 0; color: #6b7280;"> Category:</td>
                                        <td style="padding: 6px 0; font-weight: 600; text-align: right;">{{ $category }}</td>
                                    </tr>
                                    
                                    <tr>
                                        <td style="padding: 6px 0; color: #6b7280;">Mobile:</td>
                                        <td style="padding: 6px 0; font-weight: 600; text-align: right;">{{ $phone }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #6b7280;">Date:</td>
                                        <td style="padding: 6px 0; font-weight: 600; text-align: right;">{{ date('d M, Y') }}</td>
                                    </tr>
                                </table>
                            </div>

                            <p style="margin-bottom: 20px;">Our team is currently reviewing your logo and company details. We will reach out to you within 24-48 hours for further coordination.</p>

                            <p style="margin-bottom: 40px;">If you have any questions, feel free to contact us at any time.</p>

                            <p style="margin: 0; color: #6b7280; font-size: 14px;">Best Regards,</p>
                            <p style="font-weight: 700; color: #1b5e20; margin-top: 5px; font-size: 16px;">Team Snail Integral</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #f3f4f6;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af; line-height: 1.5;">
                                &copy; {{ date('Y') }} Snail Integral. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
