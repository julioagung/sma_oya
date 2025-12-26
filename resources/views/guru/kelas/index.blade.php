@extends('layouts.guru')

@section('title', 'Melihat Kelas - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Melihat Kelas</h1>
            <p class="text-emerald-400">Daftar kelas yang Anda ampu</p>
        </div>
    </div>

    <!-- Kelas Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($kelas as $item)
            <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-500/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-door-open text-emerald-400 text-xl"></i>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-500/20 text-blue-400">
                        {{ $item->nama_jurusan }}
                    </span>
                </div>
                
                <h3 class="text-xl font-bold text-white mb-2">{{ $item->nama_kelas }}</h3>
                <p class="text-emerald-300 text-sm mb-4">{{ $item->nama_mapel }}</p>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-emerald-400">Tingkat:</span>
                        <span class="text-white">Kelas {{ $item->tingkat }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-emerald-400">Total Siswa:</span>
                        <span class="text-white">{{ $item->total_siswa }} siswa</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-emerald-400">Kapasitas:</span>
                        <span class="text-white">{{ $item->kapasitas }} siswa</span>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('guru.kelas.show', $item->id) }}" class="flex-1 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 text-center">
                        <i class="fas fa-eye mr-1"></i>Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-door-open text-6xl text-emerald-400 opacity-50 mb-4"></i>
                <p class="text-emerald-400 text-lg">Belum ada kelas yang diampu</p>
            </div>
        @endforelse
    </div>
</div>
@endsection