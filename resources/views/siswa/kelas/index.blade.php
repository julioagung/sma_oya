@extends('layouts.siswa')

@section('title', 'Teman Sekelas - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Teman Sekelas</h1>
            <p class="text-blue-400">Informasi kelas dan teman sekelas Anda</p>
        </div>
    </div>

    <!-- Kelas Info -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Informasi Kelas</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-graduation-cap text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Kelas</h3>
                <p class="text-blue-400 text-sm font-medium">{{ $kelas->nama_kelas }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-layer-group text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Tingkat</h3>
                <p class="text-blue-400 text-sm font-medium">Kelas {{ $kelas->tingkat }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-cogs text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Jurusan</h3>
                <p class="text-blue-400 text-sm font-medium">{{ $kelas->nama_jurusan }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-user-tie text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Wali Kelas</h3>
                <p class="text-blue-400 text-sm font-medium">{{ $kelas->wali_kelas ?? 'Belum ditentukan' }}</p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Siswa</p>
                    <p class="text-3xl font-bold">{{ count($temanSekelas) + 1 }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Mata Pelajaran</p>
                    <p class="text-3xl font-bold">{{ count($mataPelajaran) }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-book text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Total Guru</p>
                    <p class="text-3xl font-bold">{{ count($mataPelajaran) }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-chalkboard-teacher text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Teman Sekelas -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl">
        <div class="p-6 border-b border-blue-700/50">
            <h2 class="text-xl font-semibold text-white">Daftar Teman Sekelas</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-blue-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Nama Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-blue-300 uppercase tracking-wider">Jenis Kelamin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-700/50">
                    <!-- Current User -->
                    <tr class="bg-blue-600/20 hover:bg-blue-600/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $siswa->nis }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">
                            {{ auth()->user()->name }} 
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-500/20 text-green-400 ml-2">Anda</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ auth()->user()->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $siswa->jenis_kelamin == 'L' ? 'bg-blue-500/20 text-blue-400' : 'bg-pink-500/20 text-pink-400' }}">
                                {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </td>
                    </tr>
                    
                    @forelse($temanSekelas as $index => $teman)
                        <tr class="hover:bg-blue-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $teman->nis }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $teman->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">{{ $teman->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-300">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $teman->jenis_kelamin == 'L' ? 'bg-blue-500/20 text-blue-400' : 'bg-pink-500/20 text-pink-400' }}">
                                    {{ $teman->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-blue-400">
                                <i class="fas fa-users text-4xl mb-4 opacity-50"></i>
                                <p>Tidak ada teman sekelas lainnya</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mata Pelajaran -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl">
        <div class="p-6 border-b border-blue-700/50">
            <h2 class="text-xl font-semibold text-white">Mata Pelajaran</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($mataPelajaran as $mapel)
                    <div class="bg-blue-700/30 rounded-lg p-4 border border-blue-600/30">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-book text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-medium">{{ $mapel->nama_mapel }}</h3>
                                <p class="text-blue-300 text-sm">{{ $mapel->nama_guru }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8">
                        <i class="fas fa-book text-4xl text-blue-400 mb-4 opacity-50"></i>
                        <p class="text-blue-400">Tidak ada mata pelajaran</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Kelas</h3>
                <ul class="text-blue-300 text-sm space-y-1">
                    <li>• Data teman sekelas ditampilkan berdasarkan kelas yang sama</li>
                    <li>• Informasi kontak dapat digunakan untuk komunikasi akademik</li>
                    <li>• Mata pelajaran dan guru pengampu ditampilkan untuk referensi</li>
                    <li>• Hubungi wali kelas jika ada pertanyaan tentang kelas</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection