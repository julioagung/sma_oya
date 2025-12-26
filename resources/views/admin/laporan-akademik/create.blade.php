@extends('layouts.admin')

@section('title', 'Buat Laporan Akademik - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.laporan-akademik.index') }}" class="text-slate-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Buat Laporan Akademik</h1>
            <p class="text-slate-400">Buat laporan semester siswa</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-slate-800/80 backdrop-blur-md rounded-xl border border-slate-700/50 shadow-xl p-6">
        <form action="{{ route('admin.laporan-akademik.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div>
                    <label for="siswa_id" class="block text-sm font-medium text-slate-300 mb-2">Siswa</label>
                    <select name="siswa_id" id="siswa_id" 
                            class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                        <option value="">Pilih Siswa</option>
                        @foreach($siswa as $item)
                            <option value="{{ $item->id }}" {{ old('siswa_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }} ({{ $item->nis }}) - {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun Ajaran -->
                <div>
                    <label for="tahun_ajaran_id" class="block text-sm font-medium text-slate-300 mb-2">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" id="tahun_ajaran_id" 
                            class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                        <option value="">Pilih Tahun Ajaran</option>
                        @foreach($tahunAjaran as $item)
                            <option value="{{ $item->id }}" {{ old('tahun_ajaran_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->tahun_ajaran }}
                            </option>
                        @endforeach
                    </select>
                    @error('tahun_ajaran_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Semester -->
                <div>
                    <label for="semester" class="block text-sm font-medium text-slate-300 mb-2">Semester</label>
                    <select name="semester" id="semester" 
                            class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                        <option value="">Pilih Semester</option>
                        <option value="ganjil" {{ old('semester') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="genap" {{ old('semester') == 'genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rata-rata Nilai -->
                <div>
                    <label for="rata_rata_nilai" class="block text-sm font-medium text-slate-300 mb-2">Rata-rata Nilai</label>
                    <input type="number" name="rata_rata_nilai" id="rata_rata_nilai" value="{{ old('rata_rata_nilai') }}" 
                           min="0" max="100" step="0.01"
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                           placeholder="0.00" required>
                    @error('rata_rata_nilai')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Hadir -->
                <div>
                    <label for="jumlah_hadir" class="block text-sm font-medium text-slate-300 mb-2">Jumlah Hadir</label>
                    <input type="number" name="jumlah_hadir" id="jumlah_hadir" value="{{ old('jumlah_hadir') }}" 
                           min="0"
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                           placeholder="0" required>
                    @error('jumlah_hadir')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Sakit -->
                <div>
                    <label for="jumlah_sakit" class="block text-sm font-medium text-slate-300 mb-2">Jumlah Sakit</label>
                    <input type="number" name="jumlah_sakit" id="jumlah_sakit" value="{{ old('jumlah_sakit') }}" 
                           min="0"
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                           placeholder="0" required>
                    @error('jumlah_sakit')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Izin -->
                <div>
                    <label for="jumlah_izin" class="block text-sm font-medium text-slate-300 mb-2">Jumlah Izin</label>
                    <input type="number" name="jumlah_izin" id="jumlah_izin" value="{{ old('jumlah_izin') }}" 
                           min="0"
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                           placeholder="0" required>
                    @error('jumlah_izin')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Alpha -->
                <div>
                    <label for="jumlah_alpha" class="block text-sm font-medium text-slate-300 mb-2">Jumlah Alpha</label>
                    <input type="number" name="jumlah_alpha" id="jumlah_alpha" value="{{ old('jumlah_alpha') }}" 
                           min="0"
                           class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                           placeholder="0" required>
                    @error('jumlah_alpha')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Naik Kelas -->
                <div>
                    <label for="status_naik_kelas" class="block text-sm font-medium text-slate-300 mb-2">Status Naik Kelas</label>
                    <select name="status_naik_kelas" id="status_naik_kelas" 
                            class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200" required>
                        <option value="">Pilih Status</option>
                        <option value="naik" {{ old('status_naik_kelas') == 'naik' ? 'selected' : '' }}>Naik Kelas</option>
                        <option value="tidak_naik" {{ old('status_naik_kelas') == 'tidak_naik' ? 'selected' : '' }}>Tidak Naik</option>
                        <option value="lulus" {{ old('status_naik_kelas') == 'lulus' ? 'selected' : '' }}>Lulus</option>
                    </select>
                    @error('status_naik_kelas')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Catatan Wali Kelas -->
            <div>
                <label for="catatan_wali_kelas" class="block text-sm font-medium text-slate-300 mb-2">Catatan Wali Kelas</label>
                <textarea name="catatan_wali_kelas" id="catatan_wali_kelas" rows="4" 
                          class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600/50 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all duration-200"
                          placeholder="Catatan dari wali kelas...">{{ old('catatan_wali_kelas') }}</textarea>
                @error('catatan_wali_kelas')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-slate-700/50">
                <a href="{{ route('admin.laporan-akademik.index') }}" 
                   class="px-6 py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-medium transition-all duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection