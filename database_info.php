<?php
// Script untuk melihat informasi database
// Jalankan dengan: php artisan tinker --execute="include 'database_info.php'"

echo "=== INFORMASI DATABASE SIAKAD ===\n\n";

echo "Koneksi: " . config('database.default') . "\n";

// Daftar tabel
$tables = DB::select('SELECT name FROM sqlite_master WHERE type="table"');
echo "\nDaftar Tabel:\n";
foreach ($tables as $table) {
    if ($table->name !== 'sqlite_sequence') {
        $count = DB::table($table->name)->count();
        echo "- {$table->name}: {$count} records\n";
    }
}

// Statistik data
echo "\n=== STATISTIK DATA ===\n";
echo "Total Users: " . DB::table('users')->count() . "\n";
echo "Total Siswa: " . DB::table('siswa')->count() . "\n";
echo "Total Guru: " . DB::table('guru')->count() . "\n";
echo "Total Kelas: " . DB::table('kelas')->count() . "\n";
echo "Total Jurusan: " . DB::table('jurusan')->count() . "\n";
echo "Total Mata Pelajaran: " . DB::table('mata_pelajaran')->count() . "\n";