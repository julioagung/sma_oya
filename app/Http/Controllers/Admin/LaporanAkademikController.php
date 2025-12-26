<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanAkademik;

class LaporanAkademikController extends Controller
{
    public function index()
    {
        $laporan = \DB::table('laporan_akademik')
            ->join('siswa', 'laporan_akademik.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('tahun_ajaran', 'laporan_akademik.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->select('laporan_akademik.*', 'users.name as nama_siswa', 'siswa.nis', 
                    'kelas.nama_kelas', 'tahun_ajaran.tahun_ajaran')
            ->orderBy('tahun_ajaran.tahun_ajaran', 'desc')
            ->orderBy('laporan_akademik.semester', 'desc')
            ->orderBy('kelas.nama_kelas')
            ->get();
        
        return view('admin.laporan-akademik.index', compact('laporan'));
    }

    public function create()
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.id', 'users.name', 'siswa.nis', 'kelas.nama_kelas')
            ->where('siswa.status', 'active')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();
        
        $tahunAjaran = \DB::table('tahun_ajaran')->orderBy('tahun_ajaran', 'desc')->get();
        
        return view('admin.laporan-akademik.create', compact('siswa', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'semester' => 'required|in:ganjil,genap',
            'rata_rata_nilai' => 'required|numeric|min:0|max:100',
            'jumlah_hadir' => 'required|integer|min:0',
            'jumlah_sakit' => 'required|integer|min:0',
            'jumlah_izin' => 'required|integer|min:0',
            'jumlah_alpha' => 'required|integer|min:0',
            'catatan_wali_kelas' => 'nullable|string',
            'status_naik_kelas' => 'required|in:naik,tidak_naik,lulus'
        ]);

        // Check if report already exists
        $exists = \DB::table('laporan_akademik')
            ->where('siswa_id', $request->siswa_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->where('semester', $request->semester)
            ->exists();

        if ($exists) {
            return back()->withErrors(['siswa_id' => 'Laporan untuk siswa ini pada tahun ajaran dan semester yang sama sudah ada'])->withInput();
        }

        \DB::table('laporan_akademik')->insert([
            'siswa_id' => $request->siswa_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'semester' => $request->semester,
            'rata_rata_nilai' => $request->rata_rata_nilai,
            'jumlah_hadir' => $request->jumlah_hadir,
            'jumlah_sakit' => $request->jumlah_sakit,
            'jumlah_izin' => $request->jumlah_izin,
            'jumlah_alpha' => $request->jumlah_alpha,
            'catatan_wali_kelas' => $request->catatan_wali_kelas,
            'status_naik_kelas' => $request->status_naik_kelas,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.laporan-akademik.index')->with('success', 'Laporan akademik berhasil ditambahkan');
    }

    public function show($id)
    {
        $laporan = \DB::table('laporan_akademik')
            ->join('siswa', 'laporan_akademik.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('tahun_ajaran', 'laporan_akademik.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('laporan_akademik.*', 'users.name as nama_siswa', 'siswa.nis', 'siswa.nama_lengkap',
                    'kelas.nama_kelas', 'tahun_ajaran.tahun_ajaran', 'jurusan.nama_jurusan')
            ->where('laporan_akademik.id', $id)
            ->first();
        
        // Get detailed grades for this student
        $nilai = \DB::table('nilai')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->select('mata_pelajaran.nama_mapel', 'nilai.jenis_nilai', 'nilai.nilai', 'nilai.bobot')
            ->where('nilai.siswa_id', $laporan->siswa_id)
            ->where('nilai.semester', $laporan->semester)
            ->orderBy('mata_pelajaran.nama_mapel')
            ->get();
        
        return view('admin.laporan-akademik.show', compact('laporan', 'nilai'));
    }

    public function edit($id)
    {
        $laporan = \DB::table('laporan_akademik')->where('id', $id)->first();
        
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.id', 'users.name', 'siswa.nis', 'kelas.nama_kelas')
            ->where('siswa.status', 'active')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();
        
        $tahunAjaran = \DB::table('tahun_ajaran')->orderBy('tahun_ajaran', 'desc')->get();
        
        return view('admin.laporan-akademik.edit', compact('laporan', 'siswa', 'tahunAjaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'semester' => 'required|in:ganjil,genap',
            'rata_rata_nilai' => 'required|numeric|min:0|max:100',
            'jumlah_hadir' => 'required|integer|min:0',
            'jumlah_sakit' => 'required|integer|min:0',
            'jumlah_izin' => 'required|integer|min:0',
            'jumlah_alpha' => 'required|integer|min:0',
            'catatan_wali_kelas' => 'nullable|string',
            'status_naik_kelas' => 'required|in:naik,tidak_naik,lulus'
        ]);

        // Check if report already exists (excluding current record)
        $exists = \DB::table('laporan_akademik')
            ->where('id', '!=', $id)
            ->where('siswa_id', $request->siswa_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->where('semester', $request->semester)
            ->exists();

        if ($exists) {
            return back()->withErrors(['siswa_id' => 'Laporan untuk siswa ini pada tahun ajaran dan semester yang sama sudah ada'])->withInput();
        }

        \DB::table('laporan_akademik')->where('id', $id)->update([
            'siswa_id' => $request->siswa_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'semester' => $request->semester,
            'rata_rata_nilai' => $request->rata_rata_nilai,
            'jumlah_hadir' => $request->jumlah_hadir,
            'jumlah_sakit' => $request->jumlah_sakit,
            'jumlah_izin' => $request->jumlah_izin,
            'jumlah_alpha' => $request->jumlah_alpha,
            'catatan_wali_kelas' => $request->catatan_wali_kelas,
            'status_naik_kelas' => $request->status_naik_kelas,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.laporan-akademik.index')->with('success', 'Laporan akademik berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('laporan_akademik')->where('id', $id)->delete();
        return redirect()->route('admin.laporan-akademik.index')->with('success', 'Laporan akademik berhasil dihapus');
    }
}