<?php

namespace App\Services;

use App\Models\EmployerProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AuthService
{
    public function register(array $data): array
    {
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'user_type' => $data['user_type'],
            ]);
            if ($user->user_type == 'employer') {
                EmployerProfile::create([
                    'user_id' => $user->id,
                    'company_name' => $data['company_name'],
                ]);
            }

            return $user;
        });
        $token = $user->createToken($data['device_name'])->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
