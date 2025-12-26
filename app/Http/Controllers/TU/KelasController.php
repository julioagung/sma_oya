<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->leftJoin('siswa', 'kelas.id', '=', 'siswa.kelas_id')
            ->select('kelas.*', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan', \DB::raw('COUNT(siswa.id) as total_siswa'))
            ->groupBy('kelas.id', 'kelas.nama_kelas', 'kelas.tingkat', 'kelas.jurusan_id', 'kelas.tahun_ajaran_id', 'kelas.wali_kelas_id', 'kelas.kapasitas', 'kelas.status', 'kelas.created_at', 'kelas.updated_at', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('tu.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $jurusan = \DB::table('jurusan')->orderBy('nama_jurusan')->get();
        return view('tu.kelas.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas',
            'tingkat' => 'required|integer|min:10|max:12',
            'jurusan_id' => 'required|exists:jurusan,id',
            'kapasitas' => 'required|integer|min:1|max:50'
        ]);

        \DB::table('kelas')->insert([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'jurusan_id' => $request->jurusan_id,
            'kapasitas' => $request->kapasitas,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.kelas.index')->with('success', 'Data kelas berhasil ditambahkan');
    }

    public function show($id)
    {
        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'jurusan.nama_jurusan', 'jurusan.kode_jurusan')
            ->where('kelas.id', $id)
            ->first();

        if (!$kelas) {
            return redirect()->route('tu.kelas.index')->with('error', 'Data kelas tidak ditemukan');
        }

        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->select('siswa.*', 'users.name')
            ->where('siswa.kelas_id', $id)
            ->orderBy('users.name')
            ->get();

        return view('tu.kelas.show', compact('kelas', 'siswa'));
    }

    public function edit($id)
    {
        $kelas = \DB::table('kelas')->where('id', $id)->first();
        
        if (!$kelas) {
            return redirect()->route('tu.kelas.index')->with('error', 'Data kelas tidak ditemukan');
        }

        $jurusan = \DB::table('jurusan')->orderBy('nama_jurusan')->get();
        return view('tu.kelas.edit', compact('kelas', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas,' . $id,
            'tingkat' => 'required|integer|min:10|max:12',
            'jurusan_id' => 'required|exists:jurusan,id',
            'kapasitas' => 'required|integer|min:1|max:50'
        ]);

        \DB::table('kelas')->where('id', $id)->update([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'jurusan_id' => $request->jurusan_id,
            'kapasitas' => $request->kapasitas,
            'updated_at' => now()
        ]);

        return redirect()->route('tu.kelas.index')->with('success', 'Data kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Check if kelas has siswa
        $hasSiswa = \DB::table('siswa')->where('kelas_id', $id)->exists();
        
        if ($hasSiswa) {
            return redirect()->route('tu.kelas.index')->with('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa');
        }

        \DB::table('kelas')->where('id', $id)->delete();

        return redirect()->route('tu.kelas.index')->with('success', 'Data kelas berhasil dihapus');
    }
}