<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TUUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create TU user
        DB::table('users')->insert([
            'name' => 'Staff TU',
            'email' => 'tu@smaoya.sch.id',
            'password' => Hash::make('password'),
            'role_id' => 4, // TU role
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        echo "TU user created successfully!\n";
        echo "Email: tu@smaoya.sch.id\n";
        echo "Password: password\n";
    }
}
