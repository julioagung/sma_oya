@extends('layouts.tu')

@section('title', 'Buat Surat Keterangan - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('tu.surat.index') }}" class="text-purple-400 hover:text-purple-300 transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Buat Surat Keterangan</h1>
            <p class="text-purple-400">Buat surat keterangan baru</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <form action="{{ route('tu.surat.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Jenis Surat -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Jenis Surat</label>
                    <select name="jenis_surat" required onchange="toggleSiswaField()"
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Jenis Surat</option>
                        <option value="keterangan_siswa">Keterangan Siswa</option>
                        <option value="keterangan_lulus">Keterangan Lulus</option>
                        <option value="keterangan_pindah">Keterangan Pindah</option>
                        <option value="keterangan_berkelakuan_baik">Keterangan Berkelakuan Baik</option>
                        <option value="surat_rekomendasi">Surat Rekomendasi</option>
                    </select>
                    @error('jenis_surat')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Siswa -->
                <div id="siswaField">
                    <label class="block text-sm font-medium text-purple-300 mb-2">Siswa (Opsional)</label>
                    <select name="siswa_id"
                            class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih Siswa</option>
                        @foreach($siswa as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->name }} - {{ $item->nis }} ({{ $item->nama_kelas }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Pemohon -->
                <div id="pemohonField">
                    <label class="block text-sm font-medium text-purple-300 mb-2">Nama Pemohon</label>
                    <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}"
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('nama_pemohon')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Berlaku -->
                <div>
                    <label class="block text-sm font-medium text-purple-300 mb-2">Tanggal Berlaku (Opsional)</label>
                    <input type="date" name="tanggal_berlaku" value="{{ old('tanggal_berlaku') }}"
                           class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('tanggal_berlaku')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Keperluan -->
            <div>
                <label class="block text-sm font-medium text-purple-300 mb-2">Keperluan</label>
                <textarea name="keperluan" rows="3" required
                          class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('keperluan') }}</textarea>
                @error('keperluan')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div>
                <label class="block text-sm font-medium text-purple-300 mb-2">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="3"
                          class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('tu.surat.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-2 rounded-lg transition-all duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleSiswaField() {
    const jenisSurat = document.querySelector('select[name="jenis_surat"]').value;
    const siswaField = document.getElementById('siswaField');
    const pemohonField = document.getElementById('pemohonField');
    
    if (jenisSurat === 'keterangan_siswa' || jenisSurat === 'keterangan_lulus' || jenisSurat === 'keterangan_pindah' || jenisSurat === 'keterangan_berkelakuan_baik') {
        siswaField.style.display = 'block';
        pemohonField.style.display = 'none';
    } else {
        siswaField.style.display = 'none';
        pemohonField.style.display = 'block';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleSiswaField();
});
</script>
@endpush
@endsection