<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function index()
    {
        return view('guru.password.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }

        // Update password
        \DB::table('users')->where('id', $user->id)->update([
            'password' => bcrypt($request->password),
            'updated_at' => now()
        ]);

        return redirect()->route('guru.password.index')->with('success', 'Password berhasil diperbarui');
    }
}