<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = \DB::table('siswa')->where('user_id', $user->id)->first();
        
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        // Get kelas info
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('guru as wali', 'kelas.wali_kelas_id', '=', 'wali.id')
            ->leftJoin('users as wali_user', 'wali.user_id', '=', 'wali_user.id')
            ->select('kelas.*', 'jurusan.nama_jurusan', 'wali_user.name as wali_kelas')
            ->where('kelas.id', $siswa->kelas_id)
            ->first();
            
        // Get teman sekelas
        $temanSekelas = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->select('siswa.*', 'users.name', 'users.email')
            ->where('siswa.kelas_id', $siswa->kelas_id)
            ->where('siswa.id', '!=', $siswa->id)
            ->orderBy('users.name')
            ->get();
            
        // Get mata pelajaran
        $mataPelajaran = \DB::table('jadwal_pelajaran')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
            ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
            ->select('mata_pelajaran.nama_mapel', 'guru_users.name as nama_guru')
            ->where('jadwal_pelajaran.kelas_id', $siswa->kelas_id)
            ->distinct()
            ->get();
        
        return view('siswa.kelas.index', compact('kelas', 'temanSekelas', 'mataPelajaran', 'siswa'));
    }
}