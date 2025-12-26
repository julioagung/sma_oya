@extends('layouts.tu')

@section('title', 'Mengelola Data Administrasi - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mengelola Data Administrasi</h1>
            <p class="text-purple-400">Kelola data staff administrasi dan TU</p>
        </div>
        <a href="{{ route('tu.administrasi.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>Tambah Staff
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-purple-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">No HP</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Bergabung</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-700/50">
                    @forelse($administrasi as $index => $item)
                        <tr class="hover:bg-purple-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->no_hp ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-purple-300">
                                {{ $item->alamat ? (strlen($item->alamat) > 30 ? substr($item->alamat, 0, 30) . '...' : $item->alamat) : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ date('d/m/Y', strtotime($item->created_at)) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('tu.administrasi.show', $item->id) }}" class="text-blue-400 hover:text-blue-300 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('tu.administrasi.edit', $item->id) }}" class="text-yellow-400 hover:text-yellow-300 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($item->id != auth()->id())
                                <form action="{{ route('tu.administrasi.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus staff administrasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-purple-400">
                                <i class="fas fa-user-shield text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada data staff administrasi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection