@extends('layouts.guru')

@section('title', 'Detail Kelas - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-emerald-400">{{ $kelas->nama_jurusan }} - Tingkat {{ $kelas->tingkat }}</p>
        </div>
        <a href="{{ route('guru.kelas.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Kelas Info -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Informasi Kelas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-users text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Total Siswa</h3>
                <p class="text-emerald-400 text-2xl font-bold">{{ count($siswa) }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-calendar-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Jadwal Mengajar</h3>
                <p class="text-emerald-400 text-2xl font-bold">{{ count($jadwal) }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-user-tie text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Wali Kelas</h3>
                <p class="text-emerald-400 text-sm">{{ $kelas->wali_kelas ?? 'Belum ditentukan' }}</p>
            </div>
        </div>
    </div>

    <!-- Jadwal Mengajar -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl">
        <div class="p-6 border-b border-emerald-700/50">
            <h2 class="text-xl font-semibold text-white">Jadwal Mengajar</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-emerald-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Hari</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Jam</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Ruangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-700/50">
                    @forelse($jadwal as $item)
                        <tr class="hover:bg-emerald-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                @php
                                    $hariIndonesia = [
                                        'Monday' => 'Senin',
                                        'Tuesday' => 'Selasa',
                                        'Wednesday' => 'Rabu',
                                        'Thursday' => 'Kamis',
                                        'Friday' => 'Jumat',
                                        'Saturday' => 'Sabtu',
                                        'Sunday' => 'Minggu'
                                    ];
                                @endphp
                                {{ $hariIndonesia[$item->hari] ?? $item->hari }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->nama_mapel }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">
                                {{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->ruangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-emerald-400">
                                <i class="fas fa-calendar-times text-4xl mb-4 opacity-50"></i>
                                <p>Tidak ada jadwal mengajar</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daftar Siswa -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl">
        <div class="p-6 border-b border-emerald-700/50">
            <h2 class="text-xl font-semibold text-white">Daftar Siswa</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-emerald-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Nama Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Jenis Kelamin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-700/50">
                    @forelse($siswa as $index => $item)
                        <tr class="hover:bg-emerald-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->nis }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $item->jenis_kelamin == 'L' ? 'bg-blue-500/20 text-blue-400' : 'bg-pink-500/20 text-pink-400' }}">
                                    {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-emerald-400">
                                <i class="fas fa-user-graduate text-4xl mb-4 opacity-50"></i>
                                <p>Tidak ada siswa di kelas ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('guru.nilai.kelola') }}" class="flex items-center p-4 bg-emerald-600/20 border border-emerald-500/30 rounded-lg hover:bg-emerald-600/30 hover:border-emerald-400/50 transition-all duration-200 group">
                <i class="fas fa-edit text-emerald-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Input Nilai</span>
                    <span class="text-emerald-400 text-xs">Kelola nilai siswa</span>
                </div>
            </a>
            <a href="{{ route('guru.nilai.index') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                <i class="fas fa-chart-line text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Lihat Nilai</span>
                    <span class="text-blue-400 text-xs">Daftar nilai siswa</span>
                </div>
            </a>
            <a href="{{ route('guru.jadwal.index') }}" class="flex items-center p-4 bg-purple-600/20 border border-purple-500/30 rounded-lg hover:bg-purple-600/30 hover:border-purple-400/50 transition-all duration-200 group">
                <i class="fas fa-calendar-alt text-purple-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Jadwal Lengkap</span>
                    <span class="text-purple-400 text-xs">Semua jadwal mengajar</span>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection