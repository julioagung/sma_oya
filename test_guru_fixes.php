<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING GURU CONTROLLER FIXES ===\n\n";

try {
    // Test 1: Guru Kelas Query (GROUP BY fix)
    echo "1. Testing Guru Kelas Query...\n";
    
    $guru = DB::table('guru')->first();
    if ($guru) {
        $kelas = DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
            ->select('kelas.*', 'mata_pelajaran.nama_mapel', 'jurusan.nama_jurusan', 
                    DB::raw('COUNT(siswa.id) as total_siswa'))
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->groupBy('kelas.id', 'kelas.nama_kelas', 'kelas.tingkat', 'kelas.jurusan_id', 'kelas.tahun_ajaran_id', 
                     'kelas.wali_kelas_id', 'kelas.kapasitas', 'kelas.status', 'kelas.created_at', 'kelas.updated_at', 
                     'mata_pelajaran.nama_mapel', 'jurusan.nama_jurusan')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();
        
        echo "   ✅ Kelas query successful - Found {$kelas->count()} classes\n";
    } else {
        echo "   ⚠️  No guru found in database\n";
    }
    
    // Test 2: Guru Pengumuman Query (target column fix)
    echo "\n2. Testing Guru Pengumuman Query...\n";
    
    $pengumuman = DB::table('pengumuman')
        ->leftJoin('users', 'pengumuman.created_by', '=', 'users.id')
        ->select('pengumuman.*', 'users.name as created_by_name')
        ->where('pengumuman.is_active', true)
        ->where(function($query) {
            $query->where('pengumuman.target', 'semua')
                  ->orWhere('pengumuman.target', 'guru');
        })
        ->orderBy('pengumuman.is_urgent', 'desc')
        ->orderBy('pengumuman.created_at', 'desc')
        ->get();
    
    echo "   ✅ Pengumuman query successful - Found {$pengumuman->count()} announcements\n";
    
    // Test 3: Check pengumuman data
    echo "\n3. Checking Pengumuman Data...\n";
    $pengumumanData = DB::table('pengumuman')->get();
    foreach ($pengumumanData as $p) {
        echo "   - {$p->judul} (target: {$p->target})\n";
    }
    
    echo "\n✅ All Guru controller fixes working properly!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}