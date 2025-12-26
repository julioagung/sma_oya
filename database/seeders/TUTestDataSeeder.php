<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TUTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add some sample mata pelajaran if not exists
        if (DB::table('mata_pelajaran')->count() == 0) {
            DB::table('mata_pelajaran')->insert([
                ['nama_mapel' => 'Matematika', 'kode_mapel' => 'MTK', 'created_at' => now(), 'updated_at' => now()],
                ['nama_mapel' => 'Bahasa Indonesia', 'kode_mapel' => 'BIN', 'created_at' => now(), 'updated_at' => now()],
                ['nama_mapel' => 'Bahasa Inggris', 'kode_mapel' => 'BIG', 'created_at' => now(), 'updated_at' => now()],
                ['nama_mapel' => 'Fisika', 'kode_mapel' => 'FIS', 'created_at' => now(), 'updated_at' => now()],
                ['nama_mapel' => 'Kimia', 'kode_mapel' => 'KIM', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Add some sample jurusan if not exists
        if (DB::table('jurusan')->count() == 0) {
            DB::table('jurusan')->insert([
                [
                    'nama_jurusan' => 'Ilmu Pengetahuan Alam',
                    'kode_jurusan' => 'IPA',
                    'deskripsi' => 'Program studi yang fokus pada mata pelajaran sains',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nama_jurusan' => 'Ilmu Pengetahuan Sosial',
                    'kode_jurusan' => 'IPS',
                    'deskripsi' => 'Program studi yang fokus pada mata pelajaran sosial',
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            ]);
        }

        // Add some sample kelas if not exists
        if (DB::table('kelas')->count() == 0) {
            $jurusan_ipa = DB::table('jurusan')->where('kode_jurusan', 'IPA')->first();
            $jurusan_ips = DB::table('jurusan')->where('kode_jurusan', 'IPS')->first();

            if ($jurusan_ipa && $jurusan_ips) {
                DB::table('kelas')->insert([
                    [
                        'nama_kelas' => 'X IPA 1',
                        'tingkat' => 10,
                        'jurusan_id' => $jurusan_ipa->id,
                        'kapasitas' => 30,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'nama_kelas' => 'X IPS 1',
                        'tingkat' => 10,
                        'jurusan_id' => $jurusan_ips->id,
                        'kapasitas' => 30,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                ]);
            }
        }

        echo "Sample data for TU system created successfully!\n";
    }
}
