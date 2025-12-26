@extends('layouts.app')

@section('title', 'SIAKAD SMA OYA - Sistem Informasi Akademik')

@section('content')
<div class="min-h-screen">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-slate-900/90 backdrop-blur-md border-b border-cyan-800/30 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-white">
                            <span class="text-cyan-400">SIAKAD</span> SMA OYA
                        </h1>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="#home" class="text-slate-300 hover:text-cyan-400 px-3 py-2 rounded-md text-sm font-medium transition-colors">Beranda</a>
                        <a href="#about" class="text-slate-300 hover:text-cyan-400 px-3 py-2 rounded-md text-sm font-medium transition-colors">Tentang</a>
                        <a href="#features" class="text-slate-300 hover:text-cyan-400 px-3 py-2 rounded-md text-sm font-medium transition-colors">Fitur</a>
                        <a href="#contact" class="text-slate-300 hover:text-cyan-400 px-3 py-2 rounded-md text-sm font-medium transition-colors">Kontak</a>
                    </div>
                </div>
                <div class="md:hidden">
                    <button type="button" class="text-gray-400 hover:text-white focus:outline-none focus:text-white">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center">
                <div class="animate-fadeInUp">
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                        Sistem Informasi Akademik
                        <span class="block text-cyan-400">SMA OYA</span>
                    </h1>
                    <p class="text-xl text-slate-300 mb-8 max-w-3xl mx-auto">
                        Platform digital terpadu untuk mengelola seluruh aktivitas akademik sekolah dengan mudah, efisien, dan modern.
                    </p>
                </div>
                
                <!-- Login Options -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto mt-16">
                    <div class="animate-slideInLeft" style="animation-delay: 0.1s">
                        <a href="{{ route('admin.login') }}" class="group block p-6 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/30 transition-colors">
                                    <i class="fas fa-user-shield text-2xl text-white"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-white mb-2">Admin</h3>
                                <p class="text-sm text-white">Kelola seluruh sistem sekolah</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="animate-slideInLeft" style="animation-delay: 0.2s">
                        <a href="{{ route('guru.login') }}" class="group block p-6 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/30 transition-colors">
                                    <i class="fas fa-chalkboard-teacher text-2xl text-white"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-white mb-2">Guru</h3>
                                <p class="text-sm text-white">Akses data akademik siswa</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="animate-slideInLeft" style="animation-delay: 0.3s">
                        <a href="{{ route('siswa.login') }}" class="group block p-6 bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/30 transition-colors">
                                    <i class="fas fa-user-graduate text-2xl text-white"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-white mb-2">Siswa</h3>
                                <p class="text-sm text-white">Lihat nilai dan jadwal pelajaran</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="animate-slideInLeft" style="animation-delay: 0.4s">
                        <a href="{{ route('tu.login') }}" class="group block p-6 bg-gradient-to-br from-orange-600 to-orange-700 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/30 transition-colors">
                                    <i class="fas fa-users-cog text-2xl text-white"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-white mb-2">Tata Usaha</h3>
                                <p class="text-sm text-white">Kelola administrasi sekolah</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 px-4 sm:px-6 lg:px-8 bg-dark-800/50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Tentang SIAKAD SMA OYA</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Sistem informasi akademik yang dirancang khusus untuk memenuhi kebutuhan SMA OYA dalam mengelola data akademik secara digital dan terintegrasi.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 bg-dark-700/50 rounded-xl">
                    <div class="w-20 h-20 bg-primary-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-database text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-4">Data Terpusat</h3>
                    <p class="text-gray-300">Semua data akademik tersimpan dalam satu sistem yang terintegrasi dan mudah diakses.</p>
                </div>
                
                <div class="text-center p-6 bg-dark-700/50 rounded-xl">
                    <div class="w-20 h-20 bg-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-4">Keamanan Terjamin</h3>
                    <p class="text-gray-300">Sistem keamanan berlapis untuk melindungi data pribadi dan akademik siswa.</p>
                </div>
                
                <div class="text-center p-6 bg-dark-700/50 rounded-xl">
                    <div class="w-20 h-20 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-mobile-alt text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-4">Responsive Design</h3>
                    <p class="text-gray-300">Dapat diakses dari berbagai perangkat, baik desktop, tablet, maupun smartphone.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Berbagai fitur lengkap untuk mendukung aktivitas akademik sekolah
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="p-6 bg-gradient-to-br from-dark-700 to-dark-800 rounded-xl border border-primary-800/30">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Manajemen Data</h3>
                    </div>
                    <p class="text-gray-300">Kelola data siswa, guru, dan staff dengan mudah dan terorganisir.</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-dark-700 to-dark-800 rounded-xl border border-primary-800/30">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-calendar-alt text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Jadwal Pelajaran</h3>
                    </div>
                    <p class="text-gray-300">Atur dan kelola jadwal pelajaran untuk semua kelas dan mata pelajaran.</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-dark-700 to-dark-800 rounded-xl border border-primary-800/30">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Penilaian</h3>
                    </div>
                    <p class="text-gray-300">Input dan kelola nilai siswa dengan sistem penilaian yang komprehensif.</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-dark-700 to-dark-800 rounded-xl border border-primary-800/30">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-orange-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Laporan Akademik</h3>
                    </div>
                    <p class="text-gray-300">Generate laporan akademik siswa secara otomatis dan akurat.</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-dark-700 to-dark-800 rounded-xl border border-primary-800/30">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-red-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-bullhorn text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Pengumuman</h3>
                    </div>
                    <p class="text-gray-300">Sistem pengumuman terintegrasi untuk informasi sekolah.</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-dark-700 to-dark-800 rounded-xl border border-primary-800/30">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-cog text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Konfigurasi</h3>
                    </div>
                    <p class="text-gray-300">Pengaturan sistem yang fleksibel sesuai kebutuhan sekolah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8 bg-dark-800/50">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Hubungi Kami</h2>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Butuh bantuan atau informasi lebih lanjut? Jangan ragu untuk menghubungi tim support kami.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Telepon</h3>
                    <p class="text-gray-300">(021) 123-4567</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Email</h3>
                    <p class="text-gray-300">info@smaoya.sch.id</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Alamat</h3>
                    <p class="text-gray-300">Jl. Pendidikan No. 123, Jakarta</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900/90 backdrop-blur-md border-t border-cyan-800/30 shadow-lg py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-gray-400">
                &copy; {{ date('Y') }} SIAKAD SMA OYA. All rights reserved.
            </p>
        </div>
    </footer>
</div>

@push('scripts')
<script>
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add scroll effect to navigation
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('nav');
        if (window.scrollY > 100) {
            nav.classList.add('bg-dark-900');
        } else {
            nav.classList.remove('bg-dark-900');
        }
    });
</script>
@endpush
@endsection