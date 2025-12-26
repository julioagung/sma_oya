@extends('layouts.tu')

@section('title', 'Memvalidasi Kelengkapan Berkas Siswa - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Memvalidasi Kelengkapan Berkas Siswa</h1>
            <p class="text-purple-400">Validasi dan verifikasi kelengkapan berkas pendaftaran siswa</p>
        </div>
        <div class="flex space-x-3">
            <button onclick="bulkAction('verify')" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                <i class="fas fa-check mr-2"></i>Verifikasi Terpilih
            </button>
            <button onclick="bulkAction('mark_incomplete')" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                <i class="fas fa-times mr-2"></i>Tandai Tidak Lengkap
            </button>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl p-6">
        <div class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-purple-300 mb-2">Filter Status</label>
                <select id="statusFilter" class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="pending">Menunggu Validasi</option>
                    <option value="verified">Terverifikasi</option>
                    <option value="incomplete">Tidak Lengkap</option>
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-purple-300 mb-2">Cari Siswa</label>
                <input type="text" id="searchInput" placeholder="Nama atau NIS..." class="w-full bg-purple-700/50 border border-purple-600 text-white rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-purple-800/80 backdrop-blur-md rounded-xl border border-purple-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="siswaTable">
                <thead class="bg-purple-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left">
                            <input type="checkbox" id="selectAll" class="rounded border-purple-600 text-purple-600 focus:ring-purple-500">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Jurusan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Status Berkas</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Tanggal Verifikasi</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-purple-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-700/50">
                    @forelse($siswa as $item)
                        <tr class="hover:bg-purple-700/30 transition-colors siswa-row" 
                            data-status="{{ $item->status_berkas }}" 
                            data-name="{{ strtolower($item->name) }}" 
                            data-nis="{{ $item->nis }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" name="siswa_ids[]" value="{{ $item->id }}" class="rounded border-purple-600 text-purple-600 focus:ring-purple-500 siswa-checkbox">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $item->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->nis }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">{{ $item->nama_jurusan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->status_berkas === 'verified')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-500/20 text-green-400">
                                        <i class="fas fa-check-circle mr-1"></i>Terverifikasi
                                    </span>
                                @elseif($item->status_berkas === 'incomplete')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-500/20 text-red-400">
                                        <i class="fas fa-times-circle mr-1"></i>Tidak Lengkap
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-500/20 text-yellow-400">
                                        <i class="fas fa-clock mr-1"></i>Menunggu Validasi
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-300">
                                {{ $item->verified_at ? date('d/m/Y H:i', strtotime($item->verified_at)) : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('tu.kelengkapan.show', $item->id) }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1 rounded text-xs transition-all duration-200">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-purple-400">
                                <i class="fas fa-file-alt text-4xl mb-4 opacity-50"></i>
                                <p>Belum ada data siswa</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Action Form -->
    <form id="bulkActionForm" action="{{ route('tu.kelengkapan.bulk_verify') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="action" id="bulkActionType">
        <div id="selectedSiswaIds"></div>
    </form>
</div>

@push('scripts')
<script>
// Select All functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.siswa-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Filter functionality
document.getElementById('statusFilter').addEventListener('change', function() {
    filterTable();
});

document.getElementById('searchInput').addEventListener('input', function() {
    filterTable();
});

function filterTable() {
    const statusFilter = document.getElementById('statusFilter').value;
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('.siswa-row');

    rows.forEach(row => {
        const status = row.dataset.status;
        const name = row.dataset.name;
        const nis = row.dataset.nis;

        const statusMatch = !statusFilter || status === statusFilter;
        const searchMatch = !searchTerm || name.includes(searchTerm) || nis.includes(searchTerm);

        if (statusMatch && searchMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Bulk action functionality
function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.siswa-checkbox:checked');
    
    if (checkedBoxes.length === 0) {
        alert('Pilih minimal satu siswa untuk diproses');
        return;
    }

    const actionText = action === 'verify' ? 'memverifikasi' : 'menandai tidak lengkap';
    if (!confirm(`Yakin ingin ${actionText} ${checkedBoxes.length} siswa yang dipilih?`)) {
        return;
    }

    // Clear previous inputs
    document.getElementById('selectedSiswaIds').innerHTML = '';
    
    // Add selected IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'siswa_ids[]';
        input.value = checkbox.value;
        document.getElementById('selectedSiswaIds').appendChild(input);
    });

    // Set action type
    document.getElementById('bulkActionType').value = action;
    
    // Submit form
    document.getElementById('bulkActionForm').submit();
}
</script>
@endpush
@endsection