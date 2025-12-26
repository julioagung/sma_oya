<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->join('tahun_ajaran', 'kelas.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->select('kelas.*', 'jurusan.nama_jurusan', 'tahun_ajaran.tahun_ajaran')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();
        
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $jurusan = \DB::table('jurusan')->where('status', 'active')->get();
        $tahunAjaran = \DB::table('tahun_ajaran')->where('is_active', true)->get();
        
        return view('admin.kelas.create', compact('jurusan', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|in:X,XI,XII',
            'jurusan_id' => 'required|exists:jurusan,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'kapasitas' => 'required|integer|min:1|max:50',
            'status' => 'required|in:active,inactive'
        ]);

        \DB::table('kelas')->insert([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'jurusan_id' => $request->jurusan_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'kapasitas' => $request->kapasitas,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    public function show($id)
    {
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->join('tahun_ajaran', 'kelas.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->select('kelas.*', 'jurusan.nama_jurusan', 'tahun_ajaran.tahun_ajaran')
            ->where('kelas.id', $id)
            ->first();
        
        // Get students in this class
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->select('siswa.*', 'users.name')
            ->where('siswa.kelas_id', $id)
            ->get();
        
        return view('admin.kelas.show', compact('kelas', 'siswa'));
    }

    public function edit($id)
    {
        $kelas = \DB::table('kelas')->where('id', $id)->first();
        $jurusan = \DB::table('jurusan')->where('status', 'active')->get();
        $tahunAjaran = \DB::table('tahun_ajaran')->get();
        
        return view('admin.kelas.edit', compact('kelas', 'jurusan', 'tahunAjaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|in:X,XI,XII',
            'jurusan_id' => 'required|exists:jurusan,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'kapasitas' => 'required|integer|min:1|max:50',
            'status' => 'required|in:active,inactive'
        ]);

        \DB::table('kelas')->where('id', $id)->update([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'jurusan_id' => $request->jurusan_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'kapasitas' => $request->kapasitas,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Check if there are students in this class
        $siswaCount = \DB::table('siswa')->where('kelas_id', $id)->count();
        
        if ($siswaCount > 0) {
            return redirect()->route('admin.kelas.index')->with('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa');
        }

        \DB::table('kelas')->where('id', $id)->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus');
    }
}