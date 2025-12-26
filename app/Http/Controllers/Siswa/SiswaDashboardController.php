<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'kelas.nama_kelas', 'kelas.tingkat', 'jurusan.nama_jurusan')
            ->where('siswa.user_id', $user->id)
            ->first();
        
        // If siswa record doesn't exist, create basic stats
        if (!$siswa) {
            $stats = [
                'total_nilai' => 0,
                'rata_rata' => 0,
                'total_mapel' => 0,
                'absensi_bulan_ini' => 0,
            ];
            $jadwalHariIni = collect();
            $pengumuman = collect();
            $nilaiTerbaru = collect();
            
            return view('siswa.dashboard', compact('stats', 'jadwalHariIni', 'pengumuman', 'nilaiTerbaru', 'siswa'));
        }
        
        // Get statistics with error handling
        try {
            $stats = [
                'total_nilai' => \DB::table('nilai')
                    ->where('siswa_id', $siswa->id)
                    ->whereNotNull('confirmed_at')
                    ->count(),
                'rata_rata' => \DB::table('nilai')
                    ->where('siswa_id', $siswa->id)
                    ->whereNotNull('confirmed_at')
                    ->avg('nilai') ?? 0,
                'total_mapel' => \DB::table('jadwal_pelajaran')
                    ->where('kelas_id', $siswa->kelas_id ?? 0)
                    ->distinct('mata_pelajaran_id')
                    ->count('mata_pelajaran_id'),
                'absensi_bulan_ini' => \DB::table('absensi')
                    ->where('siswa_id', $siswa->id)
                    ->whereMonth('tanggal', date('m'))
                    ->whereYear('tanggal', date('Y'))
                    ->count(),
            ];
        } catch (\Exception $e) {
            // If there's a database error, use default values
            $stats = [
                'total_nilai' => 0,
                'rata_rata' => 0,
                'total_mapel' => 0,
                'absensi_bulan_ini' => 0,
            ];
        }

        // Get jadwal hari ini with error handling
        try {
            $jadwalHariIni = \DB::table('jadwal_pelajaran')
                ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->join('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
                ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
                ->select('jadwal_pelajaran.*', 'mata_pelajaran.nama_mapel', 'guru_users.name as nama_guru')
                ->where('jadwal_pelajaran.kelas_id', $siswa->kelas_id ?? 0)
                ->where('jadwal_pelajaran.hari', date('l'))
                ->orderBy('jadwal_pelajaran.jam_mulai')
                ->get();
        } catch (\Exception $e) {
            $jadwalHariIni = collect();
        }

        // Get pengumuman terbaru with error handling
        try {
            $pengumuman = \DB::table('pengumuman')
                ->where('is_active', true)
                ->where('tanggal_mulai', '<=', now())
                ->where('tanggal_selesai', '>=', now())
                ->whereIn('target', ['semua', 'siswa'])
                ->orderBy('is_urgent', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $pengumuman = collect();
        }

        // Get nilai terbaru with error handling
        try {
            $nilaiTerbaru = \DB::table('nilai')
                ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->join('guru', 'nilai.guru_id', '=', 'guru.id')
                ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
                ->select('nilai.*', 'mata_pelajaran.nama_mapel', 'guru_users.name as nama_guru')
                ->where('nilai.siswa_id', $siswa->id)
                ->whereNotNull('nilai.confirmed_at')
                ->orderBy('nilai.created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $nilaiTerbaru = collect();
        }

        return view('siswa.dashboard', compact('stats', 'jadwalHariIni', 'pengumuman', 'nilaiTerbaru', 'siswa'));
    }
}