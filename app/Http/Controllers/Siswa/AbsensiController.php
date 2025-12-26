<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = \DB::table('siswa')->where('user_id', $user->id)->first();
        
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        $absensi = \DB::table('absensi')
            ->join('mata_pelajaran', 'absensi.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->select('absensi.*', 'mata_pelajaran.nama_mapel')
            ->where('absensi.siswa_id', $siswa->id)
            ->orderBy('absensi.tanggal', 'desc')
            ->get();
        
        // Calculate statistics
        $stats = [
            'total_hadir' => $absensi->where('status', 'hadir')->count(),
            'total_sakit' => $absensi->where('status', 'sakit')->count(),
            'total_izin' => $absensi->where('status', 'izin')->count(),
            'total_alpha' => $absensi->where('status', 'alpha')->count(),
        ];
        
        $stats['total_absensi'] = $stats['total_hadir'] + $stats['total_sakit'] + $stats['total_izin'] + $stats['total_alpha'];
        $stats['persentase_kehadiran'] = $stats['total_absensi'] > 0 ? ($stats['total_hadir'] / $stats['total_absensi']) * 100 : 0;
        
        return view('siswa.absensi.index', compact('absensi', 'stats'));
    }
}