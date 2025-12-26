<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusan = [
            [
                'kode_jurusan' => 'IPA',
                'nama_jurusan' => 'Ilmu Pengetahuan Alam',
                'deskripsi' => 'Jurusan yang mempelajari ilmu-ilmu alam seperti matematika, fisika, kimia, dan biologi',
                'status' => 'active'
            ],
            [
                'kode_jurusan' => 'IPS',
                'nama_jurusan' => 'Ilmu Pengetahuan Sosial',
                'deskripsi' => 'Jurusan yang mempelajari ilmu-ilmu sosial seperti sejarah, geografi, ekonomi, dan sosiologi',
                'status' => 'active'
            ],
            [
                'kode_jurusan' => 'BAHASA',
                'nama_jurusan' => 'Bahasa dan Budaya',
                'deskripsi' => 'Jurusan yang mempelajari bahasa dan budaya Indonesia maupun asing',
                'status' => 'active'
            ]
        ];

        foreach ($jurusan as $data) {
            \App\Models\Jurusan::updateOrCreate(
                ['kode_jurusan' => $data['kode_jurusan']],
                $data
            );
        }
    }
}
