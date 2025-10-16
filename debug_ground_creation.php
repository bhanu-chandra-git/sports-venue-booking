<?php
/**
 * Debug script for ground creation issues
 * Run this from the command line: php debug_ground_creation.php
 */

require_once 'vendor/autoload.php';

use App\Models\Venue;
use App\Models\Sport;
use App\Models\Ground;

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Ground Creation Debug Script ===\n\n";

// 1. Check if venues exist
echo "1. Checking venues...\n";
$venues = Venue::where('is_active', true)->get();
echo "   Active venues found: " . $venues->count() . "\n";
if ($venues->count() > 0) {
    echo "   First venue: " . $venues->first()->name . " (ID: " . $venues->first()->id . ")\n";
} else {
    echo "   ERROR: No active venues found!\n";
    echo "   Please create a venue first or run the seeders.\n";
    exit(1);
}

// 2. Check if sports exist
echo "\n2. Checking sports...\n";
$sports = Sport::where('is_active', true)->get();
echo "   Active sports found: " . $sports->count() . "\n";
if ($sports->count() > 0) {
    echo "   Available sports: " . $sports->pluck('name')->implode(', ') . "\n";
} else {
    echo "   ERROR: No active sports found!\n";
    echo "   Please create sports first or run the seeders.\n";
    exit(1);
}

// 3. Test ground creation
echo "\n3. Testing ground creation...\n";
try {
    $testData = [
        'venue_id' => $venues->first()->id,
        'name' => 'Test Ground - ' . date('Y-m-d H:i:s'),
        'description' => 'Test ground created by debug script',
        'surface_type' => 'Artificial Turf',
        'length' => 100.00,
        'width' => 50.00,
        'hourly_rate' => 1500.00,
        'available_sports' => [$sports->first()->id],
        'facilities' => ['Floodlights', 'Scoreboard'],
        'is_active' => true
    ];

    echo "   Creating ground with data:\n";
    foreach ($testData as $key => $value) {
        if (is_array($value)) {
            echo "   - $key: " . json_encode($value) . "\n";
        } else {
            echo "   - $key: $value\n";
        }
    }

    $ground = Ground::create($testData);
    echo "\n   SUCCESS: Ground created with ID: " . $ground->id . "\n";
    
    // Verify the ground was saved correctly
    $savedGround = Ground::find($ground->id);
    echo "   Verification: Ground name = " . $savedGround->name . "\n";
    echo "   Verification: Available sports = " . json_encode($savedGround->available_sports) . "\n";
    echo "   Verification: Facilities = " . json_encode($savedGround->facilities) . "\n";

} catch (\Exception $e) {
    echo "   ERROR: Failed to create ground\n";
    echo "   Exception: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    
    if ($e instanceof \Illuminate\Database\QueryException) {
        echo "   SQL Error: " . $e->errorInfo[2] ?? 'Unknown SQL error' . "\n";
    }
}

// 4. Check database connection
echo "\n4. Database connection test...\n";
try {
    $connection = \DB::connection();
    $pdo = $connection->getPdo();
    echo "   Database connected successfully\n";
    echo "   Database name: " . $connection->getDatabaseName() . "\n";
    
    // Check if grounds table exists
    $tables = \DB::select("SHOW TABLES LIKE 'grounds'");
    if (count($tables) > 0) {
        echo "   Grounds table exists\n";
        
        // Check table structure
        $columns = \DB::select("DESCRIBE grounds");
        echo "   Table columns:\n";
        foreach ($columns as $column) {
            echo "     - {$column->Field} ({$column->Type})\n";
        }
    } else {
        echo "   ERROR: Grounds table does not exist!\n";
        echo "   Please run: php artisan migrate\n";
    }
    
} catch (\Exception $e) {
    echo "   ERROR: Database connection failed\n";
    echo "   Exception: " . $e->getMessage() . "\n";
}

echo "\n=== Debug Complete ===\n";
echo "If you see any errors above, please fix them before trying to create grounds through the web interface.\n";
