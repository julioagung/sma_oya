<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.*', 'users.name', 'users.email', 'users.status as user_status', 'kelas.nama_kelas')
            ->get();
        
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = \DB::table('kelas')->where('status', 'active')->get();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nisn' => 'required|unique:siswa,nisn',
            'nis' => 'required|unique:siswa,nis',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon_ortu' => 'required|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_masuk' => 'required|date',
        ]);

        // Create user first
        $siswaRole = \DB::table('roles')->where('name', 'siswa')->first();
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $siswaRole->id,
            'phone' => $request->no_telepon,
            'address' => $request->alamat,
            'status' => 'active'
        ]);

        // Create siswa profile
        Siswa::create([
            'user_id' => $user->id,
            'nisn' => $request->nisn,
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'no_telepon_ortu' => $request->no_telepon_ortu,
            'kelas_id' => $request->kelas_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status' => 'active'
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function show($id)
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->leftJoin('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'users.status as user_status', 
                    'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->where('siswa.id', $id)
            ->first();
        
        return view('admin.siswa.show', compact('siswa'));
    }

    public function edit($id)
    {
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.*', 'users.name', 'users.email', 'users.status as user_status', 'kelas.nama_kelas')
            ->where('siswa.id', $id)
            ->first();
        
        $kelas = \DB::table('kelas')->where('status', 'active')->get();
        
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $siswa->user_id,
            'nisn' => 'required|unique:siswa,nisn,' . $id,
            'nis' => 'required|unique:siswa,nis,' . $id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon_ortu' => 'required|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_masuk' => 'required|date',
        ]);

        // Update user
        $user = User::findOrFail($siswa->user_id);
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->no_telepon,
            'address' => $request->alamat,
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        
        $user->update($userData);

        // Update siswa profile
        $siswa->update([
            'nisn' => $request->nisn,
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'no_telepon_ortu' => $request->no_telepon_ortu,
            'kelas_id' => $request->kelas_id,
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::findOrFail($siswa->user_id);
        
        $siswa->delete();
        $user->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }
}