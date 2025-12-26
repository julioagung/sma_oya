<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->leftJoin('mata_pelajaran', 'guru.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->select('guru.*', 'users.name', 'users.email', 'mata_pelajaran.nama_mapel')
            ->where('guru.user_id', $user->id)
            ->first();

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }

        return view('guru.profil.index', compact('guru'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $guru = \DB::table('guru')->where('user_id', $user->id)->first();

        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        // Update user
        \DB::table('users')->where('id', $user->id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'updated_at' => now()
        ]);

        // Update guru
        \DB::table('guru')->where('id', $guru->id)->update([
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'updated_at' => now()
        ]);

        return redirect()->route('guru.profil.index')->with('success', 'Profil berhasil diperbarui');
    }
}