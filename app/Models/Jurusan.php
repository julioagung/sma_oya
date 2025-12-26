<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    
    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi',
        'status'
    ];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }
}
