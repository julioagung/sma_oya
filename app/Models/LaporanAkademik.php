<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanAkademik extends Model
{
    protected $table = 'laporan_akademik';
    
    protected $fillable = [
        'siswa_id',
        'tahun_ajaran_id',
        'semester',
        'rata_rata_nilai',
        'jumlah_hadir',
        'jumlah_sakit',
        'jumlah_izin',
        'jumlah_alpha',
        'catatan_wali_kelas',
        'status_naik_kelas'
    ];

    protected $casts = [
        'rata_rata_nilai' => 'decimal:2'
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}
