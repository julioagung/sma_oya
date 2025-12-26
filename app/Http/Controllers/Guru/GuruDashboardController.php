<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\JadwalPelajaran;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();
        
        // If guru record doesn't exist, create basic stats
        if (!$guru) {
            $stats = [
                'total_kelas' => 0,
                'total_jadwal' => 0,
                'total_siswa' => 0,
                'nilai_belum_input' => 0,
            ];
            $jadwalHariIni = collect();
            $pengumuman = collect();
            
            return view('guru.dashboard', compact('stats', 'jadwalHariIni', 'pengumuman', 'guru'));
        }
        
        $stats = [
            'total_kelas' => \DB::table('jadwal_pelajaran')
                ->where('guru_id', $guru->id)
                ->distinct('kelas_id')
                ->count('kelas_id'),
            'total_jadwal' => \DB::table('jadwal_pelajaran')
                ->where('guru_id', $guru->id)
                ->count(),
            'total_siswa' => \DB::table('jadwal_pelajaran')
                ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
                ->join('siswa', 'kelas.id', '=', 'siswa.kelas_id')
                ->where('jadwal_pelajaran.guru_id', $guru->id)
                ->distinct('siswa.id')
                ->count('siswa.id'),
            'nilai_belum_input' => \DB::table('jadwal_pelajaran')
                ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
                ->join('siswa', 'kelas.id', '=', 'siswa.kelas_id')
                ->leftJoin('nilai', function($join) use ($guru) {
                    $join->on('siswa.id', '=', 'nilai.siswa_id')
                         ->on('jadwal_pelajaran.mata_pelajaran_id', '=', 'nilai.mata_pelajaran_id')
                         ->where('nilai.guru_id', $guru->id);
                })
                ->where('jadwal_pelajaran.guru_id', $guru->id)
                ->whereNull('nilai.id')
                ->count(),
        ];

        // Get jadwal hari ini
        $jadwalHariIni = \DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->select('jadwal_pelajaran.*', 'kelas.nama_kelas', 'mata_pelajaran.nama_mapel')
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->where('jadwal_pelajaran.hari', date('l'))
            ->orderBy('jadwal_pelajaran.jam_mulai')
            ->get();

        // Get pengumuman terbaru
        $pengumuman = \DB::table('pengumuman')
            ->where('is_active', true)
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now())
            ->whereIn('target', ['semua', 'guru'])
            ->orderBy('is_urgent', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact('stats', 'jadwalHariIni', 'pengumuman', 'guru'));
    }
}
