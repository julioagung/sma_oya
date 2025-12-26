@extends('layouts.guru')

@section('title', 'Mengelola Data Nilai - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mengelola Data Nilai</h1>
            <p class="text-emerald-400">Input dan kelola nilai siswa</p>
        </div>
        <a href="{{ route('guru.nilai.index') }}" class="bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Form Input Nilai -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <h2 class="text-xl font-bold text-white mb-6">Input Nilai Siswa</h2>
        
        <form action="{{ route('guru.nilai.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kelas & Mata Pelajaran -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Kelas & Mata Pelajaran</label>
                    <select name="kelas_mapel" id="kelasMapel" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                        <option value="">Pilih Kelas & Mata Pelajaran</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}_{{ $item->mapel_id }}">{{ $item->nama_kelas }} - {{ $item->nama_mapel }}</option>
                        @endforeach
                    </select>
                    @error('kelas_mapel')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Siswa -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Siswa</label>
                    <select name="siswa_id" id="siswaSelect" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                        <option value="">Pilih Siswa</option>
                    </select>
                    @error('siswa_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Nilai -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Jenis Nilai</label>
                    <select name="jenis_nilai" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                        <option value="">Pilih Jenis Nilai</option>
                        <option value="tugas">Tugas</option>
                        <option value="quiz">Quiz</option>
                        <option value="uts">UTS</option>
                        <option value="uas">UAS</option>
                        <option value="praktik">Praktik</option>
                    </select>
                    @error('jenis_nilai')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nilai -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Nilai (0-100)</label>
                    <input type="number" name="nilai" min="0" max="100" step="0.1" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    @error('nilai')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bobot -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Bobot (%)</label>
                    <input type="number" name="bobot" min="0" max="100" step="0.1" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    @error('bobot')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Nilai -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Tanggal Nilai</label>
                    <input type="date" name="tanggal_nilai" value="{{ date('Y-m-d') }}" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    @error('tanggal_nilai')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Semester -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Semester</label>
                    <select name="semester" required class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                        <option value="ganjil">Ganjil</option>
                        <option value="genap">Genap</option>
                    </select>
                    @error('semester')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="3" class="w-full bg-emerald-700/50 border border-emerald-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Catatan tambahan..."></textarea>
                    @error('keterangan')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('kelasMapel').addEventListener('change', function() {
    const kelasMapel = this.value;
    const siswaSelect = document.getElementById('siswaSelect');
    
    // Clear siswa options
    siswaSelect.innerHTML = '<option value="">Pilih Siswa</option>';
    
    if (kelasMapel) {
        const [kelasId, mapelId] = kelasMapel.split('_');
        
        // Fetch siswa for selected kelas
        fetch(`/guru/kelas/${kelasId}/siswa`)
            .then(response => response.json())
            .then(data => {
                data.forEach(siswa => {
                    const option = document.createElement('option');
                    option.value = siswa.id;
                    option.textContent = `${siswa.nis} - ${siswa.name}`;
                    siswaSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching siswa:', error);
            });
    }
});
</script>
@endpush
@endsection