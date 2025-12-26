@extends('layouts.tu')

@section('title', 'Mengelola Data Jurusan - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mengelola Data Jurusan</h1>
            <p class="text-purple-400">Kelola data jurusan dan program studi</p>
        </div>
        <a href="{{ route('tu.jurusan.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>Tambah Jurusan
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-purple-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Nama Jurusan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Total Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-700/50">
                    @forelse($jurusan as $index => $item)
                        <tr class="hover:bg-purple-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->kode_jurusan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->nama_jurusan }}</td>
                            <td class="px-6 py-4 text-sm text-purple-300">
                                {{ $item->deskripsi ? (strlen($item->deskripsi) > 50 ? substr($item->deskripsi, 0, 50) . '...' : $item->deskripsi) : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->total_kelas }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('tu.jurusan.show', $item->id) }}" class="text-blue-400 hover:text-blue-300 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('tu.jurusan.edit', $item->id) }}" class="text-yellow-400 hover:text-yellow-300 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tu.jurusan.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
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
                            <td colspan="6" class="px-6 py-8 text-center text-purple-400">
                                <i class="fas fa-graduation-cap text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada data jurusan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection