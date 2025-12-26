@extends('layouts.siswa')

@section('title', 'Absensi - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Absensi</h1>
            <p class="text-blue-400">Rekap kehadiran Anda</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Hadir</p>
                    <p class="text-3xl font-bold">{{ $stats['total_hadir'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-check text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Sakit</p>
                    <p class="text-3xl font-bold">{{ $stats['total_sakit'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-thermometer-half text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Izin</p>
                    <p class="text-3xl font-bold">{{ $stats['total_izin'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-hand-paper text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Alpha</p>
                    <p class="text-3xl font-bold">{{ $stats['total_alpha'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-times text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Persentase</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['persentase_kehadiran'], 1) }}%</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-percentage text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Absensi -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-blue-700/50">
            <h2 class="text-xl font-semibold text-white">Riwayat Absensi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-blue-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-700/50">
                    @forelse($absensi as $item)
                        <tr class="hover:bg-blue-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ date('d/m/Y', strtotime($item->tanggal)) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $item->nama_mapel }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'hadir' => 'bg-green-500/20 text-green-400',
                                        'sakit' => 'bg-yellow-500/20 text-yellow-400',
                                        'izin' => 'bg-blue-500/20 text-blue-400',
                                        'alpha' => 'bg-red-500/20 text-red-400'
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColors[$item->status] ?? 'bg-gray-500/20 text-gray-400' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-blue-300">{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-blue-400">
                                <i class="fas fa-user-check text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada data absensi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Absensi</h3>
                <ul class="text-blue-300 text-sm space-y-1">
                    <li>• Absensi dicatat oleh guru setiap mata pelajaran</li>
                    <li>• Persentase kehadiran dihitung dari total kehadiran</li>
                    <li>• Jika sakit atau izin, pastikan ada surat keterangan</li>
                    <li>• Hubungi wali kelas jika ada kesalahan data absensi</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection