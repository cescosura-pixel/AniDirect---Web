<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/** Authentication and public registration operations. */
class AuthService
{
    /**
     * Try to sign in. The role is NOT taken from the form; it comes from the users table.
     */
    public function attempt(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    /**
     * Create a publicly-registered account. The role must already be validated
     * against User::PUBLIC_ROLES by the caller.
     */
    public function register(array $data): User
    {
        $user = new User([
            'name'         => $data['name'],
            'organization' => $data['organization'],
            'email'        => $data['email'],
            'password'     => $data['password'],
        ]);
        $user->role = $data['role']; // set explicitly after validation (not mass-assigned)
        $user->save();

        return $user;
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
