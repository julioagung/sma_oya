<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TahunAjaran;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjaran = \DB::table('tahun_ajaran')->orderBy('created_at', 'desc')->get();
        return view('admin.tahun-ajaran.index', compact('tahunAjaran'));
    }

    public function create()
    {
        return view('admin.tahun-ajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string|max:20|unique:tahun_ajaran,tahun_ajaran',
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'boolean'
        ]);

        // If this is set as active, deactivate others
        if ($request->is_active) {
            \DB::table('tahun_ajaran')->update(['is_active' => false]);
        }

        \DB::table('tahun_ajaran')->insert([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active ?? false,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan');
    }

    public function show($id)
    {
        $tahunAjaran = \DB::table('tahun_ajaran')->where('id', $id)->first();
        return view('admin.tahun-ajaran.show', compact('tahunAjaran'));
    }

    public function edit($id)
    {
        $tahunAjaran = \DB::table('tahun_ajaran')->where('id', $id)->first();
        return view('admin.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string|max:20|unique:tahun_ajaran,tahun_ajaran,' . $id,
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'boolean'
        ]);

        // If this is set as active, deactivate others
        if ($request->is_active) {
            \DB::table('tahun_ajaran')->where('id', '!=', $id)->update(['is_active' => false]);
        }

        \DB::table('tahun_ajaran')->where('id', $id)->update([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active ?? false,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('tahun_ajaran')->where('id', $id)->delete();
        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus');
    }
}