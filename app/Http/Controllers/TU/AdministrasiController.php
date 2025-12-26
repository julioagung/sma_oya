<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdministrasiController extends Controller
{
    public function index()
    {
        $administrasi = \DB::table('users')
            ->where('role_id', 4) // TU role
            ->orderBy('name')
            ->get();

        return view('tu.administrasi.index', compact('administrasi'));
    }

    public function create()
    {
        return view('tu.administrasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        \DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => 4, // TU role
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.administrasi.index')->with('success', 'Data administrasi berhasil ditambahkan');
    }

    public function show($id)
    {
        $administrasi = \DB::table('users')
            ->where('id', $id)
            ->where('role_id', 4)
            ->first();

        if (!$administrasi) {
            return redirect()->route('tu.administrasi.index')->with('error', 'Data administrasi tidak ditemukan');
        }

        return view('tu.administrasi.show', compact('administrasi'));
    }

    public function edit($id)
    {
        $administrasi = \DB::table('users')
            ->where('id', $id)
            ->where('role_id', 4)
            ->first();

        if (!$administrasi) {
            return redirect()->route('tu.administrasi.index')->with('error', 'Data administrasi tidak ditemukan');
        }

        return view('tu.administrasi.edit', compact('administrasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'updated_at' => now()
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        \DB::table('users')->where('id', $id)->where('role_id', 4)->update($updateData);

        return redirect()->route('tu.administrasi.index')->with('success', 'Data administrasi berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Prevent deleting current user
        if ($id == auth()->id()) {
            return redirect()->route('tu.administrasi.index')->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        \DB::table('users')->where('id', $id)->where('role_id', 4)->delete();

        return redirect()->route('tu.administrasi.index')->with('success', 'Data administrasi berhasil dihapus');
    }
}