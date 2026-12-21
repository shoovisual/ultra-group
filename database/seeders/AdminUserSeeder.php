<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@ultrasolutions.co.tz'],
            [
                'name' => 'Ultra Admin',
                'email' => 'admin@ultrasolutions.co.tz',
                'email_verified_at' => now(),
                'password' => Hash::make('@UltrAdmin#64'),
                'remember_token' => str()->random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
