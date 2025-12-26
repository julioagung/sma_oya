@extends('layouts.guru')

@section('title', 'Dashboard Guru - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-xl p-6 text-white shadow-xl">
        <h1 class="text-2xl font-bold mb-2">Dashboard Guru</h1>
        <p class="text-emerald-100">Selamat datang di sistem informasi akademik SMA OYA</p>
        @if($guru)
            <p class="text-emerald-200 text-sm mt-2">NIP: {{ $guru->nip }} | Bidang Studi: {{ $guru->bidang_studi }}</p>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Kelas -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Kelas Diampu</p>
                    <p class="text-3xl font-bold">{{ $stats['total_kelas'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('guru.kelas.index') }}" class="text-blue-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Jadwal -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Jadwal Mengajar</p>
                    <p class="text-3xl font-bold">{{ $stats['total_jadwal'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('guru.jadwal.index') }}" class="text-purple-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Total Siswa</p>
                    <p class="text-3xl font-bold">{{ $stats['total_siswa'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-user-graduate text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('guru.nilai.index') }}" class="text-emerald-100 hover:text-white text-sm font-medium">
                    Lihat nilai <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Nilai Belum Input -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Nilai Belum Input</p>
                    <p class="text-3xl font-bold">{{ $stats['nilai_belum_input'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('guru.nilai.kelola') }}" class="text-orange-100 hover:text-white text-sm font-medium">
                    Input nilai <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Quick Actions Card -->
        <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl p-6 border border-emerald-700/50 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('guru.nilai.kelola') }}" class="flex items-center p-4 bg-emerald-600/20 border border-emerald-500/30 rounded-lg hover:bg-emerald-600/30 hover:border-emerald-400/50 transition-all duration-200 group">
                    <i class="fas fa-edit text-emerald-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Input Nilai</span>
                </a>
                <a href="{{ route('guru.kelas.index') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                    <i class="fas fa-users text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Lihat Kelas</span>
                </a>
                <a href="{{ route('guru.jadwal.index') }}" class="flex items-center p-4 bg-purple-600/20 border border-purple-500/30 rounded-lg hover:bg-purple-600/30 hover:border-purple-400/50 transition-all duration-200 group">
                    <i class="fas fa-calendar-alt text-purple-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Jadwal Mengajar</span>
                </a>
                <a href="{{ route('guru.profil.index') }}" class="flex items-center p-4 bg-teal-600/20 border border-teal-500/30 rounded-lg hover:bg-teal-600/30 hover:border-teal-400/50 transition-all duration-200 group">
                    <i class="fas fa-user text-teal-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Edit Profil</span>
                </a>
            </div>
        </div>

        <!-- Jadwal Hari Ini -->
        <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl p-6 border border-emerald-700/50 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Jadwal Hari Ini</h2>
            <div class="space-y-3">
                @forelse($jadwalHariIni as $jadwal)
                    <div class="flex items-center p-3 bg-emerald-700/50 rounded-lg border border-emerald-600/30 hover:bg-emerald-700/70 transition-colors">
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-full flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-white text-sm font-medium">{{ $jadwal->nama_mapel }}</p>
                            <p class="text-emerald-300 text-xs">{{ $jadwal->nama_kelas }} • {{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}</p>
                            <p class="text-emerald-400 text-xs">Ruangan: {{ $jadwal->ruangan }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-4xl text-emerald-400 mb-2 opacity-50"></i>
                        <p class="text-emerald-300">Tidak ada jadwal hari ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pengumuman Terbaru -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl p-6 border border-emerald-700/50 shadow-xl">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-white">Pengumuman Terbaru</h2>
            <a href="{{ route('guru.pengumuman.index') }}" class="text-emerald-400 hover:text-emerald-300 text-sm font-medium">
                Lihat semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-4">
            @forelse($pengumuman as $item)
                <div class="flex items-start p-4 bg-emerald-700/30 rounded-lg border border-emerald-600/30 hover:bg-emerald-700/50 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-full flex items-center justify-center mr-3 shadow-lg flex-shrink-0">
                        @if($item->is_urgent)
                            <i class="fas fa-exclamation-triangle text-white text-sm"></i>
                        @else
                            <i class="fas fa-bullhorn text-white text-sm"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-1">
                            <h3 class="text-white text-sm font-medium">{{ $item->judul }}</h3>
                            @if($item->is_urgent)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-500/20 text-red-400">Penting</span>
                            @endif
                        </div>
                        <p class="text-emerald-300 text-xs mb-2">{{ strlen($item->isi) > 100 ? substr($item->isi, 0, 100) . '...' : $item->isi }}</p>
                        <div class="flex items-center space-x-4 text-xs text-emerald-400">
                            <span><i class="fas fa-tag mr-1"></i>{{ ucfirst($item->kategori) }}</span>
                            <span><i class="fas fa-calendar mr-1"></i>{{ date('d/m/Y', strtotime($item->created_at)) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-bullhorn text-4xl text-emerald-400 mb-2 opacity-50"></i>
                    <p class="text-emerald-300">Tidak ada pengumuman terbaru</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl p-6 border border-emerald-700/50 shadow-xl">
        <h2 class="text-xl font-semibold text-white mb-4">Informasi Sistem</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-server text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Server Status</h3>
                <p class="text-emerald-400 text-sm font-medium">Online</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-database text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Database</h3>
                <p class="text-emerald-400 text-sm font-medium">Connected</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-clock text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Last Login</h3>
                <p class="text-emerald-300 text-sm">{{ date('d M Y, H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection