@extends('layouts.guru')

@section('title', 'Mengkonfirmasi Nilai - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mengkonfirmasi Nilai</h1>
            <p class="text-emerald-400">Konfirmasi nilai yang telah diinput</p>
        </div>
        <a href="{{ route('guru.nilai.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-emerald-700/50">
            <h2 class="text-xl font-semibold text-white">Nilai Menunggu Konfirmasi</h2>
            <p class="text-emerald-400 text-sm mt-1">{{ count($nilaiPending) }} nilai menunggu konfirmasi</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-emerald-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-emerald-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-700/50">
                    @forelse($nilaiPending as $index => $item)
                        <tr class="hover:bg-emerald-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->nama_siswa }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->nis }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ $item->nama_mapel }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-500/20 text-blue-400">
                                    {{ ucfirst($item->jenis_nilai) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">{{ $item->nilai }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-300">{{ date('d/m/Y', strtotime($item->tanggal_nilai)) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <form action="{{ route('guru.nilai.konfirmasi.store', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Konfirmasi nilai ini?')" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-lg text-xs font-medium transition-all duration-200">
                                        <i class="fas fa-check mr-1"></i>Konfirmasi
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-emerald-400">
                                <i class="fas fa-check-circle text-4xl mb-4 opacity-50"></i>
                                <p>Tidak ada nilai yang menunggu konfirmasi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Konfirmasi Nilai</h3>
                <ul class="text-emerald-300 text-sm space-y-1">
                    <li>• Nilai yang telah dikonfirmasi tidak dapat diubah lagi</li>
                    <li>• Pastikan nilai yang diinput sudah benar sebelum dikonfirmasi</li>
                    <li>• Nilai yang dikonfirmasi akan langsung terlihat oleh siswa</li>
                    <li>• Konfirmasi nilai diperlukan untuk validasi data akademik</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection