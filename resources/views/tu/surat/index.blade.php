@extends('layouts.tu')

@section('title', 'Mengelola Surat Keterangan & Dokumen - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mengelola Surat Keterangan & Dokumen</h1>
            <p class="text-purple-400">Kelola surat keterangan dan dokumen sekolah</p>
        </div>
        <a href="{{ route('tu.surat.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>Buat Surat
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-purple-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Nomor Surat</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Jenis Surat</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Pemohon</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-700/50">
                    @forelse($surat as $index => $item)
                        <tr class="hover:bg-purple-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->nomor_surat }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ ucwords(str_replace('_', ' ', $item->jenis_surat)) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ $item->nama_siswa ?? $item->nama_pemohon }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->status === 'printed')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-500/20 text-green-400">
                                        Dicetak
                                    </span>
                                @elseif($item->status === 'approved')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-500/20 text-blue-400">
                                        Disetujui
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-500/20 text-yellow-400">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ date('d/m/Y', strtotime($item->created_at)) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('tu.surat.show', $item->id) }}" class="text-blue-400 hover:text-blue-300 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('tu.surat.edit', $item->id) }}" class="text-yellow-400 hover:text-yellow-300 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tu.surat.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus surat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-purple-400">
                                <i class="fas fa-file-alt text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada surat keterangan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection