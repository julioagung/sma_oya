<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = \DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id')
            ->select('siswa.*', 'users.name', 'users.email', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->where('siswa.user_id', $user->id)
            ->first();
        
        return view('siswa.profil.index', compact('siswa'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
            'no_telepon' => 'nullable|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        $user = auth()->user();
        $siswa = \DB::table('siswa')->where('user_id', $user->id)->first();

        // Update user data
        \DB::table('users')->where('id', $user->id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'updated_at' => now()
        ]);

        // Update siswa data
        \DB::table('siswa')->where('id', $siswa->id)->update([
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'updated_at' => now()
        ]);

        return redirect()->route('siswa.profil.index')->with('success', 'Profil berhasil diperbarui');
    }
}