<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = \DB::table('jurusan')
            ->leftJoin('kelas', 'jurusan.id', '=', 'kelas.jurusan_id')
            ->select('jurusan.*', \DB::raw('COUNT(kelas.id) as total_kelas'))
            ->groupBy('jurusan.id', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan', 'jurusan.deskripsi', 'jurusan.status', 'jurusan.created_at', 'jurusan.updated_at')
            ->orderBy('jurusan.nama_jurusan')
            ->get();

        return view('tu.jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('tu.jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusan,nama_jurusan',
            'kode_jurusan' => 'required|string|max:10|unique:jurusan,kode_jurusan',
            'deskripsi' => 'nullable|string'
        ]);

        \DB::table('jurusan')->insert([
            'nama_jurusan' => $request->nama_jurusan,
            'kode_jurusan' => $request->kode_jurusan,
            'deskripsi' => $request->deskripsi,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan');
    }

    public function show($id)
    {
        $jurusan = \DB::table('jurusan')->where('id', $id)->first();
        
        if (!$jurusan) {
            return redirect()->route('tu.jurusan.index')->with('error', 'Data jurusan tidak ditemukan');
        }

        $kelas = \DB::table('kelas')->where('jurusan_id', $id)->get();
        $total_siswa = \DB::table('siswa')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->where('kelas.jurusan_id', $id)
            ->count();

        return view('tu.jurusan.show', compact('jurusan', 'kelas', 'total_siswa'));
    }

    public function edit($id)
    {
        $jurusan = \DB::table('jurusan')->where('id', $id)->first();
        
        if (!$jurusan) {
            return redirect()->route('tu.jurusan.index')->with('error', 'Data jurusan tidak ditemukan');
        }

        return view('tu.jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusan,nama_jurusan,' . $id,
            'kode_jurusan' => 'required|string|max:10|unique:jurusan,kode_jurusan,' . $id,
            'deskripsi' => 'nullable|string'
        ]);

        \DB::table('jurusan')->where('id', $id)->update([
            'nama_jurusan' => $request->nama_jurusan,
            'kode_jurusan' => $request->kode_jurusan,
            'deskripsi' => $request->deskripsi,
            'updated_at' => now()
        ]);

        return redirect()->route('tu.jurusan.index')->with('success', 'Data jurusan berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Check if jurusan has kelas
        $hasKelas = \DB::table('kelas')->where('jurusan_id', $id)->exists();
        
        if ($hasKelas) {
            return redirect()->route('tu.jurusan.index')->with('error', 'Tidak dapat menghapus jurusan yang masih memiliki kelas');
        }

        \DB::table('jurusan')->where('id', $id)->delete();

        return redirect()->route('tu.jurusan.index')->with('success', 'Data jurusan berhasil dihapus');
    }
}