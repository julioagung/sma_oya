<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@smaoya.sch.id',
            'password' => bcrypt('admin123'),
            'role_id' => $adminRole->id,
            'phone' => '081234567890',
            'address' => 'Jl. Pendidikan No. 123, Jakarta',
            'status' => 'active'
        ]);

        // Create sample guru user
        $guruRole = \App\Models\Role::where('name', 'guru')->first();
        
        \App\Models\User::create([
            'name' => 'Budi Santoso',
            'email' => 'guru@smaoya.sch.id',
            'password' => bcrypt('guru123'),
            'role_id' => $guruRole->id,
            'phone' => '081234567891',
            'address' => 'Jl. Guru No. 456, Jakarta',
            'status' => 'active'
        ]);

        // Create sample siswa user
        $siswaRole = \App\Models\Role::where('name', 'siswa')->first();
        
        \App\Models\User::create([
            'name' => 'Andi Pratama',
            'email' => 'siswa@smaoya.sch.id',
            'password' => bcrypt('siswa123'),
            'role_id' => $siswaRole->id,
            'phone' => '081234567892',
            'address' => 'Jl. Siswa No. 789, Jakarta',
            'status' => 'active'
        ]);

        // Create sample TU user
        $tuRole = \App\Models\Role::where('name', 'tu')->first();
        
        \App\Models\User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'tu@smaoya.sch.id',
            'password' => bcrypt('tu123'),
            'role_id' => $tuRole->id,
            'phone' => '081234567893',
            'address' => 'Jl. TU No. 101, Jakarta',
            'status' => 'active'
        ]);
    }
}
