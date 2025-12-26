<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guru;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index()
    {
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.*', 'users.name', 'users.email', 'users.status as user_status')
            ->get();
        
        return view('admin.guru.index', compact('guru'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nip' => 'required|unique:guru,nip',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'pendidikan_terakhir' => 'required|string|max:255',
            'bidang_studi' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'status_kepegawaian' => 'required|in:PNS,CPNS,Honorer,Kontrak',
        ]);

        // Create user first
        $guruRole = \DB::table('roles')->where('name', 'guru')->first();
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $guruRole->id,
            'phone' => $request->no_telepon,
            'address' => $request->alamat,
            'status' => 'active'
        ]);

        // Create guru profile
        Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'bidang_studi' => $request->bidang_studi,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status_kepegawaian' => $request->status_kepegawaian,
            'status' => 'active'
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function show($id)
    {
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.*', 'users.name', 'users.email', 'users.status as user_status')
            ->where('guru.id', $id)
            ->first();
        
        return view('admin.guru.show', compact('guru'));
    }

    public function edit($id)
    {
        $guru = \DB::table('guru')
            ->join('users', 'guru.user_id', '=', 'users.id')
            ->select('guru.*', 'users.name', 'users.email', 'users.status as user_status')
            ->where('guru.id', $id)
            ->first();
        
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'nip' => 'required|unique:guru,nip,' . $id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'pendidikan_terakhir' => 'required|string|max:255',
            'bidang_studi' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'status_kepegawaian' => 'required|in:PNS,CPNS,Honorer,Kontrak',
        ]);

        // Update user
        $user = User::findOrFail($guru->user_id);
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

        // Update guru profile
        $guru->update([
            'nip' => $request->nip,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'bidang_studi' => $request->bidang_studi,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status_kepegawaian' => $request->status_kepegawaian,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $user = User::findOrFail($guru->user_id);
        
        $guru->delete();
        $user->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus');
    }
}