@extends('layouts.tu')

@section('title', 'Tambah Data Guru - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('tu.guru.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Data Guru</h1>
            <p class="text-purple-400">Tambahkan data guru baru</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <form action="{{ route('tu.guru.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIP -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip') }}" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('nip')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mata Pelajaran -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id"
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Mata Pelajaran</option>
                        @forelse($mata_pelajaran as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @empty
                            <option value="">Tidak ada mata pelajaran tersedia</option>
                        @endforelse
                    </select>
                    @error('mata_pelajaran_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">No HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('no_hp')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-sm font-medium text-purple-300 mb-2">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('tu.guru.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-2 rounded-lg transition-all duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection