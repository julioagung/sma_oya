<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING GURU JADWAL CONTROLLER ===\n\n";

try {
    // Simulate the controller logic
    $guru = DB::table('guru')->first();
    
    if (!$guru) {
        echo "❌ No guru found in database\n";
        return;
    }
    
    echo "✅ Testing with guru: {$guru->nama_lengkap}\n\n";
    
    $jadwal = DB::table('jadwal_pelajaran')
        ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
        ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
        ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
        ->select('jadwal_pelajaran.*', 'kelas.nama_kelas', 'mata_pelajaran.nama_mapel', 'jurusan.nama_jurusan')
        ->where('jadwal_pelajaran.guru_id', $guru->id)
        ->orderBy('jadwal_pelajaran.hari')
        ->orderBy('jadwal_pelajaran.jam_mulai')
        ->get();

    echo "📅 Found {$jadwal->count()} jadwal entries\n";
    
    // Group by hari
    $jadwalGrouped = $jadwal->groupBy('hari');
    
    echo "📊 Grouped by days: " . $jadwalGrouped->count() . " days\n\n";
    
    // Test the variables that will be passed to view
    $hariOrder = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
    $hariIndonesia = [
        'senin' => 'Senin',
        'selasa' => 'Selasa', 
        'rabu' => 'Rabu',
        'kamis' => 'Kamis',
        'jumat' => 'Jumat',
        'sabtu' => 'Sabtu'
    ];
    
    echo "📋 Schedule breakdown:\n";
    foreach ($hariOrder as $hari) {
        if ($jadwalGrouped->has($hari)) {
            $count = $jadwalGrouped[$hari]->count();
            echo "   - {$hariIndonesia[$hari]}: {$count} jadwal\n";
            
            foreach ($jadwalGrouped[$hari] as $item) {
                echo "     * {$item->jam_mulai}-{$item->jam_selesai} | {$item->nama_mapel} | {$item->nama_kelas} | {$item->ruangan}\n";
            }
        } else {
            echo "   - {$hariIndonesia[$hari]}: 0 jadwal\n";
        }
    }
    
    // Test statistics
    echo "\n📈 Statistics:\n";
    echo "   - Total Jadwal: " . $jadwalGrouped->flatten()->count() . "\n";
    echo "   - Hari Aktif: " . $jadwalGrouped->count() . "\n";
    echo "   - Kelas Diampu: " . $jadwalGrouped->flatten()->unique('kelas_id')->count() . "\n";
    echo "   - Mata Pelajaran: " . $jadwalGrouped->flatten()->unique('mata_pelajaran_id')->count() . "\n";
    
    // Test today's schedule
    $hariInggris = strtolower(date('l'));
    $hariMapping = [
        'monday' => 'senin',
        'tuesday' => 'selasa',
        'wednesday' => 'rabu',
        'thursday' => 'kamis',
        'friday' => 'jumat',
        'saturday' => 'sabtu',
        'sunday' => 'minggu'
    ];
    $hariIni = $hariMapping[$hariInggris] ?? 'senin';
    $jadwalHariIni = $jadwalGrouped->get($hariIni, collect());
    
    echo "\n📅 Today ({$hariIndonesia[$hariIni]}): " . $jadwalHariIni->count() . " jadwal\n";
    
    echo "\n✅ All variables ready for view!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}