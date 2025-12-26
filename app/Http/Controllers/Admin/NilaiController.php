<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nilai;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = \DB::table('nilai')
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'nilai.guru_id', '=', 'guru.id')
            ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('nilai.*', 'users.name as nama_siswa', 'siswa.nis', 
                    'mata_pelajaran.nama_mapel', 'guru_users.name as nama_guru',
                    'kelas.nama_kelas')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();
        
        return view('admin.nilai.index', compact('nilai'));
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
        
        $mataPelajaran = \DB::table('mata_pelajaran')->where('status', 'active')->get();
        
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.id', 'users.name', 'guru.bidang_studi')
            ->where('guru.status', 'active')
            ->get();
        
        return view('admin.nilai.create', compact('siswa', 'mataPelajaran', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'jenis_nilai' => 'required|in:tugas,quiz,uts,uas,praktik',
            'nilai' => 'required|numeric|min:0|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'tanggal_nilai' => 'required|date',
            'semester' => 'required|in:ganjil,genap',
            'keterangan' => 'nullable|string'
        ]);

        \DB::table('nilai')->insert([
            'siswa_id' => $request->siswa_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'jenis_nilai' => $request->jenis_nilai,
            'nilai' => $request->nilai,
            'bobot' => $request->bobot,
            'tanggal_nilai' => $request->tanggal_nilai,
            'semester' => $request->semester,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    public function show($id)
    {
        $nilai = \DB::table('nilai')
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('mata_pelajaran', 'nilai.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'nilai.guru_id', '=', 'guru.id')
            ->join('users as guru_users', 'guru.user_id', '=', 'guru_users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('nilai.*', 'users.name as nama_siswa', 'siswa.nis', 'siswa.nama_lengkap',
                    'mata_pelajaran.nama_mapel', 'mata_pelajaran.sks', 
                    'guru_users.name as nama_guru', 'kelas.nama_kelas')
            ->where('nilai.id', $id)
            ->first();
        
        return view('admin.nilai.show', compact('nilai'));
    }

    public function edit($id)
    {
        $nilai = \DB::table('nilai')->where('id', $id)->first();
        
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.id', 'users.name', 'siswa.nis', 'kelas.nama_kelas')
            ->where('siswa.status', 'active')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();
        
        $mataPelajaran = \DB::table('mata_pelajaran')->where('status', 'active')->get();
        
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.id', 'users.name', 'guru.bidang_studi')
            ->where('guru.status', 'active')
            ->get();
        
        return view('admin.nilai.edit', compact('nilai', 'siswa', 'mataPelajaran', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'jenis_nilai' => 'required|in:tugas,quiz,uts,uas,praktik',
            'nilai' => 'required|numeric|min:0|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'tanggal_nilai' => 'required|date',
            'semester' => 'required|in:ganjil,genap',
            'keterangan' => 'nullable|string'
        ]);

        \DB::table('nilai')->where('id', $id)->update([
            'siswa_id' => $request->siswa_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'jenis_nilai' => $request->jenis_nilai,
            'nilai' => $request->nilai,
            'bobot' => $request->bobot,
            'tanggal_nilai' => $request->tanggal_nilai,
            'semester' => $request->semester,
            'keterangan' => $request->keterangan,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('nilai')->where('id', $id)->delete();
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil dihapus');
    }
}