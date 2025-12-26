<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = \DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.display_name as role_name')
            ->where('roles.name', 'admin')
            ->orderBy('users.name')
            ->get();
        
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);

        $adminRole = \DB::table('roles')->where('name', 'admin')->first();
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $adminRole->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => $request->status
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Admin berhasil ditambahkan');
    }

    public function show($id)
    {
        $admin = \DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.display_name as role_name')
            ->where('users.id', $id)
            ->where('roles.name', 'admin')
            ->first();
        
        if (!$admin) {
            abort(404);
        }
        
        return view('admin.admins.show', compact('admin'));
    }

    public function edit($id)
    {
        $admin = \DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.display_name as role_name')
            ->where('users.id', $id)
            ->where('roles.name', 'admin')
            ->first();
        
        if (!$admin) {
            abort(404);
        }
        
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => $request->status
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        
        User::where('id', $id)->update($userData);

        return redirect()->route('admin.admins.index')->with('success', 'Admin berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Prevent deleting the current logged-in admin
        if ($id == auth()->id()) {
            return redirect()->route('admin.admins.index')->with('error', 'Tidak dapat menghapus akun admin yang sedang login');
        }

        User::where('id', $id)->delete();
        return redirect()->route('admin.admins.index')->with('success', 'Admin berhasil dihapus');
    }
}