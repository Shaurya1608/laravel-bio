<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use App\Services\ActivityService;
use App\Http\Controllers\PHPMailerController;

class UsersImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure
{
    use Importable, SkipsFailures;

    public function model(array $row)
    {
        // 🔐 Generate password
        $plainPassword = rand(11111, 99999999);

        // ✅ Create user
        $user = new User([
            'name'     => $row['name'],
            'email'    => $row['email'],
            'password' => $plainPassword,
            'role_id'  => 3,
        ]);

        // 🔁 AFTER user is saved
        $user->saved(function ($u) use ($plainPassword) {

            // 📝 Activity log
            ActivityService::log(
                request()->portal_id ?? null,
                'Add',
                'users',
                ['old' => null, 'new' => $u]
            );

            // 📧 Send mail
            $mailData = [
                'user_name' => $u->name,
                'email'     => $u->email,
                'password'  => $plainPassword,
            ];

            (new PHPMailerController)->sendmail(
                'mail.user_register',
                $u->email,
                'Registration',
                $mailData
            );
        });

        return $user;
    }

    public function rules(): array
    {
        return [
            '*.name'  => 'required|string|max:255',
            '*.email' => 'required|email|unique:users,email',
        ];
    }
}
