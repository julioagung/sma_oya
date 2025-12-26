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
        Schema::create('surat_keterangan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->enum('jenis_surat', ['keterangan_siswa', 'keterangan_lulus', 'keterangan_pindah', 'keterangan_berkelakuan_baik', 'surat_rekomendasi']);
            $table->foreignId('siswa_id')->nullable()->constrained('siswa')->onDelete('cascade');
            $table->string('nama_pemohon')->nullable();
            $table->text('keperluan');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_berlaku')->nullable();
            $table->enum('status', ['draft', 'approved', 'printed'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keterangan');
    }
};
