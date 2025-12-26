@extends('layouts.admin')

@section('title', 'Edit Pengumuman - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.pengumuman.index') }}" class="text-slate-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Pengumuman</h1>
            <p class="text-slate-400">Perbarui pengumuman sekolah</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-slate-800/80 backdrop-blur-md rounded-xl border border-slate-700/50 shadow-xl p-6">
        <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Judul -->
                <div class="md:col-span-2">
                    <label for="judul" class="block text-sm font-medium text-slate-300 mb-2">Judul Pengumuman</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $pengumuman->judul) }}" 
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                           placeholder="Masukkan judul pengumuman" required>
                    @error('judul')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block text-sm font-medium text-slate-300 mb-2">Kategori</label>
                    <select name="kategori" id="kategori" 
                            class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                        <option value="">Pilih Kategori</option>
                        <option value="umum" {{ old('kategori', $pengumuman->kategori) == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="akademik" {{ old('kategori', $pengumuman->kategori) == 'akademik' ? 'selected' : '' }}>Akademik</option>
                        <option value="kegiatan" {{ old('kategori', $pengumuman->kategori) == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="ujian" {{ old('kategori', $pengumuman->kategori) == 'ujian' ? 'selected' : '' }}>Ujian</option>
                        <option value="libur" {{ old('kategori', $pengumuman->kategori) == 'libur' ? 'selected' : '' }}>Libur</option>
                    </select>
                    @error('kategori')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Target -->
                <div>
                    <label for="target" class="block text-sm font-medium text-slate-300 mb-2">Target</label>
                    <select name="target" id="target" 
                            class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                        <option value="">Pilih Target</option>
                        <option value="semua" {{ old('target', $pengumuman->target) == 'semua' ? 'selected' : '' }}>Semua</option>
                        <option value="siswa" {{ old('target', $pengumuman->target) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ old('target', $pengumuman->target) == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="tu" {{ old('target', $pengumuman->target) == 'tu' ? 'selected' : '' }}>Tata Usaha</option>
                    </select>
                    @error('target')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Mulai -->
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-slate-300 mb-2">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $pengumuman->tanggal_mulai) }}" 
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                    @error('tanggal_mulai')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label for="tanggal_selesai" class="block text-sm font-medium text-slate-300 mb-2">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $pengumuman->tanggal_selesai) }}" 
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                    @error('tanggal_selesai')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Isi Pengumuman -->
            <div>
                <label for="isi" class="block text-sm font-medium text-slate-300 mb-2">Isi Pengumuman</label>
                <textarea name="isi" id="isi" rows="6" 
                          class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                          placeholder="Tulis isi pengumuman..." required>{{ old('isi', $pengumuman->isi) }}</textarea>
                @error('isi')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Checkboxes -->
            <div class="flex space-x-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengumuman->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 text-cyan-600 bg-slate-700 border-slate-600 rounded focus:ring-cyan-500 focus:ring-2">
                    <span class="ml-2 text-sm text-slate-300">Aktifkan pengumuman</span>
                </label>
                
                <label class="flex items-center">
                    <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent', $pengumuman->is_urgent) ? 'checked' : '' }}
                           class="w-4 h-4 text-red-600 bg-slate-700 border-slate-600 rounded focus:ring-red-500 focus:ring-2">
                    <span class="ml-2 text-sm text-slate-300">Pengumuman penting</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-slate-700/50">
                <a href="{{ route('admin.pengumuman.index') }}" 
                   class="px-6 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-medium transition-all duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection