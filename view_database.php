<?php
// Script untuk melihat data database
// Jalankan dengan: php view_database.php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DATABASE SIAKAD SMA OYA ===\n\n";

// Informasi database
echo "Database: SQLite\n";
echo "File: " . database_path('database.sqlite') . "\n";
echo "Size: " . round(filesize(database_path('database.sqlite')) / 1024, 2) . " KB\n\n";

// Daftar tabel dan jumlah data
$tables = ['users', 'roles', 'siswa', 'guru', 'kelas', 'jurusan', 'mata_pelajaran', 'tahun_ajaran', 'nilai', 'pengumuman', 'surat_keterangan'];

echo "=== JUMLAH DATA PER TABEL ===\n";
foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        echo sprintf("%-20s: %d records\n", ucfirst($table), $count);
    } catch (Exception $e) {
        echo sprintf("%-20s: Table not found\n", ucfirst($table));
    }
}

echo "\n=== DATA USERS ===\n";
$users = DB::table('users')
    ->join('roles', 'users.role_id', '=', 'roles.id')
    ->select('users.name', 'users.email', 'roles.name as role')
    ->get();

foreach ($users as $user) {
    echo "- {$user->name} ({$user->email}) - Role: {$user->role}\n";
}

echo "\n=== DATA JURUSAN ===\n";
try {
    $jurusan = DB::table('jurusan')->get();
    foreach ($jurusan as $j) {
        echo "- {$j->nama_jurusan} ({$j->kode_jurusan})\n";
    }
} catch (Exception $e) {
    echo "Tabel jurusan belum ada\n";
}

echo "\n=== DATA KELAS ===\n";
try {
    $kelas = DB::table('kelas')
        ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
        ->select('kelas.nama_kelas', 'kelas.tingkat', 'jurusan.nama_jurusan', 'kelas.kapasitas')
        ->get();
    
    foreach ($kelas as $k) {
        echo "- {$k->nama_kelas} (Tingkat {$k->tingkat}) - {$k->nama_jurusan} - Kapasitas: {$k->kapasitas}\n";
    }
} catch (Exception $e) {
    echo "Tabel kelas belum ada atau kosong\n";
}

echo "\nSelesai!\n";