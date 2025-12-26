@extends('layouts.siswa')

@section('title', 'Melihat Nilai - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Melihat Nilai</h1>
            <p class="text-blue-400">Daftar nilai akademik Anda</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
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
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Rata-rata</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['rata_rata'], 1) }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-star text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Nilai Tertinggi</p>
                    <p class="text-3xl font-bold">{{ $stats['nilai_tertinggi'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-arrow-up text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Nilai Terendah</p>
                    <p class="text-3xl font-bold">{{ $stats['nilai_terendah'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-arrow-down text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Nilai per Mata Pelajaran -->
    @foreach($nilaiGrouped as $mapel => $nilaiMapel)
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl">
            <div class="p-6 border-b border-blue-700/50">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-white">{{ $mapel }}</h2>
                    <div class="text-right">
                        <p class="text-blue-300 text-sm">Rata-rata</p>
                        <p class="text-2xl font-bold {{ $nilaiMapel->avg('nilai') >= 75 ? 'text-green-400' : ($nilaiMapel->avg('nilai') >= 65 ? 'text-yellow-400' : 'text-red-400') }}">
                            {{ number_format($nilaiMapel->avg('nilai'), 1) }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-blue-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Jenis Nilai</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Nilai</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Bobot</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Guru</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-700/50">
                        @foreach($nilaiMapel as $nilai)
                            <tr class="hover:bg-blue-700/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-500/20 text-purple-400">
                                        {{ ucfirst($nilai->jenis_nilai) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-2xl font-bold {{ $nilai->nilai >= 75 ? 'text-green-400' : ($nilai->nilai >= 65 ? 'text-yellow-400' : 'text-red-400') }}">
                                        {{ $nilai->nilai }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $nilai->bobot }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $nilai->tanggal_nilai ? date('d/m/Y', strtotime($nilai->tanggal_nilai)) : date('d/m/Y', strtotime($nilai->created_at)) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $nilai->nama_guru }}</td>
                                <td class="px-6 py-4 text-sm text-blue-300">{{ $nilai->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    @if($nilaiGrouped->isEmpty())
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-12 text-center">
            <i class="fas fa-chart-line text-6xl text-blue-400 mb-4 opacity-50"></i>
            <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Nilai</h3>
            <p class="text-blue-400">Nilai Anda akan muncul di sini setelah guru menginput dan mengkonfirmasi</p>
        </div>
    @endif

    <!-- Info Card -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Nilai</h3>
                <ul class="text-blue-300 text-sm space-y-1">
                    <li>• Nilai ditampilkan berdasarkan mata pelajaran</li>
                    <li>• Hanya nilai yang telah dikonfirmasi guru yang ditampilkan</li>
                    <li>• Warna hijau: Nilai ≥ 75, Kuning: 65-74, Merah: < 65</li>
                    <li>• Hubungi guru mata pelajaran jika ada pertanyaan tentang nilai</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection