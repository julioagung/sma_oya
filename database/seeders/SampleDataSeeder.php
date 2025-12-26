<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample jurusan first
        $jurusanData = [
            ['kode_jurusan' => 'IPA', 'nama_jurusan' => 'Ilmu Pengetahuan Alam', 'deskripsi' => 'Program studi IPA', 'status' => 'active'],
            ['kode_jurusan' => 'IPS', 'nama_jurusan' => 'Ilmu Pengetahuan Sosial', 'deskripsi' => 'Program studi IPS', 'status' => 'active'],
            ['kode_jurusan' => 'BAHASA', 'nama_jurusan' => 'Bahasa', 'deskripsi' => 'Program studi Bahasa', 'status' => 'active'],
        ];

        foreach ($jurusanData as $jurusan) {
            \DB::table('jurusan')->insert(array_merge($jurusan, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }

        // Create sample tahun ajaran
        $tahunAjaran = \DB::table('tahun_ajaran')->insertGetId([
            'tahun_ajaran' => '2024/2025',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2024-07-15',
            'tanggal_selesai' => '2024-12-20',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create sample mata pelajaran
        $mataPelajaran = [
            ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika', 'sks' => 4, 'status' => 'active'],
            ['kode_mapel' => 'BIN', 'nama_mapel' => 'Bahasa Indonesia', 'sks' => 4, 'status' => 'active'],
            ['kode_mapel' => 'BING', 'nama_mapel' => 'Bahasa Inggris', 'sks' => 3, 'status' => 'active'],
            ['kode_mapel' => 'FIS', 'nama_mapel' => 'Fisika', 'sks' => 3, 'status' => 'active'],
            ['kode_mapel' => 'KIM', 'nama_mapel' => 'Kimia', 'sks' => 3, 'status' => 'active'],
        ];

        foreach ($mataPelajaran as $mapel) {
            \DB::table('mata_pelajaran')->insert(array_merge($mapel, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }

        // Get jurusan IDs
        $jurusanIPA = \DB::table('jurusan')->where('kode_jurusan', 'IPA')->first();
        $jurusanIPS = \DB::table('jurusan')->where('kode_jurusan', 'IPS')->first();

        // Create sample kelas
        $kelas = [
            [
                'nama_kelas' => 'X IPA 1',
                'tingkat' => 'X',
                'jurusan_id' => $jurusanIPA->id,
                'tahun_ajaran_id' => $tahunAjaran,
                'kapasitas' => 30,
                'status' => 'active'
            ],
            [
                'nama_kelas' => 'XI IPA 1',
                'tingkat' => 'XI',
                'jurusan_id' => $jurusanIPA->id,
                'tahun_ajaran_id' => $tahunAjaran,
                'kapasitas' => 30,
                'status' => 'active'
            ],
            [
                'nama_kelas' => 'X IPS 1',
                'tingkat' => 'X',
                'jurusan_id' => $jurusanIPS->id,
                'tahun_ajaran_id' => $tahunAjaran,
                'kapasitas' => 30,
                'status' => 'active'
            ]
        ];

        foreach ($kelas as $kelasData) {
            \DB::table('kelas')->insert(array_merge($kelasData, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }

        // Create sample guru
        $guruUser = \DB::table('users')->where('email', 'guru@smaoya.sch.id')->first();
        if ($guruUser) {
            \DB::table('guru')->insert([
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
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Create sample siswa
        $siswaUser = \DB::table('users')->where('email', 'siswa@smaoya.sch.id')->first();
        $kelasXIPA1 = \DB::table('kelas')->where('nama_kelas', 'X IPA 1')->first();
        
        if ($siswaUser && $kelasXIPA1) {
            \DB::table('siswa')->insert([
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
        }

        // Create sample pengumuman
        $adminUser = \DB::table('users')->where('email', 'admin@smaoya.sch.id')->first();
        if ($adminUser) {
            \DB::table('pengumuman')->insert([
                'judul' => 'Selamat Datang di SIAKAD SMA OYA',
                'isi' => 'Sistem Informasi Akademik SMA OYA telah aktif dan siap digunakan. Silakan login sesuai dengan role masing-masing.',
                'kategori' => 'umum',
                'target' => 'semua',
                'tanggal_mulai' => now()->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(30)->format('Y-m-d'),
                'is_active' => true,
                'created_by' => $adminUser->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
