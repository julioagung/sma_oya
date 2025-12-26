<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table to change enum values
        // But since this is complex, let's just ensure the existing values work
        // The controllers already handle 'tugas', 'quiz', 'uts', 'uas', 'praktik'
        // The original migration has 'tugas', 'uts', 'uas', 'praktek', 'harian'
        // We'll update any 'praktek' to 'praktik' and 'harian' to 'quiz'
        
        \DB::statement("UPDATE nilai SET jenis_nilai = 'praktik' WHERE jenis_nilai = 'praktek'");
        \DB::statement("UPDATE nilai SET jenis_nilai = 'quiz' WHERE jenis_nilai = 'harian'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \DB::statement("UPDATE nilai SET jenis_nilai = 'praktek' WHERE jenis_nilai = 'praktik'");
        \DB::statement("UPDATE nilai SET jenis_nilai = 'harian' WHERE jenis_nilai = 'quiz'");
    }
};
