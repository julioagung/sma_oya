@extends('layouts.tu')

@section('title', 'Mencetak Laporan Akademik - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mencetak Laporan Akademik</h1>
            <p class="text-purple-400">Buat dan cetak laporan akademik sekolah</p>
        </div>
        <a href="{{ route('tu.laporan.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>Buat Laporan
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <div class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-purple-300 mb-2">Filter Jenis Laporan</label>
                <select id="jenisFilter" class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">Semua Jenis</option>
                    <option value="nilai_semester">Nilai Semester</option>
                    <option value="absensi">Absensi</option>
                    <option value="prestasi">Prestasi</option>
                    <option value="pelanggaran">Pelanggaran</option>
                    <option value="rekap_kelas">Rekap Kelas</option>
                    <option value="rekap_sekolah">Rekap Sekolah</option>
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-purple-300 mb-2">Filter Status</label>
                <select id="statusFilter" class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="draft">Draft</option>
                    <option value="final">Final</option>
                    <option value="published">Published</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-purple-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Judul Laporan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Dibuat</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-700/50">
                    @forelse($laporan as $index => $item)
                        <tr class="hover:bg-purple-700/30 transition-colors laporan-row" 
                            data-jenis="{{ $item->jenis_laporan }}" 
                            data-status="{{ $item->status }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-white">
                                {{ strlen($item->judul_laporan) > 40 ? substr($item->judul_laporan, 0, 40) . '...' : $item->judul_laporan }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ ucwords(str_replace('_', ' ', $item->jenis_laporan)) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ $item->nama_kelas ?? 'Semua Kelas' }}
                                @if($item->nama_jurusan)
                                    <br><small class="text-purple-400">{{ $item->nama_jurusan }}</small>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ date('d/m/Y', strtotime($item->periode_mulai)) }} - 
                                {{ date('d/m/Y', strtotime($item->periode_selesai)) }}
                                <br><small class="text-purple-400">{{ ucfirst($item->semester) }}</small>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->status === 'published')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-500/20 text-green-400">
                                        Published
                                    </span>
                                @elseif($item->status === 'final')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-500/20 text-blue-400">
                                        Final
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-500/20 text-yellow-400">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ date('d/m/Y', strtotime($item->created_at)) }}
                                <br><small class="text-purple-400">{{ $item->created_by_name }}</small>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('tu.laporan.show', $item->id) }}" class="text-blue-400 hover:text-blue-300 transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('tu.laporan.edit', $item->id) }}" class="text-yellow-400 hover:text-yellow-300 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($item->status === 'final' || $item->status === 'published')
                                <a href="{{ route('tu.laporan.print', $item->id) }}" class="text-green-400 hover:text-green-300 transition-colors" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                @endif
                                <form action="{{ route('tu.laporan.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-purple-400">
                                <i class="fas fa-print text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada laporan akademik</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Filter functionality
document.getElementById('jenisFilter').addEventListener('change', function() {
    filterTable();
});

document.getElementById('statusFilter').addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const jenisFilter = document.getElementById('jenisFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.laporan-row');

    rows.forEach(row => {
        const jenis = row.dataset.jenis;
        const status = row.dataset.status;

        const jenisMatch = !jenisFilter || jenis === jenisFilter;
        const statusMatch = !statusFilter || status === statusFilter;

        if (jenisMatch && statusMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endpush
@endsection