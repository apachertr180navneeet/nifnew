<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nifghatkopar.com'],
            [
                'name' => 'NIF Admin',
                'password' => 'Admin@123',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
