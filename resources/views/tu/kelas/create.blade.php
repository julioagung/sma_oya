@extends('layouts.tu')

@section('title', 'Tambah Data Kelas - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('tu.kelas.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Data Kelas</h1>
            <p class="text-purple-400">Tambahkan kelas baru</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <form action="{{ route('tu.kelas.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Kelas -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Nama Kelas</label>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}" required
                           placeholder="Contoh: X IPA 1"
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('nama_kelas')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tingkat -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Tingkat</label>
                    <select name="tingkat" required
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Tingkat</option>
                        <option value="10" {{ old('tingkat') == '10' ? 'selected' : '' }}>Kelas 10</option>
                        <option value="11" {{ old('tingkat') == '11' ? 'selected' : '' }}>Kelas 11</option>
                        <option value="12" {{ old('tingkat') == '12' ? 'selected' : '' }}>Kelas 12</option>
                    </select>
                    @error('tingkat')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jurusan -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Jurusan</label>
                    <select name="jurusan_id" required
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Jurusan</option>
                        @foreach($jurusan as $item)
                            <option value="{{ $item->id }}" {{ old('jurusan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_jurusan }} ({{ $item->kode_jurusan }})
                            </option>
                        @endforeach
                    </select>
                    @error('jurusan_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kapasitas -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Kapasitas Siswa</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', 30) }}" min="1" max="50" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('kapasitas')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('tu.kelas.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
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