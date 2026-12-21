<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class DbSeedController extends Controller
{
    public function seed()
    {
        Artisan::call('db:seed');
        return response()->json(['message' => 'Database seeding completed successfully.']);
    }
}
