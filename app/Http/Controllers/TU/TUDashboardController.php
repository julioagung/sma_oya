<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pengumuman;

class TUDashboardController extends Controller
{
    public function index()
    {
        try {
            $stats = [
                'total_siswa' => \DB::table('siswa')->count(),
                'total_guru' => \DB::table('guru')->count(),
                'total_kelas' => \DB::table('kelas')->count(),
                'total_jurusan' => \DB::table('jurusan')->count(),
                'berkas_pending' => \DB::table('siswa')->where('status_berkas', 'pending')->count(),
                'berkas_verified' => \DB::table('siswa')->where('status_berkas', 'verified')->count(),
                'surat_bulan_ini' => \DB::table('surat_keterangan')->whereMonth('created_at', date('m'))->count(),
                'laporan_bulan_ini' => \DB::table('laporan_akademik')->whereMonth('created_at', date('m'))->count(),
            ];
        } catch (\Exception $e) {
            // Fallback if tables don't exist yet
            $stats = [
                'total_siswa' => 0,
                'total_guru' => 0,
                'total_kelas' => 0,
                'total_jurusan' => 0,
                'berkas_pending' => 0,
                'berkas_verified' => 0,
                'surat_bulan_ini' => 0,
                'laporan_bulan_ini' => 0,
            ];
        }

        // Recent activities
        $recent_activities = [
            [
                'type' => 'siswa',
                'message' => 'Data siswa baru ditambahkan',
                'count' => \DB::table('siswa')->whereDate('created_at', today())->count(),
                'icon' => 'user-graduate',
                'color' => 'blue'
            ],
            [
                'type' => 'guru',
                'message' => 'Data guru diperbarui',
                'count' => \DB::table('guru')->whereDate('updated_at', today())->count(),
                'icon' => 'chalkboard-teacher',
                'color' => 'green'
            ],
            [
                'type' => 'berkas',
                'message' => 'Berkas menunggu validasi',
                'count' => $stats['berkas_pending'],
                'icon' => 'file-alt',
                'color' => 'yellow'
            ],
            [
                'type' => 'surat',
                'message' => 'Surat keterangan diterbitkan',
                'count' => \DB::table('surat_keterangan')->whereDate('created_at', today())->count(),
                'icon' => 'certificate',
                'color' => 'purple'
            ]
        ];

        return view('tu.dashboard', compact('stats', 'recent_activities'));
    }
}
