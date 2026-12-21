<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class MigrationController extends Controller
{
    public function migrate()
    {
        // Clear cache before migration
        Artisan::call('cache:clear');

        // Run the migration command
        Artisan::call('migrate', ['--force' => true]);
        return response()->json(['message' => 'Migration completed successfully.']);
    }
}
