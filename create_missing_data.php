<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CREATING MISSING DATA ===\n\n";

try {
    // Get required IDs
    $jurusanIPA = DB::table('jurusan')->where('kode_jurusan', 'IPA')->first();
    $jurusanIPS = DB::table('jurusan')->where('kode_jurusan', 'IPS')->first();
    $tahunAjaran = DB::table('tahun_ajaran')->where('is_active', true)->first();
    $guruUser = DB::table('users')->where('email', 'guru@smaoya.sch.id')->first();
    $siswaUser = DB::table('users')->where('email', 'siswa@smaoya.sch.id')->first();
    $mataPelajaranMTK = DB::table('mata_pelajaran')->where('kode_mapel', 'MTK')->first();

    // Create kelas if not exists
    $kelasData = [
        [
            'nama_kelas' => 'X IPA 1',
            'tingkat' => 'X',
            'jurusan_id' => $jurusanIPA->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'kapasitas' => 30,
            'status' => 'active'
        ],
        [
            'nama_kelas' => 'XI IPA 1',
            'tingkat' => 'XI',
            'jurusan_id' => $jurusanIPA->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'kapasitas' => 30,
            'status' => 'active'
        ],
        [
            'nama_kelas' => 'X IPS 1',
            'tingkat' => 'X',
            'jurusan_id' => $jurusanIPS->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'kapasitas' => 30,
            'status' => 'active'
        ]
    ];

    foreach ($kelasData as $kelas) {
        $existing = DB::table('kelas')->where('nama_kelas', $kelas['nama_kelas'])->first();
        if (!$existing) {
            DB::table('kelas')->insert(array_merge($kelas, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
            echo "✅ Created kelas: {$kelas['nama_kelas']}\n";
        } else {
            echo "⚠️  Kelas already exists: {$kelas['nama_kelas']}\n";
        }
    }

    // Create guru if not exists
    $existingGuru = DB::table('guru')->where('user_id', $guruUser->id)->first();
    if (!$existingGuru) {
        DB::table('guru')->insert([
            'user_id' => $guruUser->id,
            'nip' => '197001011998031001',
            'nama_lengkap' => 'Budi Santoso, S.Pd',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1970-01-01',
            'tempat_lahir' => 'Jakarta',
            'alamat' => 'Jl. Guru No. 456, Jakarta',
            'no_telepon' => '081234567891',
            'pendidikan_terakhir' => 'S1 Pendidikan Matematika',
            'bidang_studi' => 'Matematika',
            'tanggal_masuk' => '1998-03-01',
            'status_kepegawaian' => 'PNS',
            'mata_pelajaran_id' => $mataPelajaranMTK->id,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "✅ Created guru: Budi Santoso\n";
    } else {
        echo "⚠️  Guru already exists\n";
    }

    // Create siswa if not exists
    $kelasXIPA1 = DB::table('kelas')->where('nama_kelas', 'X IPA 1')->first();
    $existingSiswa = DB::table('siswa')->where('user_id', $siswaUser->id)->first();
    
    if (!$existingSiswa && $kelasXIPA1) {
        DB::table('siswa')->insert([
            'user_id' => $siswaUser->id,
            'nisn' => '1234567890',
            'nis' => '2024001',
            'nama_lengkap' => 'Andi Pratama',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2008-05-15',
            'tempat_lahir' => 'Jakarta',
            'alamat' => 'Jl. Siswa No. 789, Jakarta',
            'no_telepon' => '081234567892',
            'nama_ayah' => 'Budi Pratama',
            'nama_ibu' => 'Siti Pratama',
            'pekerjaan_ayah' => 'Pegawai Swasta',
            'pekerjaan_ibu' => 'Ibu Rumah Tangga',
            'no_telepon_ortu' => '081234567893',
            'kelas_id' => $kelasXIPA1->id,
            'tanggal_masuk' => '2024-07-15',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "✅ Created siswa: Andi Pratama\n";
    } else {
        echo "⚠️  Siswa already exists or kelas not found\n";
    }

    // Create pengumuman if not exists
    $adminUser = DB::table('users')->where('email', 'admin@smaoya.sch.id')->first();
    $existingPengumuman = DB::table('pengumuman')->where('judul', 'Selamat Datang di SIAKAD SMA OYA')->first();
    
    if (!$existingPengumuman) {
        DB::table('pengumuman')->insert([
            'judul' => 'Selamat Datang di SIAKAD SMA OYA',
            'isi' => 'Sistem Informasi Akademik SMA OYA telah aktif dan siap digunakan. Silakan login sesuai dengan role masing-masing.',
            'kategori' => 'umum',
            'target' => 'semua',
            'tanggal_mulai' => now()->format('Y-m-d'),
            'tanggal_selesai' => now()->addDays(30)->format('Y-m-d'),
            'is_active' => true,
            'is_urgent' => false,
            'created_by' => $adminUser->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "✅ Created pengumuman: Selamat Datang di SIAKAD SMA OYA\n";
    } else {
        echo "⚠️  Pengumuman already exists\n";
    }

    echo "\n✅ Missing data creation completed!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}