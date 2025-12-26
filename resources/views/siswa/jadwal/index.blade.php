@extends('layouts.siswa')

@section('title', 'Jadwal Pelajaran - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Jadwal Pelajaran</h1>
            <p class="text-blue-400">Jadwal pelajaran kelas Anda</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Jadwal</p>
                    <p class="text-3xl font-bold">{{ $jadwalGrouped->flatten()->count() }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Hari Aktif</p>
                    <p class="text-3xl font-bold">{{ $jadwalGrouped->count() }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-calendar-week text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Mata Pelajaran</p>
                    <p class="text-3xl font-bold">{{ $jadwalGrouped->flatten()->unique('mata_pelajaran_id')->count() }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-book text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Total Guru</p>
                    <p class="text-3xl font-bold">{{ $jadwalGrouped->flatten()->unique('guru_id')->count() }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-chalkboard-teacher text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal per Hari -->
    @foreach($hariOrder as $hari)
        @if($jadwalGrouped->has($hari))
            <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl">
                <div class="p-6 border-b border-blue-700/50">
                    <h2 class="text-xl font-semibold text-white">{{ $hariIndonesia[$hari] }}</h2>
                    <p class="text-blue-400 text-sm">{{ $jadwalGrouped[$hari]->count() }} mata pelajaran</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-blue-700/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Jam</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Mata Pelajaran</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Guru</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Ruangan</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-700/50">
                            @foreach($jadwalGrouped[$hari] as $item)
                                <tr class="hover:bg-blue-700/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                        {{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $item->nama_mapel }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $item->nama_guru }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $item->ruangan }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">
                                        @php
                                            $mulai = strtotime($item->jam_mulai);
                                            $selesai = strtotime($item->jam_selesai);
                                            $durasi = ($selesai - $mulai) / 60; // dalam menit
                                        @endphp
                                        {{ $durasi }} menit
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endforeach

    @if($jadwalGrouped->isEmpty())
        <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-12 text-center">
            <i class="fas fa-calendar-times text-6xl text-blue-400 mb-4 opacity-50"></i>
            <h3 class="text-xl font-semibold text-white mb-2">Tidak Ada Jadwal</h3>
            <p class="text-blue-400">Jadwal pelajaran belum tersedia untuk kelas Anda</p>
        </div>
    @endif

    <!-- Jadwal Hari Ini -->
    @php
        $hariIni = date('l');
        $jadwalHariIni = $jadwalGrouped->get($hariIni, collect());
    @endphp
    
    @if($jadwalHariIni->isNotEmpty())
        <div class="bg-gradient-to-r from-green-600 to-emerald-700 rounded-xl p-6 text-white shadow-xl">
            <h2 class="text-xl font-semibold mb-4">
                <i class="fas fa-clock mr-2"></i>Jadwal Hari Ini ({{ $hariIndonesia[$hariIni] }})
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($jadwalHariIni as $item)
                    <div class="bg-white/10 rounded-lg p-4 border border-white/20">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-green-100 text-sm font-medium">{{ date('H:i', strtotime($item->jam_mulai)) }} - {{ date('H:i', strtotime($item->jam_selesai)) }}</span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-white/20 text-white">{{ $item->ruangan }}</span>
                        </div>
                        <h3 class="text-white font-semibold">{{ $item->nama_mapel }}</h3>
                        <p class="text-green-200 text-sm">{{ $item->nama_guru }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Info Card -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Jadwal</h3>
                <ul class="text-blue-300 text-sm space-y-1">
                    <li>• Jadwal ditampilkan berdasarkan hari dalam seminggu</li>
                    <li>• Pastikan Anda hadir tepat waktu sesuai jadwal</li>
                    <li>• Jika ada perubahan jadwal, akan ada pengumuman khusus</li>
                    <li>• Jadwal hari ini ditampilkan secara khusus di bagian bawah</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection