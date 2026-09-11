<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class PHPMailerController extends Controller
{
    /**
     * Returns both sender accounts from .env
     */
    private function getAllAccounts(): array
    {
        return [
            [
                'host'       => env('MAIL_HOST_1',        env('MAIL_HOST')),
                'username'   => env('MAIL_USERNAME_1',    env('MAIL_USERNAME')),
                'password'   => env('MAIL_PASSWORD_1',    env('MAIL_PASSWORD')),
                'encryption' => env('MAIL_ENCRYPTION_1',  env('MAIL_ENCRYPTION')),
                'port'       => env('MAIL_PORT_1',         env('MAIL_PORT')),
                'from'       => env('MAIL_FROM_ADDRESS_1', env('MAIL_FROM_ADDRESS')),
            ],
            [
                'host'       => env('MAIL_HOST_2',        env('MAIL_HOST')),
                'username'   => env('MAIL_USERNAME_2',    env('MAIL_USERNAME')),
                'password'   => env('MAIL_PASSWORD_2',    env('MAIL_PASSWORD')),
                'encryption' => env('MAIL_ENCRYPTION_2',  env('MAIL_ENCRYPTION')),
                'port'       => env('MAIL_PORT_2',         env('MAIL_PORT')),
                'from'       => env('MAIL_FROM_ADDRESS_2', env('MAIL_FROM_ADDRESS')),
            ],
        ];
    }

    /**
     * Configure a PHPMailer instance with a given account config.
     */
    private function configureMail(PHPMailer $mail, array $account): void
    {
        $mail->isSMTP();
        $mail->SMTPDebug  = false;
        $mail->Host       = $account['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $account['username'];
        $mail->Password   = $account['password'];
        $mail->SMTPSecure = $account['encryption'];
        $mail->Port       = $account['port'];
        $mail->setFrom($account['from'], 'Snail Integral');
        $mail->addReplyTo($account['from'], 'Snail Integral');
    }

    // =============== [ Email Test Route ] ===================
    public function email(Request $request)
    {
        $data = [
            'user_name' => $request->name  ?? 'ddd',
            'email'     => $request->email ?? 'test123@gmail.com',
            'password'  => '232323',
        ];

        $email   = $request->email ?? 'test123@gmail.com';
        $subject = 'Registration';
        $view    = 'mail.user_register';

        $result = $this->sendmail($view, $email, $subject, $data);

        return view('mail.check', ['details' => $data]);
    }

    // ========== [ Compose Email — fires from BOTH accounts ] ================
    public function sendmail($view, $email, $subject, $data, $ccmail = null): bool
    {
        require base_path("vendor/autoload.php");

        $anySuccess = false;

        foreach ($this->getAllAccounts() as $i => $account) {
            $mail = new PHPMailer(true);

            try {
                $this->configureMail($mail, $account);

                $mail->addAddress($email);

                if ($ccmail) {
                    $mail->addCC($ccmail);
                }

                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = view($view, ['details' => $data])->render();

                if ($mail->send()) {
                    $anySuccess = true;
                    \Log::info("Mail sent via account " . ($i + 1) . " ({$account['from']}) to {$email}");
                }

            } catch (Exception $e) {
                \Log::warning("Mail via account " . ($i + 1) . " ({$account['from']}) failed: " . $e->getMessage());
            }
        }

        return $anySuccess;
    }

    // ========== [ Sample Mail — fires from BOTH accounts ] ================
    public function sendsamplemail($view, $email, $name, $subject): bool
    {
        require base_path("vendor/autoload.php");

        $anySuccess = false;

        foreach ($this->getAllAccounts() as $i => $account) {
            $mail = new PHPMailer(true);

            try {
                $this->configureMail($mail, $account);

                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = view($view, ['name' => $name])->render();
                $mail->AltBody = strip_tags($mail->Body);

                if ($mail->send()) {
                    $anySuccess = true;
                    \Log::info("Sample mail sent via account " . ($i + 1) . " ({$account['from']}) to {$email}");
                }

            } catch (Exception $e) {
                \Log::warning("Sample mail via account " . ($i + 1) . " ({$account['from']}) failed: " . $e->getMessage());
            }
        }

        return $anySuccess;
    }

    // ========== [ Bulk Email — fires from BOTH accounts ] ================
    public function sendBulkEmail(Request $request)
    {
        if (!$request->has('emails') || empty($request->emails)) {
            return response()->json(['success' => false, 'message' => 'Recipients not selected.'], 400);
        }

        require base_path("vendor/autoload.php");

        $anySuccess = false;

        foreach ($this->getAllAccounts() as $i => $account) {
            $mail = new PHPMailer(true);

            try {
                $this->configureMail($mail, $account);

                $mail->addAddress($account['from']); // To = self, recipients go in BCC

                foreach ($request->emails as $recipientEmail) {
                    $mail->addBCC($recipientEmail);
                }

                $mail->isHTML(true);
                $mail->Subject = $request->subject;
                $mail->Body    = $request->message;
                $mail->AltBody = strip_tags($request->message);

                if ($mail->send()) {
                    $anySuccess = true;
                    \Log::info("Bulk mail sent via account " . ($i + 1) . " ({$account['from']})");
                }

            } catch (Exception $e) {
                \Log::warning("Bulk mail via account " . ($i + 1) . " ({$account['from']}) failed: " . $e->getMessage());
            }
        }

        if ($anySuccess) {
            return response()->json(['success' => true, 'message' => 'Bulk emails sent from both accounts.']);
        }

        return response()->json(['success' => false, 'message' => 'All accounts failed to send.'], 500);
    }
}