@extends('layouts.tu')

@section('title', 'Buat Laporan Akademik - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('tu.laporan.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Buat Laporan Akademik</h1>
            <p class="text-purple-400">Buat laporan akademik baru</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <form action="{{ route('tu.laporan.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Judul Laporan -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-purple-300 mb-2">Judul Laporan</label>
                    <input type="text" name="judul_laporan" value="{{ old('judul_laporan') }}" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('judul_laporan')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Laporan -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Jenis Laporan</label>
                    <select name="jenis_laporan" required onchange="toggleKelasField()"
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Jenis Laporan</option>
                        <option value="nilai_semester">Nilai Semester</option>
                        <option value="absensi">Absensi</option>
                        <option value="prestasi">Prestasi</option>
                        <option value="pelanggaran">Pelanggaran</option>
                        <option value="rekap_kelas">Rekap Kelas</option>
                        <option value="rekap_sekolah">Rekap Sekolah</option>
                    </select>
                    @error('jenis_laporan')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kelas -->
                <div id="kelasField">
                    <label class="block text-sm font-medium text-purple-300 mb-2">Kelas (Opsional)</label>
                    <select name="kelas_id"
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_kelas }} - {{ $item->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun Ajaran -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" required
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Tahun Ajaran</option>
                        @foreach($tahun_ajaran as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->tahun_mulai }}/{{ $item->tahun_selesai }}
                            </option>
                        @endforeach
                    </select>
                    @error('tahun_ajaran_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Semester -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Semester</label>
                    <select name="semester" required
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Semester</option>
                        <option value="ganjil">Ganjil</option>
                        <option value="genap">Genap</option>
                    </select>
                    @error('semester')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Periode Mulai -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Periode Mulai</label>
                    <input type="date" name="periode_mulai" value="{{ old('periode_mulai') }}" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('periode_mulai')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Periode Selesai -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Periode Selesai</label>
                    <input type="date" name="periode_selesai" value="{{ old('periode_selesai') }}" required
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('periode_selesai')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-purple-300 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                          class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('tu.laporan.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-2 rounded-lg transition-all duration-200">
                    Buat Laporan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleKelasField() {
    const jenisLaporan = document.querySelector('select[name="jenis_laporan"]').value;
    const kelasField = document.getElementById('kelasField');
    const kelasSelect = document.querySelector('select[name="kelas_id"]');
    
    if (jenisLaporan === 'rekap_kelas') {
        kelasField.style.display = 'block';
        kelasSelect.required = true;
        kelasField.querySelector('label').innerHTML = 'Kelas <span class="text-red-400">*</span>';
    } else if (jenisLaporan === 'rekap_sekolah') {
        kelasField.style.display = 'none';
        kelasSelect.required = false;
    } else {
        kelasField.style.display = 'block';
        kelasSelect.required = false;
        kelasField.querySelector('label').innerHTML = 'Kelas (Opsional)';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleKelasField();
});
</script>
@endpush
@endsection