<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING TU GROUP BY FIXES ===\n\n";

try {
    // Test 1: TU Jurusan Query
    echo "1. Testing TU Jurusan Query...\n";
    
    $jurusan = DB::table('jurusan')
        ->leftJoin('kelas', 'jurusan.id', '=', 'kelas.jurusan_id')
        ->select('jurusan.*', DB::raw('COUNT(kelas.id) as total_kelas'))
        ->groupBy('jurusan.id', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan', 'jurusan.deskripsi', 'jurusan.status', 'jurusan.created_at', 'jurusan.updated_at')
        ->orderBy('jurusan.nama_jurusan')
        ->get();
    
    echo "   ✅ Jurusan query successful - Found {$jurusan->count()} jurusan\n";
    foreach ($jurusan as $j) {
        echo "     - {$j->nama_jurusan} ({$j->kode_jurusan}): {$j->total_kelas} kelas\n";
    }
    
    // Test 2: TU Kelas Query
    echo "\n2. Testing TU Kelas Query...\n";
    
    $kelas = DB::table('kelas')
        ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
        ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
        ->select('kelas.*', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan', DB::raw('COUNT(siswa.id) as total_siswa'))
        ->groupBy('kelas.id', 'kelas.nama_kelas', 'kelas.tingkat', 'kelas.jurusan_id', 'kelas.tahun_ajaran_id', 'kelas.wali_kelas_id', 'kelas.kapasitas', 'kelas.status', 'kelas.created_at', 'kelas.updated_at', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan')
        ->orderBy('kelas.tingkat')
        ->orderBy('kelas.nama_kelas')
        ->get();
    
    echo "   ✅ Kelas query successful - Found {$kelas->count()} kelas\n";
    foreach ($kelas as $k) {
        echo "     - {$k->nama_kelas} ({$k->nama_jurusan}): {$k->total_siswa} siswa\n";
    }
    
    echo "\n✅ All TU GROUP BY fixes working properly!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}