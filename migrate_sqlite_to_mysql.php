<?php
// Script untuk migrasi data dari SQLite ke MySQL
// Jalankan dengan: php migrate_sqlite_to_mysql.php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== MIGRASI DATA SQLITE KE MYSQL ===\n\n";

// Backup konfigurasi MySQL
$mysql_config = [
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'siakad_sma_oya',
    'username' => 'root',
    'password' => '',
];

// Konfigurasi SQLite
$sqlite_config = [
    'driver' => 'sqlite',
    'database' => database_path('database.sqlite'),
];

try {
    // Koneksi ke SQLite
    config(['database.connections.sqlite_backup' => $sqlite_config]);
    
    // Koneksi ke MySQL
    config(['database.connections.mysql_new' => $mysql_config]);
    
    // Daftar tabel yang akan dimigrasi
    $tables = ['roles', 'users', 'jurusan', 'mata_pelajaran', 'kelas', 'guru', 'siswa'];
    
    foreach ($tables as $table) {
        echo "Migrasi tabel: {$table}...\n";
        
        try {
            // Ambil data dari SQLite
            $data = DB::connection('sqlite_backup')->table($table)->get()->toArray();
            
            if (count($data) > 0) {
                // Insert ke MySQL
                DB::connection('mysql_new')->table($table)->insert(json_decode(json_encode($data), true));
                echo "✅ {$table}: " . count($data) . " records berhasil dimigrasi\n";
            } else {
                echo "⚠️  {$table}: Tidak ada data\n";
            }
            
        } catch (Exception $e) {
            echo "❌ {$table}: Error - " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n✅ Migrasi selesai!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}