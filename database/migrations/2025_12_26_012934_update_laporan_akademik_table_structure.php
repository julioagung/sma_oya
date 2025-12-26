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
        Schema::table('laporan_akademik', function (Blueprint $table) {
            // Add new columns for TU laporan system
            $table->string('judul_laporan')->after('id');
            $table->enum('jenis_laporan', ['nilai_semester', 'absensi', 'prestasi', 'pelanggaran', 'rekap_kelas', 'rekap_sekolah'])->after('judul_laporan');
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('cascade')->after('jenis_laporan');
            $table->date('periode_mulai')->after('tahun_ajaran_id');
            $table->date('periode_selesai')->after('periode_mulai');
            $table->json('data_laporan')->nullable()->after('periode_selesai');
            $table->text('deskripsi')->nullable()->after('data_laporan');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade')->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_akademik', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropForeign(['created_by']);
            $table->dropColumn([
                'judul_laporan', 'jenis_laporan', 'kelas_id', 'periode_mulai', 
                'periode_selesai', 'data_laporan', 'deskripsi', 'created_by'
            ]);
        });
    }
};
