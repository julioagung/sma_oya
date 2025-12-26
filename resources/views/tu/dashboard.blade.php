@extends('layouts.tu')

@section('title', 'Dashboard TU - SIAKAD SMA OYA')

@section('content')
<div class="space-y-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-purple-800/80 to-indigo-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p class="text-purple-300 text-lg">Kelola administrasi dan data sekolah dengan efisien</p>
            </div>
            <div class="hidden md:block">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-user-shield text-white text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Siswa -->
        <div class="bg-gradient-to-br from-blue-800/80 to-blue-900/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-300 text-sm font-medium">Total Siswa</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_siswa'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-graduate text-blue-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Guru -->
        <div class="bg-gradient-to-br from-green-800/80 to-green-900/80 backdrop-blur-md rounded-xl border border-green-700/50 shadow-xl p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-300 text-sm font-medium">Total Guru</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_guru'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-green-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Kelas -->
        <div class="bg-gradient-to-br from-yellow-800/80 to-yellow-900/80 backdrop-blur-md rounded-xl border border-yellow-700/50 shadow-xl p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-300 text-sm font-medium">Total Kelas</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_kelas'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-door-open text-yellow-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Jurusan -->
        <div class="bg-gradient-to-br from-purple-800/80 to-purple-900/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6 hover:shadow-2xl transition-all duration-300 hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-300 text-sm font-medium">Total Jurusan</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_jurusan'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-purple-400 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <h2 class="text-xl font-bold text-white mb-6">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('tu.siswa.index') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white p-4 rounded-lg transition-all duration-200 hover:shadow-lg group">
                <div class="flex items-center">
                    <i class="fas fa-user-graduate text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
                    <div>
                        <p class="font-semibold">Data Siswa</p>
                        <p class="text-sm opacity-80">Kelola data siswa</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('tu.guru.index') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white p-4 rounded-lg transition-all duration-200 hover:shadow-lg group">
                <div class="flex items-center">
                    <i class="fas fa-chalkboard-teacher text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
                    <div>
                        <p class="font-semibold">Data Guru</p>
                        <p class="text-sm opacity-80">Kelola data guru</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('tu.kelengkapan.index') }}" class="bg-gradient-to-r from-yellow-600 to-yellow-700 hover:from-yellow-700 hover:to-yellow-800 text-white p-4 rounded-lg transition-all duration-200 hover:shadow-lg group">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
                    <div>
                        <p class="font-semibold">Validasi Berkas</p>
                        <p class="text-sm opacity-80">{{ $stats['berkas_pending'] ?? 0 }} menunggu</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('tu.surat.index') }}" class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white p-4 rounded-lg transition-all duration-200 hover:shadow-lg group">
                <div class="flex items-center">
                    <i class="fas fa-file-alt text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
                    <div>
                        <p class="font-semibold">Surat Keterangan</p>
                        <p class="text-sm opacity-80">Kelola dokumen</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activities & Status -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activities -->
        <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
            <h3 class="text-lg font-bold text-white mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-3">
                @if(isset($recent_activities) && count($recent_activities) > 0)
                    @foreach($recent_activities as $activity)
                    <div class="flex items-center p-3 bg-purple-700/30 rounded-lg">
                        <div class="w-10 h-10 bg-{{ $activity['color'] }}-500/20 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-400"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-white text-sm font-medium">{{ $activity['message'] }}</p>
                            <p class="text-purple-300 text-xs">{{ $activity['count'] ?? 0 }} item</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center text-purple-400 py-4">
                        <i class="fas fa-info-circle text-2xl mb-2"></i>
                        <p>Belum ada aktivitas hari ini</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Status Berkas -->
        <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
            <h3 class="text-lg font-bold text-white mb-4">Status Berkas Siswa</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-green-500/10 rounded-lg border border-green-500/20">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                        <span class="text-white">Berkas Terverifikasi</span>
                    </div>
                    <span class="text-green-400 font-bold">{{ $stats['berkas_verified'] ?? 0 }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-yellow-500/10 rounded-lg border border-yellow-500/20">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-yellow-400 mr-3"></i>
                        <span class="text-white">Menunggu Validasi</span>
                    </div>
                    <span class="text-yellow-400 font-bold">{{ $stats['berkas_pending'] ?? 0 }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-blue-500/10 rounded-lg border border-blue-500/20">
                    <div class="flex items-center">
                        <i class="fas fa-file-alt text-blue-400 mr-3"></i>
                        <span class="text-white">Surat Bulan Ini</span>
                    </div>
                    <span class="text-blue-400 font-bold">{{ $stats['surat_bulan_ini'] ?? 0 }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-purple-500/10 rounded-lg border border-purple-500/20">
                    <div class="flex items-center">
                        <i class="fas fa-print text-purple-400 mr-3"></i>
                        <span class="text-white">Laporan Bulan Ini</span>
                    </div>
                    <span class="text-purple-400 font-bold">{{ $stats['laporan_bulan_ini'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection