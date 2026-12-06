<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@skinforecast.test']);

        $admin->forceFill([
            'name' => 'Administrator',
            'password' => 'Admin12345',
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();
    }
}