<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
  </head>
   @php
        extract($details)
    @endphp
  <body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
      <tr>
        <td>
          <table width="600" align="center" cellpadding="0" cellspacing="0" style="background-color: #ffffff; padding: 30px; border-radius: 8px;">
            <tr>
              <td style="text-align: center; padding-bottom: 20px;">
                <h2 style="color: #333333; margin: 0;">Welcome to Our Snail!</h2>
              </td>
            </tr>
            <tr>
              <td style="font-size: 16px; color: #555555; line-height: 1.6;">
                <p>Dear <strong>{{$user_name??''}}</strong>,</p>
                <p>Thank you for registering with us. Your account has been created successfully. Below are your login details:</p>
                <table cellpadding="0" cellspacing="0" width="100%" style="margin-top: 20px;">
                  <tr>
                    <td style="padding: 8px 0;"><strong>Username:</strong></td>
                    <td style="padding: 8px 0; color: #333333;">{{$email??''}}</td>
                  </tr>
                  <tr>
                    <td style="padding: 8px 0;"><strong>Password:</strong></td>
                    <td style="padding: 8px 0; color: #333333;">{{$password??''}}</td>
                  </tr>
                </table>
                <p>If you did not register, please ignore this email.</p>
                <p>Best regards,<br><strong>Snail</strong></p>
              </td>
            </tr>
            <tr>
              <td style="text-align: center; font-size: 12px; color: #999999; padding-top: 30px;">
                © 2025 Snail Company. All rights reserved.
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>
