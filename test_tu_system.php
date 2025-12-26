<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING TU SYSTEM FUNCTIONALITY ===\n\n";

try {
    // Test TU Dashboard Controller queries
    echo "1. Testing TU Dashboard Statistics...\n";
    
    $stats = [];
    $stats['total_siswa'] = DB::table('siswa')->where('status', 'active')->count();
    $stats['total_guru'] = DB::table('guru')->where('status', 'active')->count();
    $stats['total_kelas'] = DB::table('kelas')->where('status', 'active')->count();
    $stats['total_jurusan'] = DB::table('jurusan')->where('status', 'active')->count();
    
    echo "   - Total Siswa: {$stats['total_siswa']}\n";
    echo "   - Total Guru: {$stats['total_guru']}\n";
    echo "   - Total Kelas: {$stats['total_kelas']}\n";
    echo "   - Total Jurusan: {$stats['total_jurusan']}\n";
    
    echo "\n2. Testing TU Guru Controller query...\n";
    $guru = DB::table('guru')
        ->join('users', 'guru.user_id', '=', 'users.id')
        ->leftJoin('mata_pelajaran', 'guru.mata_pelajaran_id', '=', 'mata_pelajaran.id')
        ->select('guru.*', 'users.name', 'users.email', 'mata_pelajaran.nama_mapel')
        ->orderBy('users.name')
        ->get();
    
    echo "   - Found {$guru->count()} guru records\n";
    foreach ($guru as $g) {
        echo "     * {$g->name} - {$g->nama_mapel}\n";
    }
    
    echo "\n3. Testing TU Laporan Controller query...\n";
    $laporan = DB::table('laporan_akademik')
        ->leftJoin('kelas', 'laporan_akademik.kelas_id', '=', 'kelas.id')
        ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
        ->leftJoin('users', 'laporan_akademik.created_by', '=', 'users.id')
        ->select('laporan_akademik.*', 'kelas.nama_kelas', 'jurusan.nama_jurusan', 'users.name as created_by_name')
        ->orderBy('laporan_akademik.created_at', 'desc')
        ->get();
    
    echo "   - Found {$laporan->count()} laporan records\n";
    
    echo "\n4. Testing Jadwal Pelajaran with foreign keys...\n";
    $jadwal = DB::table('jadwal_pelajaran')
        ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
        ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
        ->join('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
        ->join('users', 'guru.user_id', '=', 'users.id')
        ->select('jadwal_pelajaran.*', 'kelas.nama_kelas', 'mata_pelajaran.nama_mapel', 'users.name as nama_guru')
        ->get();
    
    echo "   - Found {$jadwal->count()} jadwal records\n";
    
    echo "\n✅ All TU system queries working properly!\n";
    echo "\n=== DATABASE MIGRATION AND SETUP COMPLETED SUCCESSFULLY ===\n";
    echo "🎉 SIAKAD SMA OYA is ready to use!\n";
    echo "📍 Access: http://127.0.0.1:8000\n";
    echo "👤 Login credentials:\n";
    echo "   - Admin: admin@smaoya.sch.id / password\n";
    echo "   - Guru: guru@smaoya.sch.id / password\n";
    echo "   - Siswa: siswa@smaoya.sch.id / password\n";
    echo "   - TU: tu@smaoya.sch.id / password\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}