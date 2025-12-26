<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();

        return view('tu.siswa.index', compact('siswa'));
    }

    public function create()
    {
        try {
            $kelas = \DB::table('kelas')
                ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
                ->select('kelas.*', 'jurusan.nama_jurusan')
                ->orderBy('kelas.nama_kelas')
                ->get();
        } catch (\Exception $e) {
            $kelas = collect();
        }
        
        return view('tu.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'nis' => 'required|unique:siswa,nis',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'nama_wali' => 'nullable|string|max:255',
            'no_hp_wali' => 'nullable|string|max:15'
        ]);

        // Create user
        $user_id = \DB::table('users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => 3, // Siswa role
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create siswa
        \DB::table('siswa')->insert([
            'user_id' => $user_id,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'nama_wali' => $request->nama_wali,
            'no_hp_wali' => $request->no_hp_wali,
            'status_berkas' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.siswa.index')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function show($id)
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->where('siswa.id', $id)
            ->first();

        if (!$siswa) {
            return redirect()->route('tu.siswa.index')->with('error', 'Data siswa tidak ditemukan');
        }

        return view('tu.siswa.show', compact('siswa'));
    }

    public function edit($id)
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->select('siswa.*', 'users.name', 'users.email')
            ->where('siswa.id', $id)
            ->first();

        if (!$siswa) {
            return redirect()->route('tu.siswa.index')->with('error', 'Data siswa tidak ditemukan');
        }

        $kelas = \DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('kelas.*', 'jurusan.nama_jurusan')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('tu.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $siswa = \DB::table('siswa')->where('id', $id)->first();
        if (!$siswa) {
            return redirect()->route('tu.siswa.index')->with('error', 'Data siswa tidak ditemukan');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $siswa->user_id,
            'nis' => 'required|unique:siswa,nis,' . $id,
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'nama_wali' => 'nullable|string|max:255',
            'no_hp_wali' => 'nullable|string|max:15'
        ]);

        // Update user
        \DB::table('users')->where('id', $siswa->user_id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'updated_at' => now()
        ]);

        // Update password if provided
        if ($request->filled('password')) {
            \DB::table('users')->where('id', $siswa->user_id)->update([
                'password' => bcrypt($request->password),
                'updated_at' => now()
            ]);
        }

        // Update siswa
        \DB::table('siswa')->where('id', $id)->update([
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'nama_wali' => $request->nama_wali,
            'no_hp_wali' => $request->no_hp_wali,
            'updated_at' => now()
        ]);

        return redirect()->route('tu.siswa.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        $siswa = \DB::table('siswa')->where('id', $id)->first();
        if (!$siswa) {
            return redirect()->route('tu.siswa.index')->with('error', 'Data siswa tidak ditemukan');
        }

        // Delete siswa and user
        \DB::table('siswa')->where('id', $id)->delete();
        \DB::table('users')->where('id', $siswa->user_id)->delete();

        return redirect()->route('tu.siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }
}