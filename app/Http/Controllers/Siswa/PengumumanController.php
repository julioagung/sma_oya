<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = \DB::table('pengumuman')
            ->where('is_active', true)
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now())
            ->whereIn('target', ['semua', 'siswa'])
            ->orderBy('is_urgent', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('siswa.pengumuman.index', compact('pengumuman'));
    }

    public function show($id)
    {
        $pengumuman = \DB::table('pengumuman')
            ->where('id', $id)
            ->where('is_active', true)
            ->whereIn('target', ['semua', 'siswa'])
            ->first();
            
        if (!$pengumuman) {
            return redirect()->route('siswa.pengumuman.index')->with('error', 'Pengumuman tidak ditemukan');
        }
        
        return view('siswa.pengumuman.show', compact('pengumuman'));
    }
}