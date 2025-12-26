@extends('layouts.tu')

@section('title', 'Melihat Data Akademik Siswa - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Melihat Data Akademik Siswa</h1>
            <p class="text-purple-400">Lihat dan analisis data akademik siswa per kelas</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <form method="GET" action="{{ route('tu.akademik.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Kelas -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Pilih Kelas</label>
                    <select name="kelas_id" required
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}" {{ $selected_kelas == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }} - {{ $item->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Semester -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Semester</label>
                    <select name="semester"
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="ganjil" {{ $semester == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="genap" {{ $semester == 'genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <!-- Submit -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-search mr-2"></i>Tampilkan Data
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($selected_kelas && count($siswa_akademik) > 0)
    <!-- Export Button -->
    <div class="flex justify-end">
        <a href="{{ route('tu.akademik.export_kelas', ['kelas_id' => $selected_kelas, 'semester' => $semester]) }}" 
           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-download mr-2"></i>Export Data
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-purple-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Nama Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Rata-rata</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Total Mapel</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Mapel Lulus</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-700/50">
                    @foreach($siswa_akademik as $index => $item)
                        <tr class="hover:bg-purple-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->nis }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->nama_siswa }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">
                                {{ $item->rata_rata ? number_format($item->rata_rata, 2) : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->total_mapel }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->mapel_lulus }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->rata_rata >= 75)
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-500/20 text-green-400">
                                        Lulus
                                    </span>
                                @elseif($item->rata_rata >= 60)
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-500/20 text-yellow-400">
                                        Remedial
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-500/20 text-red-400">
                                        Tidak Lulus
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('tu.akademik.show', ['id' => $item->id, 'semester' => $semester]) }}" 
                                   class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded text-xs transition-all duration-200">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @elseif($selected_kelas)
    <!-- No Data -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-8 text-center">
        <i class="fas fa-chart-line text-4xl text-purple-400 mb-4 opacity-50"></i>
        <p class="text-purple-400">Belum ada data akademik untuk kelas yang dipilih</p>
    </div>
    @else
    <!-- Select Class First -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-8 text-center">
        <i class="fas fa-search text-4xl text-purple-400 mb-4 opacity-50"></i>
        <p class="text-purple-400">Pilih kelas untuk melihat data akademik siswa</p>
    </div>
    @endif
</div>
@endsection