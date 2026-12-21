<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class MigrateFreshController extends Controller
{
    public function freshMigrateAndSeed()
    {
        try {
            // Clear cache before migration
            Artisan::call('cache:clear');

            // Run the migration with the seed option
            Artisan::call('migrate:fresh', [
                '--seed' => true,
            ]);

            // Clear cache again to ensure everything is refreshed
            Artisan::call('cache:clear');

            // Optionally clear additional caches (if needed)
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            Artisan::call('storage:link');

            // Return a response or perform additional actions
            return response()->json(['message' => 'Cache cleared, database migrated, and seeded successfully.']);
        } catch (\Exception $e) {
            // Handle exceptions and return an error response
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
