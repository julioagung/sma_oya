<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = \DB::table('siswa')->where('user_id', $user->id)->first();
        
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        $jadwal = \DB::table('jadwal_pelajaran')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
            ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
            ->select('jadwal_pelajaran.*', 'mata_pelajaran.nama_mapel', 'guru_users.name as nama_guru')
            ->where('jadwal_pelajaran.kelas_id', $siswa->kelas_id)
            ->orderBy('jadwal_pelajaran.hari')
            ->orderBy('jadwal_pelajaran.jam_mulai')
            ->get();
        
        // Group by hari
        $jadwalGrouped = $jadwal->groupBy('hari');
        
        $hariOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        return view('siswa.jadwal.index', compact('jadwalGrouped', 'hariOrder', 'hariIndonesia'));
    }
}