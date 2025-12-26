@extends('layouts.admin')

@section('title', 'Laporan Akademik - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Laporan Akademik</h1>
            <p class="text-slate-400">Kelola laporan semester dan kenaikan kelas</p>
        </div>
        <a href="{{ route('admin.laporan-akademik.create') }}" class="bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>Buat Laporan
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-slate-800/80 backdrop-blur-md rounded-xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Tahun Ajaran</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Semester</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Rata-rata</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($laporan as $index => $item)
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->nama_siswa }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $item->nis }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $item->tahun_ajaran }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $item->semester == 'ganjil' ? 'bg-blue-500/20 text-blue-400' : 'bg-purple-500/20 text-purple-400' }}">
                                    {{ ucfirst($item->semester) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white">{{ number_format($item->rata_rata_nilai, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->status_naik_kelas == 'naik')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-500/20 text-emerald-400">Naik</span>
                                @elseif($item->status_naik_kelas == 'lulus')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-500/20 text-blue-400">Lulus</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-500/20 text-red-400">Tidak Naik</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('admin.laporan-akademik.show', $item->id) }}" class="text-blue-400 hover:text-blue-300">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.laporan-akademik.edit', $item->id) }}" class="text-yellow-400 hover:text-yellow-300">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.laporan-akademik.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-slate-400">
                                <i class="fas fa-file-alt text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada laporan akademik</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection