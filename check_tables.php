<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING MYSQL DATABASE TABLES ===\n\n";

try {
    $tables = DB::select('SHOW TABLES');
    $database = config('database.connections.mysql.database');
    
    echo "Database: {$database}\n";
    echo "Tables found:\n";
    
    foreach ($tables as $table) {
        $tableName = $table->{"Tables_in_{$database}"};
        echo "- {$tableName}\n";
        
        // Check table structure for problematic tables
        if (in_array($tableName, ['jadwal_pelajaran', 'guru', 'kelas'])) {
            echo "  Structure:\n";
            $columns = DB::select("DESCRIBE {$tableName}");
            foreach ($columns as $column) {
                echo "    {$column->Field} ({$column->Type})\n";
            }
            echo "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}