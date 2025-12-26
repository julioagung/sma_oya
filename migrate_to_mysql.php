<?php
// Script untuk migrasi data dari SQLite ke MySQL
// Jalankan dengan: php migrate_to_mysql.php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== MIGRASI DATA SQLITE KE MYSQL ===\n\n";

// Konfigurasi SQLite (sumber data)
config(['database.connections.sqlite_source' => [
    'driver' => 'sqlite',
    'database' => database_path('database.sqlite'),
    'prefix' => '',
    'foreign_key_constraints' => true,
]]);

// Daftar tabel yang akan dimigrasi (urutan penting karena foreign key)
$tables = [
    'roles',
    'users', 
    'tahun_ajaran',
    'jurusan',
    'mata_pelajaran',
    'kelas',
    'guru',
    'siswa',
    'jadwal_pelajaran',
    'nilai',
    'pengumuman',
    'laporan_akademik',
    'surat_keterangan'
];

$total_migrated = 0;

foreach ($tables as $table) {
    echo "Migrasi tabel: {$table}...\n";
    
    try {
        // Cek apakah tabel ada di SQLite
        $exists = DB::connection('sqlite_source')
            ->select("SELECT name FROM sqlite_master WHERE type='table' AND name=?", [$table]);
        
        if (empty($exists)) {
            echo "⚠️  {$table}: Tabel tidak ditemukan di SQLite\n";
            continue;
        }
        
        // Ambil data dari SQLite
        $data = DB::connection('sqlite_source')->table($table)->get();
        
        if ($data->count() > 0) {
            // Hapus data lama di MySQL (jika ada)
            DB::table($table)->truncate();
            
            // Insert data ke MySQL
            $chunks = $data->chunk(100); // Insert per 100 records
            foreach ($chunks as $chunk) {
                $insertData = $chunk->map(function ($item) {
                    return (array) $item;
                })->toArray();
                
                DB::table($table)->insert($insertData);
            }
            
            echo "✅ {$table}: " . $data->count() . " records berhasil dimigrasi\n";
            $total_migrated += $data->count();
        } else {
            echo "⚠️  {$table}: Tidak ada data untuk dimigrasi\n";
        }
        
    } catch (Exception $e) {
        echo "❌ {$table}: Error - " . $e->getMessage() . "\n";
    }
}

echo "\n=== RINGKASAN MIGRASI ===\n";
echo "Total records yang dimigrasi: {$total_migrated}\n";

// Verifikasi data di MySQL
echo "\n=== VERIFIKASI DATA DI MYSQL ===\n";
foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        echo "- {$table}: {$count} records\n";
    } catch (Exception $e) {
        echo "- {$table}: Error - " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Migrasi selesai! Silakan cek di phpMyAdmin: http://localhost/phpmyadmin\n";