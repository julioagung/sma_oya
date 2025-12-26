<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mataPelajaran = \DB::table('mata_pelajaran')->orderBy('nama_mapel')->get();
        return view('admin.mata-pelajaran.index', compact('mataPelajaran'));
    }

    public function create()
    {
        return view('admin.mata-pelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:10',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        \DB::table('mata_pelajaran')->insert([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'sks' => $request->sks,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil ditambahkan');
    }

    public function show($id)
    {
        $mataPelajaran = \DB::table('mata_pelajaran')->where('id', $id)->first();
        return view('admin.mata-pelajaran.show', compact('mataPelajaran'));
    }

    public function edit($id)
    {
        $mataPelajaran = \DB::table('mata_pelajaran')->where('id', $id)->first();
        return view('admin.mata-pelajaran.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajaran,kode_mapel,' . $id,
            'nama_mapel' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:10',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        \DB::table('mata_pelajaran')->where('id', $id)->update([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'sks' => $request->sks,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('mata_pelajaran')->where('id', $id)->delete();
        return redirect()->route('admin.mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil dihapus');
    }
}