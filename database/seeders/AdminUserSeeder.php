<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@ultrasolutions.co.tz')],
            ['name' => 'Ultra Solutions Admin', 'password' => env('ADMIN_PASSWORD', 'password')],
        );
    }
}
