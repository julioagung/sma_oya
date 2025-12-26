<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Administrator sistem dengan akses penuh'
            ],
            [
                'name' => 'guru',
                'display_name' => 'Guru',
                'description' => 'Guru dengan akses ke data akademik'
            ],
            [
                'name' => 'siswa',
                'display_name' => 'Siswa',
                'description' => 'Siswa dengan akses terbatas'
            ],
            [
                'name' => 'tu',
                'display_name' => 'Tata Usaha',
                'description' => 'Staff Tata Usaha dengan akses administrasi'
            ]
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
