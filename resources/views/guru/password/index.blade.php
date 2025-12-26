@extends('layouts.guru')

@section('title', 'Mengubah Password - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">Mengubah Password</h1>
            <p class="text-emerald-400">Kelola keamanan akun Anda</p>
        </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Password Form -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl">
        <div class="p-6 border-b border-emerald-700/50">
            <h2 class="text-xl font-semibold text-white">Ubah Password</h2>
        </div>
        <div class="p-6">
            <form action="{{ route('guru.password.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Password Saat Ini -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Password Saat Ini</label>
                    <div class="relative">
                        <input type="password" name="current_password" id="current_password" class="w-full px-4 py-3 bg-emerald-700/50 border border-emerald-600 rounded-lg text-white placeholder-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent pr-12" placeholder="Masukkan password saat ini" required>
                        <button type="button" onclick="togglePassword('current_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas fa-eye text-emerald-400 hover:text-emerald-300 transition-colors" id="current_password_icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Password Baru -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" class="w-full px-4 py-3 bg-emerald-700/50 border border-emerald-600 rounded-lg text-white placeholder-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent pr-12" placeholder="Masukkan password baru" required>
                        <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas fa-eye text-emerald-400 hover:text-emerald-300 transition-colors" id="password_icon"></i>
                        </button>
                    </div>
                    <p class="text-emerald-400 text-xs mt-1">Password minimal 8 karakter</p>
                </div>

                <!-- Konfirmasi Password Baru -->
                <div>
                    <label class="block text-sm font-medium text-emerald-300 mb-2">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 bg-emerald-700/50 border border-emerald-600 rounded-lg text-white placeholder-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent pr-12" placeholder="Konfirmasi password baru" required>
                        <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas fa-eye text-emerald-400 hover:text-emerald-300 transition-colors" id="password_confirmation_icon"></i>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="document.querySelector('form').reset()" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-undo mr-2"></i>Reset
                    </button>
                    <button type="submit" class="bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-save mr-2"></i>Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Security Tips -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Tips Keamanan Password</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold text-white mb-3">Password yang Kuat</h3>
                <ul class="text-emerald-300 text-sm space-y-2">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-2"></i>
                        Minimal 8 karakter
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-2"></i>
                        Kombinasi huruf besar dan kecil
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-2"></i>
                        Mengandung angka
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-2"></i>
                        Mengandung karakter khusus (!@#$%^&*)
                    </li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-3">Yang Harus Dihindari</h3>
                <ul class="text-emerald-300 text-sm space-y-2">
                    <li class="flex items-center">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        Menggunakan informasi pribadi
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        Password yang mudah ditebak
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        Menggunakan password yang sama
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        Membagikan password kepada orang lain
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('guru.profil.index') }}" class="flex items-center p-4 bg-blue-600/20 border border-blue-500/30 rounded-lg hover:bg-blue-600/30 hover:border-blue-400/50 transition-all duration-200 group">
                <i class="fas fa-user text-blue-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Edit Profil</span>
                    <span class="text-blue-400 text-xs">Ubah informasi profil</span>
                </div>
            </a>
            <a href="{{ route('guru.dashboard') }}" class="flex items-center p-4 bg-emerald-600/20 border border-emerald-500/30 rounded-lg hover:bg-emerald-600/30 hover:border-emerald-400/50 transition-all duration-200 group">
                <i class="fas fa-tachometer-alt text-emerald-400 mr-3 group-hover:scale-110 transition-transform"></i>
                <div>
                    <span class="text-white text-sm font-medium block">Dashboard</span>
                    <span class="text-emerald-400 text-xs">Kembali ke dashboard</span>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="w-full flex items-center p-4 bg-red-600/20 border border-red-500/30 rounded-lg hover:bg-red-600/30 hover:border-red-400/50 transition-all duration-200 group">
                    <i class="fas fa-sign-out-alt text-red-400 mr-3 group-hover:scale-110 transition-transform"></i>
                    <div class="text-left">
                        <span class="text-white text-sm font-medium block">Logout</span>
                        <span class="text-red-400 text-xs">Keluar dari sistem</span>
                    </div>
                </button>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-emerald-800/80 backdrop-blur-md rounded-xl border border-emerald-700/50 shadow-xl p-6">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-shield-alt text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-2">Keamanan Akun</h3>
                <ul class="text-emerald-300 text-sm space-y-1">
                    <li>• Ubah password secara berkala untuk menjaga keamanan akun</li>
                    <li>• Jangan gunakan password yang sama dengan akun lain</li>
                    <li>• Logout dari sistem setelah selesai menggunakan</li>
                    <li>• Laporkan jika ada aktivitas mencurigakan pada akun Anda</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strength = calculatePasswordStrength(password);
    // You can add visual feedback here
});

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    return strength;
}
</script>
@endpush
@endsection