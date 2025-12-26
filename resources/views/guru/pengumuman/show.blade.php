@extends('layouts.guru')

@section('title', 'Detail Pengumuman - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Pengumuman</h1>
            <p class="text-emerald-400">{{ $pengumuman->judul }}</p>
        </div>
        <a href="{{ route('guru.pengumuman.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Pengumuman Detail -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl {{ $pengumuman->is_urgent ? 'ring-2 ring-red-500/50' : '' }}">
        <div class="p-8">
            <!-- Header -->
            <div class="flex items-start space-x-4 mb-6">
                <div class="w-16 h-16 bg-gradient-to-r {{ $pengumuman->is_urgent ? 'from-red-500 to-red-600' : 'from-emerald-500 to-emerald-600' }} rounded-full flex items-center justify-center flex-shrink-0 shadow-lg">
                    @if($pengumuman->is_urgent)
                        <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                    @else
                        <i class="fas fa-bullhorn text-white text-2xl"></i>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-3">
                        <h1 class="text-2xl font-bold text-white">{{ $pengumuman->judul }}</h1>
                        @if($pengumuman->is_urgent)
                            <span class="px-3 py-1 text-sm font-medium rounded-full bg-red-500/20 text-red-400 border border-red-500/30">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Penting
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-6 text-sm text-emerald-400">
                        <span><i class="fas fa-tag mr-2"></i>{{ ucfirst($pengumuman->kategori) }}</span>
                        <span><i class="fas fa-calendar mr-2"></i>{{ date('d M Y', strtotime($pengumuman->created_at)) }}</span>
                        <span><i class="fas fa-clock mr-2"></i>{{ date('H:i', strtotime($pengumuman->created_at)) }}</span>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="bg-emerald-700/30 rounded-lg p-6 mb-6">
                <div class="prose prose-invert max-w-none">
                    <div class="text-white leading-relaxed whitespace-pre-line">{{ $pengumuman->isi }}</div>
                </div>
            </div>

            <!-- Meta Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-emerald-700/50">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Informasi Pengumuman</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Kategori:</span>
                            <span class="text-white font-medium">{{ ucfirst($pengumuman->kategori) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Target:</span>
                            <span class="text-white font-medium">{{ ucfirst($pengumuman->target) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Status:</span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $pengumuman->is_active ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                {{ $pengumuman->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Prioritas:</span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $pengumuman->is_urgent ? 'bg-red-500/20 text-red-400' : 'bg-blue-500/20 text-blue-400' }}">
                                {{ $pengumuman->is_urgent ? 'Penting' : 'Normal' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Periode Berlaku</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Mulai:</span>
                            <span class="text-white font-medium">{{ date('d M Y', strtotime($pengumuman->tanggal_mulai)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Selesai:</span>
                            <span class="text-white font-medium">{{ date('d M Y', strtotime($pengumuman->tanggal_selesai)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Dibuat:</span>
                            <span class="text-white font-medium">{{ date('d M Y H:i', strtotime($pengumuman->created_at)) }}</span>
                        </div>
                        @if($pengumuman->updated_at != $pengumuman->created_at)
                        <div class="flex justify-between">
                            <span class="text-emerald-400">Diperbarui:</span>
                            <span class="text-white font-medium">{{ date('d M Y H:i', strtotime($pengumuman->updated_at)) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Actions -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Aksi Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('guru.pengumuman.index') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                <i class="fas fa-list text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Semua Pengumuman</span>
                    <span class="text-blue-400 text-xs">Lihat pengumuman lainnya</span>
                </div>
            </a>
            <a href="{{ route('guru.dashboard') }}" class="flex items-center p-4 bg-emerald-600/20 border border-emerald-500/30 rounded-lg hover:bg-emerald-600/30 hover:border-emerald-400/50 transition-all duration-200 group">
                <i class="fas fa-tachometer-alt text-emerald-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Dashboard</span>
                    <span class="text-emerald-400 text-xs">Kembali ke dashboard</span>
                </div>
            </a>
            <button onclick="window.print()" class="flex items-center p-4 bg-purple-600/20 border border-purple-500/30 rounded-lg hover:bg-purple-600/30 hover:border-purple-400/50 transition-all duration-200 group">
                <i class="fas fa-print text-purple-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Cetak</span>
                    <span class="text-purple-400 text-xs">Cetak pengumuman</span>
                </div>
            </button>
        </div>
    </div>
</div>

@push('styles')
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>
@endpush
@endsection