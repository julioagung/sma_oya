@extends('layouts.siswa')

@section('title', 'Dashboard Siswa - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 text-white shadow-xl">
        <h1 class="text-2xl font-bold mb-2">Dashboard Siswa</h1>
        <p class="text-blue-100">Selamat datang di sistem informasi akademik SMA OYA</p>
        @if($siswa)
            <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="text-blue-200">NIS:</span>
                    <span class="text-white font-medium">{{ $siswa->nis }}</span>
                </div>
                <div>
                    <span class="text-blue-200">Kelas:</span>
                    <span class="text-white font-medium">{{ $siswa->nama_kelas }}</span>
                </div>
                <div>
                    <span class="text-blue-200">Jurusan:</span>
                    <span class="text-white font-medium">{{ $siswa->nama_jurusan }}</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Nilai -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Nilai</p>
                    <p class="text-3xl font-bold">{{ $stats['total_nilai'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('siswa.nilai.index') }}" class="text-green-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Rata-rata Nilai -->
        <div class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Rata-rata Nilai</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['rata_rata'], 1) }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-star text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-yellow-100 text-sm">
                    @if($stats['rata_rata'] >= 85)
                        Sangat Baik
                    @elseif($stats['rata_rata'] >= 75)
                        Baik
                    @elseif($stats['rata_rata'] >= 65)
                        Cukup
                    @else
                        Perlu Perbaikan
                    @endif
                </span>
            </div>
        </div>

        <!-- Total Mata Pelajaran -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Mata Pelajaran</p>
                    <p class="text-3xl font-bold">{{ $stats['total_mapel'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-book text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('siswa.jadwal.index') }}" class="text-purple-100 hover:text-white text-sm font-medium">
                    Lihat jadwal <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Absensi Bulan Ini -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Absensi Bulan Ini</p>
                    <p class="text-3xl font-bold">{{ $stats['absensi_bulan_ini'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-user-check text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('siswa.absensi.index') }}" class="text-blue-100 hover:text-white text-sm font-medium">
                    Lihat detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Jadwal Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Quick Actions Card -->
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl p-6 border border-blue-700/50 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('siswa.nilai.index') }}" class="flex items-center p-4 bg-green-600/20 border border-green-500/30 rounded-lg hover:bg-green-600/30 hover:border-green-400/50 transition-all duration-200 group">
                    <i class="fas fa-chart-line text-green-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Lihat Nilai</span>
                </a>
                <a href="{{ route('siswa.jadwal.index') }}" class="flex items-center p-4 bg-purple-600/20 border border-purple-500/30 rounded-lg hover:bg-purple-600/30 hover:border-purple-400/50 transition-all duration-200 group">
                    <i class="fas fa-calendar-alt text-purple-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Jadwal</span>
                </a>
                <a href="{{ route('siswa.absensi.index') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                    <i class="fas fa-user-check text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Absensi</span>
                </a>
                <a href="{{ route('siswa.profil.index') }}" class="flex items-center p-4 bg-indigo-600/20 border border-indigo-500/30 rounded-lg hover:bg-indigo-600/30 hover:border-indigo-400/50 transition-all duration-200 group">
                    <i class="fas fa-user text-indigo-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <span class="text-white text-sm font-medium">Profil</span>
                </a>
            </div>
        </div>

        <!-- Jadwal Hari Ini -->
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl p-6 border border-blue-700/50 shadow-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Jadwal Hari Ini</h2>
            <div class="space-y-3">
                @forelse($jadwalHariIni as $jadwal)
                    <div class="flex items-center p-3 bg-blue-700/50 rounded-lg border border-blue-600/30 hover:bg-blue-700/70 transition-colors">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-white text-sm font-medium">{{ $jadwal->nama_mapel }}</p>
                            <p class="text-blue-300 text-xs">{{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}</p>
                            <p class="text-blue-400 text-xs">{{ $jadwal->nama_guru }} • {{ $jadwal->ruangan }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-4xl text-blue-400 mb-2 opacity-50"></i>
                        <p class="text-blue-300">Tidak ada jadwal hari ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Nilai Terbaru & Pengumuman -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Nilai Terbaru -->
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl p-6 border border-blue-700/50 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-white">Nilai Terbaru</h2>
                <a href="{{ route('siswa.nilai.index') }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                    Lihat semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-3">
                @forelse($nilaiTerbaru as $nilai)
                    <div class="flex items-center justify-between p-3 bg-blue-700/30 rounded-lg border border-blue-600/30">
                        <div class="flex-1">
                            <p class="text-white text-sm font-medium">{{ $nilai->nama_mapel }}</p>
                            <p class="text-blue-300 text-xs">{{ ucfirst($nilai->jenis_nilai) }} • {{ $nilai->nama_guru }}</p>
                            <p class="text-blue-400 text-xs">{{ $nilai->tanggal_nilai ? date('d M Y', strtotime($nilai->tanggal_nilai)) : date('d M Y', strtotime($nilai->created_at)) }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold {{ $nilai->nilai >= 75 ? 'text-green-400' : ($nilai->nilai >= 65 ? 'text-yellow-400' : 'text-red-400') }}">
                                {{ $nilai->nilai }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-chart-line text-4xl text-blue-400 mb-2 opacity-50"></i>
                        <p class="text-blue-300">Belum ada nilai</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pengumuman Terbaru -->
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl p-6 border border-blue-700/50 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-white">Pengumuman Terbaru</h2>
                <a href="{{ route('siswa.pengumuman.index') }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                    Lihat semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-4">
                @forelse($pengumuman as $item)
                    <div class="flex items-start p-4 bg-blue-700/30 rounded-lg border border-blue-600/30 hover:bg-blue-700/50 transition-colors">
                        <div class="w-10 h-10 bg-gradient-to-r {{ $item->is_urgent ? 'from-red-500 to-red-600' : 'from-blue-500 to-indigo-600' }} rounded-full flex items-center justify-center mr-3 shadow-lg flex-shrink-0">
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
                            <p class="text-blue-300 text-xs mb-2">{{ strlen($item->isi) > 80 ? substr($item->isi, 0, 80) . '...' : $item->isi }}</p>
                            <div class="flex items-center space-x-4 text-xs text-blue-400">
                                <span><i class="fas fa-calendar mr-1"></i>{{ date('d/m/Y', strtotime($item->created_at)) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-bullhorn text-4xl text-blue-400 mb-2 opacity-50"></i>
                        <p class="text-blue-300">Tidak ada pengumuman</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl p-6 border border-blue-700/50 shadow-xl">
        <h2 class="text-xl font-semibold text-white mb-4">Informasi Sistem</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-graduation-cap text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Status Siswa</h3>
                <p class="text-blue-400 text-sm font-medium">Aktif</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-calendar-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Semester</h3>
                <p class="text-blue-400 text-sm font-medium">{{ date('n') <= 6 ? 'Genap' : 'Ganjil' }} {{ date('Y') }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-clock text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Last Login</h3>
                <p class="text-blue-300 text-sm">{{ date('d M Y, H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection