<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $table = 'nilai';
    
    protected $fillable = [
        'siswa_id',
        'mata_pelajaran_id',
        'guru_id',
        'jenis_nilai',
        'nilai',
        'bobot',
        'tanggal_nilai',
        'semester',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_nilai' => 'date',
        'nilai' => 'decimal:2',
        'bobot' => 'decimal:2'
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }
}
