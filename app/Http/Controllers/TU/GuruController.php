<?php

namespace App\Http\Controllers\TU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        try {
            $guru = \DB::table('guru')
                ->join('users', 'guru.user_id', '=', 'users.id')
                ->leftJoin('mata_pelajaran', 'guru.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->select('guru.*', 'users.name', 'users.email', 'mata_pelajaran.nama_mapel')
                ->orderBy('users.name')
                ->get();
        } catch (\Exception $e) {
            // Fallback if mata_pelajaran table doesn't exist or other issues
            $guru = \DB::table('guru')
                ->join('users', 'guru.user_id', '=', 'users.id')
                ->select('guru.*', 'users.name', 'users.email', \DB::raw("'' as nama_mapel"))
                ->orderBy('users.name')
                ->get();
        }

        return view('tu.guru.index', compact('guru'));
    }

    public function create()
    {
        try {
            $mata_pelajaran = \DB::table('mata_pelajaran')->orderBy('nama_mapel')->get();
        } catch (\Exception $e) {
            $mata_pelajaran = collect(); // Empty collection if table doesn't exist
        }
        return view('tu.guru.create', compact('mata_pelajaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'nip' => 'required|unique:guru,nip',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        // Create user
        $user_id = \DB::table('users')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => 2, // Guru role
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create guru
        \DB::table('guru')->insert([
            'user_id' => $user_id,
            'nip' => $request->nip,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'nama_lengkap' => $request->name,
            'jenis_kelamin' => 'L', // Default value
            'tanggal_lahir' => '1990-01-01', // Default value
            'tempat_lahir' => 'Unknown', // Default value
            'no_telepon' => $request->no_hp ?? '0000000000',
            'pendidikan_terakhir' => 'S1', // Default value
            'bidang_studi' => 'Umum', // Default value
            'tanggal_masuk' => now()->format('Y-m-d'),
            'status_kepegawaian' => 'Tetap', // Default value
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('tu.guru.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function show($id)
    {
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->leftJoin('mata_pelajaran', 'guru.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->select('guru.*', 'users.name', 'users.email', 'mata_pelajaran.nama_mapel')
            ->where('guru.id', $id)
            ->first();

        if (!$guru) {
            return redirect()->route('tu.guru.index')->with('error', 'Data guru tidak ditemukan');
        }

        return view('tu.guru.show', compact('guru'));
    }

    public function edit($id)
    {
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.*', 'users.name', 'users.email')
            ->where('guru.id', $id)
            ->first();

        if (!$guru) {
            return redirect()->route('tu.guru.index')->with('error', 'Data guru tidak ditemukan');
        }

        $mata_pelajaran = \DB::table('mata_pelajaran')->orderBy('nama_mapel')->get();
        return view('tu.guru.edit', compact('guru', 'mata_pelajaran'));
    }

    public function update(Request $request, $id)
    {
        $guru = \DB::table('guru')->where('id', $id)->first();
        if (!$guru) {
            return redirect()->route('tu.guru.index')->with('error', 'Data guru tidak ditemukan');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'nip' => 'required|unique:guru,nip,' . $id,
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        // Update user
        \DB::table('users')->where('id', $guru->user_id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'updated_at' => now()
        ]);

        // Update password if provided
        if ($request->filled('password')) {
            \DB::table('users')->where('id', $guru->user_id)->update([
                'password' => bcrypt($request->password),
                'updated_at' => now()
            ]);
        }

        // Update guru
        \DB::table('guru')->where('id', $id)->update([
            'nip' => $request->nip,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'updated_at' => now()
        ]);

        return redirect()->route('tu.guru.index')->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy($id)
    {
        $guru = \DB::table('guru')->where('id', $id)->first();
        if (!$guru) {
            return redirect()->route('tu.guru.index')->with('error', 'Data guru tidak ditemukan');
        }

        // Delete guru and user
        \DB::table('guru')->where('id', $id)->delete();
        \DB::table('users')->where('id', $guru->user_id)->delete();

        return redirect()->route('tu.guru.index')->with('success', 'Data guru berhasil dihapus');
    }
}