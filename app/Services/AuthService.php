<?php

namespace App\Services;

use App\Models\EmployerProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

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

    public function login(array $data): array
    {
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'meassage' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken($data['device_name'])->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];

    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
