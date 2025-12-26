<?php
// File untuk test koneksi database
// Jalankan dengan: php test_database.php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Test koneksi database
    $connection = DB::connection();
    $pdo = $connection->getPdo();
    
    echo "✅ Koneksi database berhasil!\n";
    echo "Database: " . config('database.default') . "\n";
    
    if (config('database.default') === 'sqlite') {
        echo "File SQLite: " . database_path('database.sqlite') . "\n";
    } else {
        echo "Host: " . config('database.connections.' . config('database.default') . '.host') . "\n";
        echo "Database: " . config('database.connections.' . config('database.default') . '.database') . "\n";
    }
    
    // Test query sederhana
    $users = DB::table('users')->count();
    echo "Total users: " . $users . "\n";
    
} catch (Exception $e) {
    echo "❌ Error koneksi database: " . $e->getMessage() . "\n";
}