<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPelajaran;

class JadwalPelajaranController extends Controller
{
    public function index()
    {
        $jadwal = \DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('jadwal_pelajaran.*', 'kelas.nama_kelas', 'mata_pelajaran.nama_mapel', 'users.name as nama_guru')
            ->orderBy('jadwal_pelajaran.hari')
            ->orderBy('jadwal_pelajaran.jam_mulai')
            ->get();
        
        return view('admin.jadwal-pelajaran.index', compact('jadwal'));
    }

    public function create()
    {
        $kelas = \DB::table('kelas')->where('status', 'active')->get();
        $mataPelajaran = \DB::table('mata_pelajaran')->where('status', 'active')->get();
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.id', 'users.name', 'guru.bidang_studi')
            ->where('guru.status', 'active')
            ->get();
        
        return view('admin.jadwal-pelajaran.create', compact('kelas', 'mataPelajaran', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'required|string|max:50',
            'semester' => 'required|in:ganjil,genap',
            'status' => 'required|in:active,inactive'
        ]);

        // Check for schedule conflicts
        $conflict = \DB::table('jadwal_pelajaran')
            ->where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->where(function($query) use ($request) {
                $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhere(function($q) use ($request) {
                          $q->where('jam_mulai', '<=', $request->jam_mulai)
                            ->where('jam_selesai', '>=', $request->jam_selesai);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['jam_mulai' => 'Jadwal bertabrakan dengan jadwal yang sudah ada'])->withInput();
        }

        \DB::table('jadwal_pelajaran')->insert([
            'kelas_id' => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'ruangan' => $request->ruangan,
            'semester' => $request->semester,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.jadwal-pelajaran.index')->with('success', 'Jadwal pelajaran berhasil ditambahkan');
    }

    public function show($id)
    {
        $jadwal = \DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->join('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('jadwal_pelajaran.*', 'kelas.nama_kelas', 'mata_pelajaran.nama_mapel', 
                    'mata_pelajaran.sks', 'users.name as nama_guru', 'guru.bidang_studi',
                    'jurusan.nama_jurusan')
            ->where('jadwal_pelajaran.id', $id)
            ->first();
        
        return view('admin.jadwal-pelajaran.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = \DB::table('jadwal_pelajaran')->where('id', $id)->first();
        $kelas = \DB::table('kelas')->where('status', 'active')->get();
        $mataPelajaran = \DB::table('mata_pelajaran')->where('status', 'active')->get();
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.id', 'users.name', 'guru.bidang_studi')
            ->where('guru.status', 'active')
            ->get();
        
        return view('admin.jadwal-pelajaran.edit', compact('jadwal', 'kelas', 'mataPelajaran', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'required|string|max:50',
            'semester' => 'required|in:ganjil,genap',
            'status' => 'required|in:active,inactive'
        ]);

        // Check for schedule conflicts (excluding current record)
        $conflict = \DB::table('jadwal_pelajaran')
            ->where('id', '!=', $id)
            ->where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->where(function($query) use ($request) {
                $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhere(function($q) use ($request) {
                          $q->where('jam_mulai', '<=', $request->jam_mulai)
                            ->where('jam_selesai', '>=', $request->jam_selesai);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['jam_mulai' => 'Jadwal bertabrakan dengan jadwal yang sudah ada'])->withInput();
        }

        \DB::table('jadwal_pelajaran')->where('id', $id)->update([
            'kelas_id' => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'ruangan' => $request->ruangan,
            'semester' => $request->semester,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.jadwal-pelajaran.index')->with('success', 'Jadwal pelajaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        \DB::table('jadwal_pelajaran')->where('id', $id)->delete();
        return redirect()->route('admin.jadwal-pelajaran.index')->with('success', 'Jadwal pelajaran berhasil dihapus');
    }
}