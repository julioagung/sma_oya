<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Jurusan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_siswa' => \DB::table('siswa')->count(),
            'total_guru' => \DB::table('guru')->count(),
            'total_kelas' => \DB::table('kelas')->count(),
            'total_mapel' => \DB::table('mata_pelajaran')->count(),
            'total_jurusan' => \DB::table('jurusan')->count(),
            'total_admin' => \DB::table('users')
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->where('roles.name', 'admin')
                ->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
