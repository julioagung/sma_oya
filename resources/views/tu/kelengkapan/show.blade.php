@extends('layouts.tu')

@section('title', 'Detail Kelengkapan Berkas - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('tu.kelengkapan.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Kelengkapan Berkas</h1>
            <p class="text-purple-400">Validasi berkas siswa: {{ $siswa->name }}</p>
        </div>
    </div>

    <!-- Student Info -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <h3 class="text-lg font-bold text-white mb-4">Informasi Siswa</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-purple-300 text-sm">Nama Lengkap</p>
                <p class="text-white font-medium">{{ $siswa->name }}</p>
            </div>
            <div>
                <p class="text-purple-300 text-sm">NIS</p>
                <p class="text-white font-medium">{{ $siswa->nis }}</p>
            </div>
            <div>
                <p class="text-purple-300 text-sm">Kelas</p>
                <p class="text-white font-medium">{{ $siswa->nama_kelas }}</p>
            </div>
            <div>
                <p class="text-purple-300 text-sm">Jurusan</p>
                <p class="text-white font-medium">{{ $siswa->nama_jurusan }}</p>
            </div>
        </div>
    </div>

    <!-- Berkas Validation Form -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <form action="{{ route('tu.kelengkapan.update', $siswa->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <h3 class="text-lg font-bold text-white mb-4">Checklist Berkas</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($berkas_checklist as $key => $label)
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" name="berkas[{{ $key }}]" value="1" 
                               {{ isset($siswa->berkas_checklist) && json_decode($siswa->berkas_checklist, true)[$key] ?? false ? 'checked' : '' }}
                               class="rounded border-purple-600 text-purple-600 focus:ring-purple-500">
                        <label class="text-purple-300">{{ $label }}</label>
                    </div>
                @endforeach
            </div>

            <div class="space-y-4">
                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Status Berkas</label>
                    <select name="status_berkas" required
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="pending" {{ $siswa->status_berkas == 'pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                        <option value="verified" {{ $siswa->status_berkas == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="incomplete" {{ $siswa->status_berkas == 'incomplete' ? 'selected' : '' }}>Tidak Lengkap</option>
                    </select>
                </div>

                <!-- Catatan -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Catatan</label>
                    <textarea name="catatan_berkas" rows="3"
                              class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ $siswa->catatan_berkas }}</textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('tu.kelengkapan.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Kembali
                </a>
                <button type="submit" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-2 rounded-lg transition-all duration-200">
                    Simpan Validasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection