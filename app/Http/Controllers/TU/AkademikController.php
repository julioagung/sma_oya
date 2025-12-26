<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AkademikController extends Controller
{
    public function index(Request $request)
    {
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'jurusan.nama_jurusan')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();

        $selected_kelas = $request->get('kelas_id');
        $semester = $request->get('semester', 'ganjil');

        $siswa_akademik = [];
        if ($selected_kelas) {
            $siswa_akademik = \DB::table('siswa')
                ->join('users', 'siswa.user_id', '=', 'users.id')
                ->leftJoin('nilai', function($join) use ($semester) {
                    $join->on('siswa.id', '=', 'nilai.siswa_id')
                         ->where('nilai.semester', $semester);
                })
                ->leftJoin('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->select('siswa.id', 'siswa.nis', 'users.name as nama_siswa',
                        \DB::raw('AVG(nilai.nilai) as rata_rata'),
                        \DB::raw('COUNT(DISTINCT nilai.mata_pelajaran_id) as total_mapel'),
                        \DB::raw('SUM(CASE WHEN nilai.nilai >= 75 THEN 1 ELSE 0 END) as mapel_lulus'))
                ->where('siswa.kelas_id', $selected_kelas)
                ->groupBy('siswa.id', 'siswa.nis', 'users.name')
                ->orderBy('users.name')
                ->get();
        }

        return view('tu.akademik.index', compact('kelas', 'siswa_akademik', 'selected_kelas', 'semester'));
    }

    public function show($id, Request $request)
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->where('siswa.id', $id)
            ->first();

        if (!$siswa) {
            return redirect()->route('tu.akademik.index')->with('error', 'Data siswa tidak ditemukan');
        }

        $semester = $request->get('semester', 'ganjil');
        $tahun_ajaran = $request->get('tahun_ajaran', date('Y'));

        // Get nilai per mata pelajaran
        $nilai_mapel = \DB::table('nilai')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'nilai.guru_id', '=', 'guru.id')
            ->join('users as guru_user', 'guru.user_id', '=', 'guru_user.id')
            ->select('mata_pelajaran.nama_mapel', 'mata_pelajaran.kode_mapel',
                    'guru_user.name as nama_guru',
                    \DB::raw('AVG(nilai.nilai) as rata_rata'),
                    \DB::raw('COUNT(nilai.id) as total_nilai'),
                    \DB::raw('MIN(nilai.nilai) as nilai_min'),
                    \DB::raw('MAX(nilai.nilai) as nilai_max'))
            ->where('nilai.siswa_id', $id)
            ->where('nilai.semester', $semester)
            ->groupBy('mata_pelajaran.id', 'mata_pelajaran.nama_mapel', 'mata_pelajaran.kode_mapel', 'guru_user.name')
            ->orderBy('mata_pelajaran.nama_mapel')
            ->get();

        // Get detail nilai
        $detail_nilai = \DB::table('nilai')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->select('nilai.*', 'mata_pelajaran.nama_mapel')
            ->where('nilai.siswa_id', $id)
            ->where('nilai.semester', $semester)
            ->orderBy('mata_pelajaran.nama_mapel')
            ->orderBy('nilai.tanggal_nilai')
            ->get();

        // Calculate statistics
        $stats = [
            'total_mapel' => $nilai_mapel->count(),
            'rata_rata_keseluruhan' => $nilai_mapel->avg('rata_rata'),
            'mapel_lulus' => $nilai_mapel->where('rata_rata', '>=', 75)->count(),
            'mapel_tidak_lulus' => $nilai_mapel->where('rata_rata', '<', 75)->count()
        ];

        return view('tu.akademik.show', compact('siswa', 'nilai_mapel', 'detail_nilai', 'stats', 'semester', 'tahun_ajaran'));
    }

    public function export_kelas($kelas_id, Request $request)
    {
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'jurusan.nama_jurusan')
            ->where('kelas.id', $kelas_id)
            ->first();

        if (!$kelas) {
            return redirect()->route('tu.akademik.index')->with('error', 'Data kelas tidak ditemukan');
        }

        $semester = $request->get('semester', 'ganjil');

        $siswa_akademik = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('nilai', function($join) use ($semester) {
                $join->on('siswa.id', '=', 'nilai.siswa_id')
                     ->where('nilai.semester', $semester);
            })
            ->select('siswa.id', 'siswa.nis', 'users.name as nama_siswa',
                    \DB::raw('AVG(nilai.nilai) as rata_rata'),
                    \DB::raw('COUNT(DISTINCT nilai.mata_pelajaran_id) as total_mapel'))
            ->where('siswa.kelas_id', $kelas_id)
            ->groupBy('siswa.id', 'siswa.nis', 'users.name')
            ->orderBy('rata_rata', 'desc')
            ->get();

        return view('tu.akademik.export', compact('kelas', 'siswa_akademik', 'semester'));
    }
}