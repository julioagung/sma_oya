<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        try {
            $laporan = \DB::table('laporan_akademik')
                ->leftJoin('kelas', 'laporan_akademik.kelas_id', '=', 'kelas.id')
                ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
                ->leftJoin('users', 'laporan_akademik.created_by', '=', 'users.id')
                ->select('laporan_akademik.*', 'kelas.nama_kelas', 'jurusan.nama_jurusan', 'users.name as created_by_name')
                ->orderBy('laporan_akademik.created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            // If the table structure is different, return empty collection
            $laporan = collect();
        }

        return view('tu.laporan.index', compact('laporan'));
    }

    public function create()
    {
        try {
            $kelas = \DB::table('kelas')
                ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
                ->select('kelas.*', 'jurusan.nama_jurusan')
                ->orderBy('kelas.tingkat')
                ->orderBy('kelas.nama_kelas')
                ->get();

            $tahun_ajaran = \DB::table('tahun_ajaran')
                ->orderBy('tahun_mulai', 'desc')
                ->get();
        } catch (\Exception $e) {
            $kelas = collect();
            $tahun_ajaran = collect();
        }

        return view('tu.laporan.create', compact('kelas', 'tahun_ajaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'jenis_laporan' => 'required|in:nilai_semester,absensi,prestasi,pelanggaran,rekap_kelas,rekap_sekolah',
            'kelas_id' => 'nullable|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'semester' => 'required|in:ganjil,genap',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'deskripsi' => 'nullable|string'
        ]);

        // Generate laporan data based on jenis_laporan
        $data_laporan = $this->generateLaporanData($request);

        $laporan_id = \DB::table('laporan_akademik')->insertGetId([
            'judul_laporan' => $request->judul_laporan,
            'jenis_laporan' => $request->jenis_laporan,
            'kelas_id' => $request->kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'semester' => $request->semester,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'data_laporan' => json_encode($data_laporan),
            'deskripsi' => $request->deskripsi,
            'status' => 'draft',
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.laporan.show', $laporan_id)->with('success', 'Laporan berhasil dibuat');
    }

    public function show($id)
    {
        $laporan = \DB::table('laporan_akademik')
            ->leftJoin('kelas', 'laporan_akademik.kelas_id', '=', 'kelas.id')
            ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('tahun_ajaran', 'laporan_akademik.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->leftJoin('users', 'laporan_akademik.created_by', '=', 'users.id')
            ->select('laporan_akademik.*', 'kelas.nama_kelas', 'jurusan.nama_jurusan', 
                    'tahun_ajaran.tahun_mulai', 'tahun_ajaran.tahun_selesai', 'users.name as created_by_name')
            ->where('laporan_akademik.id', $id)
            ->first();

        if (!$laporan) {
            return redirect()->route('tu.laporan.index')->with('error', 'Laporan tidak ditemukan');
        }

        $data_laporan = json_decode($laporan->data_laporan, true);

        return view('tu.laporan.show', compact('laporan', 'data_laporan'));
    }

    public function edit($id)
    {
        $laporan = \DB::table('laporan_akademik')->where('id', $id)->first();
        
        if (!$laporan) {
            return redirect()->route('tu.laporan.index')->with('error', 'Laporan tidak ditemukan');
        }

        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'jurusan.nama_jurusan')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();

        $tahun_ajaran = \DB::table('tahun_ajaran')
            ->orderBy('tahun_mulai', 'desc')
            ->get();

        return view('tu.laporan.edit', compact('laporan', 'kelas', 'tahun_ajaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'jenis_laporan' => 'required|in:nilai_semester,absensi,prestasi,pelanggaran,rekap_kelas,rekap_sekolah',
            'kelas_id' => 'nullable|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'semester' => 'required|in:ganjil,genap',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,final,published'
        ]);

        // Regenerate laporan data if needed
        $data_laporan = $this->generateLaporanData($request);

        \DB::table('laporan_akademik')->where('id', $id)->update([
            'judul_laporan' => $request->judul_laporan,
            'jenis_laporan' => $request->jenis_laporan,
            'kelas_id' => $request->kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'semester' => $request->semester,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'data_laporan' => json_encode($data_laporan),
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->route('tu.laporan.show', $id)->with('success', 'Laporan berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('laporan_akademik')->where('id', $id)->delete();
        return redirect()->route('tu.laporan.index')->with('success', 'Laporan berhasil dihapus');
    }

    public function print($id)
    {
        $laporan = \DB::table('laporan_akademik')
            ->leftJoin('kelas', 'laporan_akademik.kelas_id', '=', 'kelas.id')
            ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('tahun_ajaran', 'laporan_akademik.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->select('laporan_akademik.*', 'kelas.nama_kelas', 'jurusan.nama_jurusan', 
                    'tahun_ajaran.tahun_mulai', 'tahun_ajaran.tahun_selesai')
            ->where('laporan_akademik.id', $id)
            ->first();

        if (!$laporan) {
            return redirect()->route('tu.laporan.index')->with('error', 'Laporan tidak ditemukan');
        }

        $data_laporan = json_decode($laporan->data_laporan, true);

        return view('tu.laporan.print', compact('laporan', 'data_laporan'));
    }

    private function generateLaporanData($request)
    {
        $data = [];

        switch ($request->jenis_laporan) {
            case 'nilai_semester':
                $data = $this->generateNilaiSemester($request);
                break;
            case 'rekap_kelas':
                $data = $this->generateRekapKelas($request);
                break;
            case 'rekap_sekolah':
                $data = $this->generateRekapSekolah($request);
                break;
            default:
                $data = ['message' => 'Data laporan akan diisi sesuai jenis laporan'];
        }

        return $data;
    }

    private function generateNilaiSemester($request)
    {
        $query = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('nilai', function($join) use ($request) {
                $join->on('siswa.id', '=', 'nilai.siswa_id')
                     ->where('nilai.semester', $request->semester)
                     ->where('nilai.tahun_ajaran_id', $request->tahun_ajaran_id);
            })
            ->select('siswa.nis', 'users.name as nama_siswa', 'kelas.nama_kelas',
                    \DB::raw('AVG(nilai.nilai) as rata_rata'),
                    \DB::raw('COUNT(DISTINCT nilai.mata_pelajaran_id) as total_mapel'))
            ->groupBy('siswa.id', 'siswa.nis', 'users.name', 'kelas.nama_kelas');

        if ($request->kelas_id) {
            $query->where('siswa.kelas_id', $request->kelas_id);
        }

        return $query->orderBy('kelas.nama_kelas')->orderBy('users.name')->get()->toArray();
    }

    private function generateRekapKelas($request)
    {
        if (!$request->kelas_id) {
            return ['error' => 'Kelas harus dipilih untuk laporan rekap kelas'];
        }

        return [
            'total_siswa' => \DB::table('siswa')->where('kelas_id', $request->kelas_id)->count(),
            'rata_rata_kelas' => \DB::table('nilai')
                ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
                ->where('siswa.kelas_id', $request->kelas_id)
                ->where('nilai.semester', $request->semester)
                ->avg('nilai.nilai'),
            'siswa_lulus' => \DB::table('siswa')
                ->join('nilai', 'siswa.id', '=', 'nilai.siswa_id')
                ->where('siswa.kelas_id', $request->kelas_id)
                ->where('nilai.semester', $request->semester)
                ->havingRaw('AVG(nilai.nilai) >= 75')
                ->groupBy('siswa.id')
                ->count()
        ];
    }

    private function generateRekapSekolah($request)
    {
        return [
            'total_siswa' => \DB::table('siswa')->count(),
            'total_kelas' => \DB::table('kelas')->count(),
            'total_guru' => \DB::table('guru')->count(),
            'rata_rata_sekolah' => \DB::table('nilai')
                ->where('semester', $request->semester)
                ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
                ->avg('nilai'),
            'tingkat_kelulusan' => \DB::table('siswa')
                ->join('nilai', 'siswa.id', '=', 'nilai.siswa_id')
                ->where('nilai.semester', $request->semester)
                ->where('nilai.tahun_ajaran_id', $request->tahun_ajaran_id)
                ->havingRaw('AVG(nilai.nilai) >= 75')
                ->groupBy('siswa.id')
                ->count()
        ];
    }
}