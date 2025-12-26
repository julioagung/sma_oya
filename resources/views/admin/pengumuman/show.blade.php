@extends('layouts.admin')

@section('title', 'Detail Pengumuman - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.pengumuman.index') }}" class="text-slate-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Detail Pengumuman</h1>
            <p class="text-slate-400">Informasi lengkap pengumuman</p>
        </div>
    </div>

    <!-- Content -->
    <div class="bg-slate-800/80 backdrop-blur-md rounded-xl border border-slate-700/50 shadow-xl p-6">
        <div class="space-y-6">
            <!-- Header Info -->
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h2 class="text-xl font-bold text-white">{{ $pengumuman->judul }}</h2>
                        @if($pengumuman->is_urgent)
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-500/20 text-red-400">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Penting
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-4 text-sm text-slate-400">
                        <span><i class="fas fa-user mr-1"></i>{{ $pengumuman->created_by_name ?? 'System' }}</span>
                        <span><i class="fas fa-calendar mr-1"></i>{{ date('d/m/Y H:i', strtotime($pengumuman->created_at)) }}</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.pengumuman.edit', $pengumuman->id) }}" 
                       class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-medium transition-all duration-200">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('admin.pengumuman.destroy', $pengumuman->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all duration-200">
                            <i class="fas fa-trash mr-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-700/30 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-slate-300 mb-2">Kategori</h3>
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-purple-500/20 text-purple-400">
                        {{ ucfirst($pengumuman->kategori) }}
                    </span>
                </div>
                
                <div class="bg-slate-700/30 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-slate-300 mb-2">Target</h3>
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-500/20 text-blue-400">
                        {{ ucfirst($pengumuman->target) }}
                    </span>
                </div>
                
                <div class="bg-slate-700/30 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-slate-300 mb-2">Status</h3>
                    <span class="px-3 py-1 text-sm font-medium rounded-full {{ $pengumuman->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                        {{ $pengumuman->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            </div>

            <!-- Period -->
            <div class="bg-slate-700/30 rounded-lg p-4">
                <h3 class="text-sm font-medium text-slate-300 mb-2">Periode Pengumuman</h3>
                <div class="flex items-center space-x-4 text-white">
                    <div>
                        <span class="text-slate-400">Mulai:</span>
                        <span class="font-medium">{{ date('d/m/Y', strtotime($pengumuman->tanggal_mulai)) }}</span>
                    </div>
                    <i class="fas fa-arrow-right text-slate-400"></i>
                    <div>
                        <span class="text-slate-400">Selesai:</span>
                        <span class="font-medium">{{ date('d/m/Y', strtotime($pengumuman->tanggal_selesai)) }}</span>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="bg-slate-700/30 rounded-lg p-6">
                <h3 class="text-lg font-medium text-white mb-4">Isi Pengumuman</h3>
                <div class="prose prose-invert max-w-none">
                    <p class="text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $pengumuman->isi }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection