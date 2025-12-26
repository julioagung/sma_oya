<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard TU - SIAKAD SMA OYA')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gradient-to-br from-purple-900 via-indigo-900 to-blue-900">
    <div class="min-h-screen bg-gradient-to-br from-purple-900 via-indigo-900 to-blue-900">
        <!-- Sidebar -->
        <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-purple-800 to-purple-900 border-r border-purple-700 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <div class="flex items-center justify-center h-16 border-b border-purple-700/50">
                <h1 class="text-xl font-bold text-white">
                    <span class="text-purple-400">SIAKAD</span> TU
                </h1>
            </div>
            
            <nav class="mt-8">
                <div class="px-4 space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('tu.dashboard') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.dashboard') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                    
                    <!-- Data Management -->
                    <div class="pt-4">
                        <h3 class="px-4 text-xs font-semibold text-purple-400 uppercase tracking-wider">Data Management</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('tu.guru.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.guru.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-chalkboard-teacher mr-3"></i>
                                Mengelola Data Guru
                            </a>
                            <a href="{{ route('tu.siswa.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.siswa.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-user-graduate mr-3"></i>
                                Mengelola Data Siswa
                            </a>
                            <a href="{{ route('tu.jurusan.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.jurusan.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-graduation-cap mr-3"></i>
                                Mengelola Data Jurusan
                            </a>
                            <a href="{{ route('tu.kelas.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.kelas.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-door-open mr-3"></i>
                                Mengelola Data Kelas
                            </a>
                            <a href="{{ route('tu.administrasi.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.administrasi.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-user-shield mr-3"></i>
                                Mengelola Data Administrasi
                            </a>
                        </div>
                    </div>
                    
                    <!-- Document Management -->
                    <div class="pt-4">
                        <h3 class="px-4 text-xs font-semibold text-purple-400 uppercase tracking-wider">Dokumen & Surat</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('tu.surat.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.surat.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-file-alt mr-3"></i>
                                Mengelola Surat Keterangan & Dokumen
                            </a>
                        </div>
                    </div>
                    
                    <!-- Academic Data -->
                    <div class="pt-4">
                        <h3 class="px-4 text-xs font-semibold text-purple-400 uppercase tracking-wider">Data Akademik</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('tu.kelengkapan.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.kelengkapan.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-check-circle mr-3"></i>
                                Memvalidasi Kelengkapan Berkas Siswa
                            </a>
                            <a href="{{ route('tu.akademik.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.akademik.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-chart-line mr-3"></i>
                                Melihat Data Akademik Siswa
                            </a>
                            <a href="{{ route('tu.laporan.index') }}" class="flex items-center px-4 py-3 text-purple-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-200 {{ request()->routeIs('tu.laporan.*') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg' : '' }}">
                                <i class="fas fa-print mr-3"></i>
                                Mencetak Laporan Akademik
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="lg:pl-64">
            <!-- Top Navigation -->
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-purple-700/50 bg-gradient-to-r from-purple-800 to-purple-900 backdrop-blur-md px-4 shadow-lg sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-purple-400 lg:hidden" onclick="toggleSidebar()">
                    <span class="sr-only">Open sidebar</span>
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-purple-600"></div>
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-purple-300">
                                Selamat datang, {{ auth()->user()->name }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="ml-auto flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Notifications -->
                        <button type="button" class="-m-2.5 p-2.5 text-purple-400 hover:text-purple-300 transition-colors">
                            <span class="sr-only">View notifications</span>
                            <i class="fas fa-bell text-xl"></i>
                        </button>

                        <!-- Profile dropdown -->
                        <div class="relative">
                            <button type="button" class="flex items-center gap-x-2 text-sm font-semibold leading-6 text-white" onclick="toggleProfileMenu()">
                                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center shadow-lg">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <span class="hidden lg:flex lg:items-center">
                                    <span class="ml-2 text-sm font-medium text-purple-300">{{ auth()->user()->name }}</span>
                                    <i class="fas fa-chevron-down ml-2 text-xs text-purple-400"></i>
                                </span>
                            </button>
                            
                            <div id="profile-menu" class="hidden absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-md bg-purple-800 py-2 shadow-xl ring-1 ring-purple-700 border border-purple-600">
                                <a href="#" class="block px-3 py-1 text-sm leading-6 text-purple-300 hover:bg-purple-700 transition-colors">Profile</a>
                                <a href="#" class="block px-3 py-1 text-sm leading-6 text-purple-300 hover:bg-purple-700 transition-colors">Settings</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-3 py-1 text-sm leading-6 text-purple-300 hover:bg-purple-700 transition-colors">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="py-8">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Sidebar overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden hidden" onclick="toggleSidebar()"></div>

    @stack('scripts')
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function toggleProfileMenu() {
            const menu = document.getElementById('profile-menu');
            menu.classList.toggle('hidden');
        }

        // Close profile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('profile-menu');
            const button = event.target.closest('[onclick="toggleProfileMenu()"]');
            
            if (!button && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>