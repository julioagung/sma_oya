<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = \DB::table('pengumuman')
            ->leftJoin('users', 'pengumuman.created_by', '=', 'users.id')
            ->select('pengumuman.*', 'users.name as created_by_name')
            ->orderBy('pengumuman.created_at', 'desc')
            ->get();
        
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:umum,akademik,kegiatan,ujian,libur',
            'target' => 'required|in:semua,siswa,guru,tu',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'is_active' => 'boolean',
            'is_urgent' => 'boolean'
        ]);

        \DB::table('pengumuman')->insert([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'target' => $request->target,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active ?? false,
            'is_urgent' => $request->is_urgent ?? false,
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan');
    }

    public function show($id)
    {
        $pengumuman = \DB::table('pengumuman')
            ->leftJoin('users', 'pengumuman.created_by', '=', 'users.id')
            ->select('pengumuman.*', 'users.name as created_by_name')
            ->where('pengumuman.id', $id)
            ->first();
        
        if (!$pengumuman) {
            abort(404);
        }
        
        return view('admin.pengumuman.show', compact('pengumuman'));
    }

    public function edit($id)
    {
        $pengumuman = \DB::table('pengumuman')->where('id', $id)->first();
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:umum,akademik,kegiatan,ujian,libur',
            'target' => 'required|in:semua,siswa,guru,tu',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'is_active' => 'boolean',
            'is_urgent' => 'boolean'
        ]);

        \DB::table('pengumuman')->where('id', $id)->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'target' => $request->target,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active ?? false,
            'is_urgent' => $request->is_urgent ?? false,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('pengumuman')->where('id', $id)->delete();
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus');
    }
}