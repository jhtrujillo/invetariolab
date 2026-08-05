<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Configure old sqlite connection dynamically
config(['database.connections.sqlite_old' => [
    'driver' => 'sqlite',
    'url' => env('DATABASE_URL'),
    'database' => __DIR__.'/database/database.sqlite',
    'prefix' => '',
    'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
]]);

$tables = ['lab_inventories', 'lab_inventory_movements', 'lab_inventory_alert_emails'];

foreach ($tables as $table) {
    try {
        $data = DB::connection('sqlite_old')->table($table)->get();
        
        if ($data->count() > 0) {
            echo "Migrating {$data->count()} rows for $table...\n";
            // Convert objects to arrays
            $insertData = json_decode(json_encode($data), true);
            
            DB::connection('mysql')->table($table)->insert($insertData);
            echo "Done migrating $table.\n";
        } else {
            echo "No data found in $table.\n";
        }
    } catch (\Exception $e) {
        echo "Error migrating $table: " . $e->getMessage() . "\n";
    }
}

echo "Migration script completed.\n";
