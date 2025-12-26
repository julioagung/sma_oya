<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = \DB::table('siswa')->where('user_id', $user->id)->first();
        
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        try {
            $nilai = \DB::table('nilai')
                ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->join('guru', 'nilai.guru_id', '=', 'guru.id')
                ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
                ->select('nilai.*', 'mata_pelajaran.nama_mapel', 'guru_users.name as nama_guru')
                ->where('nilai.siswa_id', $siswa->id)
                ->whereNotNull('nilai.confirmed_at')
                ->orderBy('mata_pelajaran.nama_mapel')
                ->orderBy('nilai.created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            // If there's an error, return empty collection
            $nilai = collect();
        }
        
        // Group by mata pelajaran
        $nilaiGrouped = $nilai->groupBy('nama_mapel');
        
        // Calculate statistics
        $stats = [
            'total_nilai' => $nilai->count(),
            'rata_rata' => $nilai->avg('nilai') ?? 0,
            'nilai_tertinggi' => $nilai->max('nilai') ?? 0,
            'nilai_terendah' => $nilai->min('nilai') ?? 0,
        ];
        
        return view('siswa.nilai.index', compact('nilaiGrouped', 'stats'));
    }
}