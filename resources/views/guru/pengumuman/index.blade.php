@extends('layouts.guru')

@section('title', 'Melihat Pengumuman - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Melihat Pengumuman</h1>
            <p class="text-emerald-400">Pengumuman terbaru untuk guru</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Pengumuman</p>
                    <p class="text-3xl font-bold">{{ count($pengumuman) }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-bullhorn text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Pengumuman Penting</p>
                    <p class="text-3xl font-bold">{{ collect($pengumuman)->where('is_urgent', true)->count() }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Pengumuman Umum</p>
                    <p class="text-3xl font-bold">{{ collect($pengumuman)->where('is_urgent', false)->count() }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-info-circle text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengumuman List -->
    <div class="space-y-4">
        @forelse($pengumuman as $item)
            <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl hover:shadow-2xl transition-all duration-200 {{ $item->is_urgent ? 'ring-2 ring-red-500/50' : '' }}">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4 flex-1">
                            <div class="w-12 h-12 bg-gradient-to-r {{ $item->is_urgent ? 'from-red-500 to-red-600' : 'from-emerald-500 to-emerald-600' }} rounded-full flex items-center justify-center flex-shrink-0 shadow-lg">
                                @if($item->is_urgent)
                                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                                @else
                                    <i class="fas fa-bullhorn text-white text-xl"></i>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <h3 class="text-xl font-semibold text-white">{{ $item->judul }}</h3>
                                    @if($item->is_urgent)
                                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-500/20 text-red-400 border border-red-500/30">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Penting
                                        </span>
                                    @endif
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                        {{ ucfirst($item->kategori) }}
                                    </span>
                                </div>
                                <p class="text-emerald-300 text-sm mb-3 leading-relaxed">
                                    {{ strlen($item->isi) > 200 ? substr($item->isi, 0, 200) . '...' : $item->isi }}
                                </p>
                                <div class="flex items-center space-x-6 text-xs text-emerald-400">
                                    <span><i class="fas fa-calendar mr-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}</span>
                                    <span><i class="fas fa-clock mr-1"></i>{{ date('H:i', strtotime($item->created_at)) }}</span>
                                    <span><i class="fas fa-eye mr-1"></i>Berlaku sampai {{ date('d M Y', strtotime($item->tanggal_selesai)) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col space-y-2 ml-4">
                            <a href="{{ route('guru.pengumuman.show', $item->id) }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-4 py-2 rounded-lg text-xs font-medium transition-all duration-200 text-center">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-12 text-center">
                <i class="fas fa-bullhorn text-6xl text-emerald-400 mb-4 opacity-50"></i>
                <h3 class="text-xl font-semibold text-white mb-2">Tidak Ada Pengumuman</h3>
                <p class="text-emerald-400">Belum ada pengumuman yang tersedia saat ini</p>
            </div>
        @endforelse
    </div>

    <!-- Info Card -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Informasi Pengumuman</h3>
                <ul class="text-emerald-300 text-sm space-y-1">
                    <li>• Pengumuman dengan tanda merah adalah pengumuman penting yang harus diperhatikan</li>
                    <li>• Klik "Detail" untuk membaca pengumuman secara lengkap</li>
                    <li>• Pengumuman ditampilkan berdasarkan tanggal terbaru</li>
                    <li>• Pastikan Anda selalu mengecek pengumuman secara berkala</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection