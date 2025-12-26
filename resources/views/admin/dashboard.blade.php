@extends('layouts.admin')

@section('title', 'Dashboard Admin - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-cyan-600 to-blue-700 rounded-xl p-6 text-white shadow-xl">
        <h1 class="text-2xl font-bold mb-2">Dashboard Administrator</h1>
        <p class="text-cyan-100">Selamat datang di sistem informasi akademik SMA OYA</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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
                <a href="{{ route('admin.siswa.index') }}" class="text-emerald-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Guru -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Guru</p>
                    <p class="text-3xl font-bold">{{ $stats['total_guru'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-chalkboard-teacher text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.guru.index') }}" class="text-blue-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Kelas -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Total Kelas</p>
                    <p class="text-3xl font-bold">{{ $stats['total_kelas'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-door-open text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.kelas.index') }}" class="text-purple-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Mata Pelajaran -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Mata Pelajaran</p>
                    <p class="text-3xl font-bold">{{ $stats['total_mapel'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-book text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.mata-pelajaran.index') }}" class="text-orange-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Jurusan -->
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Total Jurusan</p>
                    <p class="text-3xl font-bold">{{ $stats['total_jurusan'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-graduation-cap text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.jurusan.index') }}" class="text-red-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Admin -->
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium">Total Admin</p>
                    <p class="text-3xl font-bold">{{ $stats['total_admin'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-user-shield text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.admins.index') }}" class="text-indigo-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Quick Actions Card -->
        <div class="bg-slate-800/80 backdrop-blur-md rounded-xl p-6 border border-slate-700/50 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.siswa.create') }}" class="flex items-center p-4 bg-emerald-600/20 border border-emerald-500/30 rounded-lg hover:bg-emerald-600/30 hover:border-emerald-400/50 transition-all duration-200 group">
                    <i class="fas fa-user-plus text-emerald-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Tambah Siswa</span>
                </a>
                <a href="{{ route('admin.guru.create') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                    <i class="fas fa-user-tie text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Tambah Guru</span>
                </a>
                <a href="{{ route('admin.kelas.create') }}" class="flex items-center p-4 bg-purple-600/20 border border-purple-500/30 rounded-lg hover:bg-purple-600/30 hover:border-purple-400/50 transition-all duration-200 group">
                    <i class="fas fa-plus-circle text-purple-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Buat Kelas</span>
                </a>
                <a href="{{ route('admin.pengumuman.create') }}" class="flex items-center p-4 bg-orange-600/20 border border-orange-500/30 rounded-lg hover:bg-orange-600/30 hover:border-orange-400/50 transition-all duration-200 group">
                    <i class="fas fa-bullhorn text-orange-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Buat Pengumuman</span>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-slate-800/80 backdrop-blur-md rounded-xl p-6 border border-slate-700/50 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Aktivitas Terbaru</h2>
            <div class="space-y-4">
                <div class="flex items-center p-3 bg-slate-700/50 rounded-lg border border-slate-600/30 hover:bg-slate-700/70 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mr-3 shadow-lg">
                        <i class="fas fa-user-plus text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-white text-sm font-medium">Siswa baru ditambahkan</p>
                        <p class="text-slate-400 text-xs">2 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-center p-3 bg-slate-700/50 rounded-lg border border-slate-600/30 hover:bg-slate-700/70 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-3 shadow-lg">
                        <i class="fas fa-edit text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-white text-sm font-medium">Data guru diperbarui</p>
                        <p class="text-slate-400 text-xs">5 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-center p-3 bg-slate-700/50 rounded-lg border border-slate-600/30 hover:bg-slate-700/70 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center mr-3 shadow-lg">
                        <i class="fas fa-calendar text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-white text-sm font-medium">Jadwal pelajaran dibuat</p>
                        <p class="text-slate-400 text-xs">1 hari yang lalu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-slate-800/80 backdrop-blur-md rounded-xl p-6 border border-slate-700/50 shadow-xl">
        <h2 class="text-xl font-semibold text-white mb-4">Informasi Sistem</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-server text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Server Status</h3>
                <p class="text-emerald-400 text-sm font-medium">Online</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-database text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Database</h3>
                <p class="text-emerald-400 text-sm font-medium">Connected</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-clock text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Last Backup</h3>
                <p class="text-slate-300 text-sm">{{ date('d M Y, H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection