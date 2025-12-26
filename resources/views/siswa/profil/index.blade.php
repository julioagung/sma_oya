@extends('layouts.siswa')

@section('title', 'Profil Saya - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Profil Saya</h1>
            <p class="text-blue-400">Kelola informasi profil Anda</p>
        </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Profile Form -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl">
        <div class="p-6 border-b border-blue-700/50">
            <h2 class="text-xl font-semibold text-white">Informasi Profil</h2>
        </div>
        <div class="p-6">
            <form action="{{ route('siswa.profil.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-sm font-medium text-blue-300 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $siswa->name ?? '') }}" class="w-full px-4 py-3 bg-blue-700/50 border border-blue-600 rounded-lg text-white placeholder-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-blue-300 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $siswa->email ?? '') }}" class="w-full px-4 py-3 bg-blue-700/50 border border-blue-600 rounded-lg text-white placeholder-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>

                    <!-- NIS (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-blue-300 mb-2">NIS</label>
                        <input type="text" value="{{ $siswa->nis ?? '' }}" class="w-full px-4 py-3 bg-blue-700/30 border border-blue-600 rounded-lg text-blue-300 cursor-not-allowed" readonly>
                        <p class="text-blue-400 text-xs mt-1">NIS tidak dapat diubah</p>
                    </div>

                    <!-- Kelas (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-blue-300 mb-2">Kelas</label>
                        <input type="text" value="{{ $siswa->nama_kelas ?? '' }}" class="w-full px-4 py-3 bg-blue-700/30 border border-blue-600 rounded-lg text-blue-300 cursor-not-allowed" readonly>
                        <p class="text-blue-400 text-xs mt-1">Kelas tidak dapat diubah</p>
                    </div>

                    <!-- Jurusan (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-blue-300 mb-2">Jurusan</label>
                        <input type="text" value="{{ $siswa->nama_jurusan ?? '' }}" class="w-full px-4 py-3 bg-blue-700/30 border border-blue-600 rounded-lg text-blue-300 cursor-not-allowed" readonly>
                        <p class="text-blue-400 text-xs mt-1">Jurusan tidak dapat diubah</p>
                    </div>

                    <!-- No Telepon -->
                    <div>
                        <label class="block text-sm font-medium text-blue-300 mb-2">No Telepon</label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon', $siswa->no_telepon ?? '') }}" class="w-full px-4 py-3 bg-blue-700/50 border border-blue-600 rounded-lg text-white placeholder-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Alamat -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-blue-300 mb-2">Alamat</label>
                        <textarea name="alamat" rows="3" class="w-full px-4 py-3 bg-blue-700/50 border border-blue-600 rounded-lg text-white placeholder-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="window.location.reload()" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-undo mr-2"></i>Reset
                    </button>
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Profile Info -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Informasi Akun</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-graduation-cap text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Status Siswa</h3>
                <p class="text-blue-400 text-sm font-medium">Aktif</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-calendar text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Bergabung</h3>
                <p class="text-blue-300 text-sm">{{ date('d M Y', strtotime($siswa->created_at ?? now())) }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <i class="fas fa-edit text-2xl text-white"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Terakhir Update</h3>
                <p class="text-blue-300 text-sm">{{ date('d M Y', strtotime($siswa->updated_at ?? now())) }}</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('siswa.password.index') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                <i class="fas fa-lock text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Ubah Password</span>
                    <span class="text-blue-400 text-xs">Keamanan akun</span>
                </div>
            </a>
            <a href="{{ route('siswa.dashboard') }}" class="flex items-center p-4 bg-indigo-600/20 border border-indigo-500/30 rounded-lg hover:bg-indigo-600/30 hover:border-indigo-400/50 transition-all duration-200 group">
                <i class="fas fa-tachometer-alt text-indigo-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Dashboard</span>
                    <span class="text-indigo-400 text-xs">Kembali ke dashboard</span>
                </div>
            </a>
            <a href="{{ route('siswa.nilai.index') }}" class="flex items-center p-4 bg-purple-600/20 border border-purple-500/30 rounded-lg hover:bg-purple-600/30 hover:border-purple-400/50 transition-all duration-200 group">
                <i class="fas fa-chart-line text-purple-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Lihat Nilai</span>
                    <span class="text-purple-400 text-xs">Nilai akademik</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-blue-800/80 backdrop-blur-md rounded-xl border border-blue-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Profil</h3>
                <ul class="text-blue-300 text-sm space-y-1">
                    <li>• Pastikan data profil Anda selalu terbaru dan akurat</li>
                    <li>• Email digunakan untuk notifikasi sistem dan komunikasi</li>
                    <li>• Data akademik seperti NIS dan kelas tidak dapat diubah</li>
                    <li>• Hubungi admin jika ada kesalahan data yang tidak dapat diubah</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection