<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = \DB::table('pengumuman')
            ->leftJoin('users', 'pengumuman.created_by', '=', 'users.id')
            ->select('pengumuman.*', 'users.name as created_by_name')
            ->where('pengumuman.is_active', true)
            ->where(function($query) {
                $query->where('pengumuman.target', 'semua')
                      ->orWhere('pengumuman.target', 'guru');
            })
            ->orderBy('pengumuman.is_urgent', 'desc')
            ->orderBy('pengumuman.created_at', 'desc')
            ->get();

        return view('guru.pengumuman.index', compact('pengumuman'));
    }

    public function show($id)
    {
        $pengumuman = \DB::table('pengumuman')
            ->leftJoin('users', 'pengumuman.created_by', '=', 'users.id')
            ->select('pengumuman.*', 'users.name as created_by_name')
            ->where('pengumuman.id', $id)
            ->where('pengumuman.is_active', true)
            ->where(function($query) {
                $query->where('pengumuman.target', 'semua')
                      ->orWhere('pengumuman.target', 'guru');
            })
            ->first();

        if (!$pengumuman) {
            return redirect()->route('guru.pengumuman.index')->with('error', 'Pengumuman tidak ditemukan');
        }

        return view('guru.pengumuman.show', compact('pengumuman'));
    }
}