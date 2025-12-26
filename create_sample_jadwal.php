<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CREATING SAMPLE JADWAL PELAJARAN ===\n\n";

try {
    // Get required data
    $guru = DB::table('guru')->first();
    $kelas = DB::table('kelas')->get();
    $mataPelajaran = DB::table('mata_pelajaran')->where('kode_mapel', 'MTK')->first();
    $tahunAjaran = DB::table('tahun_ajaran')->where('is_active', true)->first();
    
    if (!$guru || !$mataPelajaran || !$tahunAjaran || $kelas->count() == 0) {
        echo "❌ Missing required data:\n";
        echo "   - Guru: " . ($guru ? "✅" : "❌") . "\n";
        echo "   - Mata Pelajaran: " . ($mataPelajaran ? "✅" : "❌") . "\n";
        echo "   - Tahun Ajaran: " . ($tahunAjaran ? "✅" : "❌") . "\n";
        echo "   - Kelas: " . ($kelas->count() > 0 ? "✅ ({$kelas->count()})" : "❌") . "\n";
        return;
    }
    
    // Create sample jadwal for each kelas
    foreach ($kelas as $kelasItem) {
        $existing = DB::table('jadwal_pelajaran')
            ->where('kelas_id', $kelasItem->id)
            ->where('guru_id', $guru->id)
            ->where('mata_pelajaran_id', $mataPelajaran->id)
            ->first();
            
        if (!$existing) {
            DB::table('jadwal_pelajaran')->insert([
                'kelas_id' => $kelasItem->id,
                'mata_pelajaran_id' => $mataPelajaran->id,
                'guru_id' => $guru->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'hari' => 'senin',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '09:30:00',
                'ruangan' => 'R-' . $kelasItem->nama_kelas,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            echo "✅ Created jadwal for {$kelasItem->nama_kelas} - {$mataPelajaran->nama_mapel}\n";
        } else {
            echo "⚠️  Jadwal already exists for {$kelasItem->nama_kelas}\n";
        }
    }
    
    // Test the guru kelas query again
    echo "\n=== TESTING GURU KELAS QUERY AFTER JADWAL CREATION ===\n";
    
    $kelasResult = DB::table('jadwal_pelajaran')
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
    
    echo "✅ Guru can now see {$kelasResult->count()} classes:\n";
    foreach ($kelasResult as $k) {
        echo "   - {$k->nama_kelas} ({$k->nama_jurusan}) - {$k->nama_mapel} - {$k->total_siswa} siswa\n";
    }
    
    echo "\n🎉 Sample jadwal pelajaran created successfully!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}