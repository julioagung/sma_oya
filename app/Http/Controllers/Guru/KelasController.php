<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $kelas = \DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
            ->select('kelas.*', 'mata_pelajaran.nama_mapel', 'jurusan.nama_jurusan', 
                    \DB::raw('COUNT(siswa.id) as total_siswa'))
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->groupBy('kelas.id', 'kelas.nama_kelas', 'kelas.tingkat', 'kelas.jurusan_id', 'kelas.tahun_ajaran_id', 
                     'kelas.wali_kelas_id', 'kelas.kapasitas', 'kelas.status', 'kelas.created_at', 'kelas.updated_at', 
                     'mata_pelajaran.nama_mapel', 'jurusan.nama_jurusan')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();
        
        return view('guru.kelas.index', compact('kelas'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }

        // Verify guru mengajar di kelas ini
        $kelas = \DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'mata_pelajaran.nama_mapel', 'jurusan.nama_jurusan')
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->where('kelas.id', $id)
            ->first();

        if (!$kelas) {
            return redirect()->route('guru.kelas.index')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->select('siswa.*', 'users.name')
            ->where('siswa.kelas_id', $id)
            ->orderBy('users.name')
            ->get();

        return view('guru.kelas.show', compact('kelas', 'siswa'));
    }

    public function getSiswa($id)
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        if (!$guru) {
            return response()->json(['error' => 'Data guru tidak ditemukan'], 404);
        }

        // Verify guru mengajar di kelas ini
        $hasAccess = \DB::table('jadwal_pelajaran')
            ->where('guru_id', $guru->id)
            ->where('kelas_id', $id)
            ->exists();

        if (!$hasAccess) {
            return response()->json(['error' => 'Tidak memiliki akses ke kelas ini'], 403);
        }

        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->select('siswa.id', 'siswa.nis', 'users.name')
            ->where('siswa.kelas_id', $id)
            ->orderBy('users.name')
            ->get();

        return response()->json($siswa);
    }
}