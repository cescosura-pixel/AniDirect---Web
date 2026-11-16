<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Trusted way to create accounts WITH roles (never through a public form).
     * Local test passwords only - change them for any real deployment.
     */
    public function run(): void
    {
        $accounts = [
            ['Juan Dela Cruz',   'DA - Municipal Agriculture Office', 'admin@anidirect.test', User::ROLE_ADMIN],
            ['Maria Santos',     'Madrid Farmers Cooperative',        'coop@anidirect.test',  User::ROLE_COOP],
            ['Pedro Reyes',      'DepEd Division of Surigao City',    'buyer@anidirect.test', User::ROLE_BUYER],
        ];

        foreach ($accounts as [$name, $org, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            // forceFill is intentional: 'role' is not mass-assignable.
            $user->forceFill([
                'name'         => $name,
                'organization' => $org,
                'password'     => 'Password123!', // hashed automatically by the model cast
                'role'         => $role,
            ])->save();
        }
    }
}
