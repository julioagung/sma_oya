<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\LaporanAkademikController;
use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Siswa\SiswaDashboardController;
use App\Http\Controllers\TU\TUDashboardController;

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes - Separate login for each role
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

Route::get('/guru/login', [AuthController::class, 'showGuruLogin'])->name('guru.login');
Route::post('/guru/login', [AuthController::class, 'guruLogin'])->name('guru.login.post');

Route::get('/siswa/login', [AuthController::class, 'showSiswaLogin'])->name('siswa.login');
Route::post('/siswa/login', [AuthController::class, 'siswaLogin'])->name('siswa.login.post');

Route::get('/tu/login', [AuthController::class, 'showTULogin'])->name('tu.login');
Route::post('/tu/login', [AuthController::class, 'tuLogin'])->name('tu.login.post');

// General login (fallback)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Management
    Route::resource('admins', AdminController::class);
    
    // Guru Management
    Route::resource('guru', GuruController::class);
    
    // Siswa Management
    Route::resource('siswa', SiswaController::class);
    
    // Jurusan Management
    Route::resource('jurusan', JurusanController::class);
    
    // Tahun Ajaran Management
    Route::resource('tahun-ajaran', TahunAjaranController::class);
    
    // Mata Pelajaran Management
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    
    // Kelas Management
    Route::resource('kelas', KelasController::class);
    
    // Jadwal Pelajaran Management
    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);
    
    // Pengumuman Management
    Route::resource('pengumuman', PengumumanController::class);
    
    // Nilai Management
    Route::resource('nilai', NilaiController::class);
    
    // Laporan Akademik Management
    Route::resource('laporan-akademik', LaporanAkademikController::class);
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    
    // Nilai Management
    Route::get('/nilai', [App\Http\Controllers\Guru\NilaiController::class, 'index'])->name('nilai.index');
    Route::get('/nilai/kelola', [App\Http\Controllers\Guru\NilaiController::class, 'kelola'])->name('nilai.kelola');
    Route::post('/nilai/store', [App\Http\Controllers\Guru\NilaiController::class, 'store'])->name('nilai.store');
    Route::get('/nilai/konfirmasi', [App\Http\Controllers\Guru\NilaiController::class, 'konfirmasi'])->name('nilai.konfirmasi');
    Route::post('/nilai/konfirmasi/{id}', [App\Http\Controllers\Guru\NilaiController::class, 'konfirmasiStore'])->name('nilai.konfirmasi.store');
    
    // Kelas Management
    Route::get('/kelas', [App\Http\Controllers\Guru\KelasController::class, 'index'])->name('kelas.index');
    Route::get('/kelas/{id}', [App\Http\Controllers\Guru\KelasController::class, 'show'])->name('kelas.show');
    Route::get('/kelas/{id}/siswa', [App\Http\Controllers\Guru\KelasController::class, 'getSiswa'])->name('kelas.siswa');
    
    // Jadwal Management
    Route::get('/jadwal', [App\Http\Controllers\Guru\JadwalController::class, 'index'])->name('jadwal.index');
    
    // Pengumuman
    Route::get('/pengumuman', [App\Http\Controllers\Guru\PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/{id}', [App\Http\Controllers\Guru\PengumumanController::class, 'show'])->name('pengumuman.show');
    
    // Profil Management
    Route::get('/profil', [App\Http\Controllers\Guru\ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [App\Http\Controllers\Guru\ProfilController::class, 'update'])->name('profil.update');
    
    // Password Management
    Route::get('/password', [App\Http\Controllers\Guru\PasswordController::class, 'index'])->name('password.index');
    Route::put('/password', [App\Http\Controllers\Guru\PasswordController::class, 'update'])->name('password.update');
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    
    // Nilai Management
    Route::get('/nilai', [App\Http\Controllers\Siswa\NilaiController::class, 'index'])->name('nilai.index');
    
    // Jadwal Management
    Route::get('/jadwal', [App\Http\Controllers\Siswa\JadwalController::class, 'index'])->name('jadwal.index');
    
    // Absensi Management
    Route::get('/absensi', [App\Http\Controllers\Siswa\AbsensiController::class, 'index'])->name('absensi.index');
    
    // Pengumuman
    Route::get('/pengumuman', [App\Http\Controllers\Siswa\PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/{id}', [App\Http\Controllers\Siswa\PengumumanController::class, 'show'])->name('pengumuman.show');
    
    // Kelas Management
    Route::get('/kelas', [App\Http\Controllers\Siswa\KelasController::class, 'index'])->name('kelas.index');
    
    // Profil Management
    Route::get('/profil', [App\Http\Controllers\Siswa\ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [App\Http\Controllers\Siswa\ProfilController::class, 'update'])->name('profil.update');
    
    // Password Management
    Route::get('/password', [App\Http\Controllers\Siswa\PasswordController::class, 'index'])->name('password.index');
    Route::put('/password', [App\Http\Controllers\Siswa\PasswordController::class, 'update'])->name('password.update');
});

// TU Routes
Route::middleware(['auth', 'role:tu'])->prefix('tu')->name('tu.')->group(function () {
    Route::get('/dashboard', [TUDashboardController::class, 'index'])->name('dashboard');
    
    // Guru Management
    Route::resource('guru', App\Http\Controllers\TU\GuruController::class);
    
    // Siswa Management
    Route::resource('siswa', App\Http\Controllers\TU\SiswaController::class);
    
    // Jurusan Management
    Route::resource('jurusan', App\Http\Controllers\TU\JurusanController::class);
    
    // Kelas Management
    Route::resource('kelas', App\Http\Controllers\TU\KelasController::class);
    
    // Administrasi Management
    Route::resource('administrasi', App\Http\Controllers\TU\AdministrasiController::class);
    
    // Surat Keterangan & Dokumen
    Route::resource('surat', App\Http\Controllers\TU\SuratController::class);
    Route::get('/surat/{id}/print', [App\Http\Controllers\TU\SuratController::class, 'print'])->name('surat.print');
    
    // Kelengkapan Berkas Siswa
    Route::get('/kelengkapan', [App\Http\Controllers\TU\KelengkapanController::class, 'index'])->name('kelengkapan.index');
    Route::get('/kelengkapan/{id}', [App\Http\Controllers\TU\KelengkapanController::class, 'show'])->name('kelengkapan.show');
    Route::put('/kelengkapan/{id}', [App\Http\Controllers\TU\KelengkapanController::class, 'update'])->name('kelengkapan.update');
    Route::post('/kelengkapan/bulk-verify', [App\Http\Controllers\TU\KelengkapanController::class, 'bulk_verify'])->name('kelengkapan.bulk_verify');
    
    // Data Akademik Siswa
    Route::get('/akademik', [App\Http\Controllers\TU\AkademikController::class, 'index'])->name('akademik.index');
    Route::get('/akademik/{id}', [App\Http\Controllers\TU\AkademikController::class, 'show'])->name('akademik.show');
    Route::get('/akademik/kelas/{kelas_id}/export', [App\Http\Controllers\TU\AkademikController::class, 'export_kelas'])->name('akademik.export_kelas');
    
    // Laporan Akademik
    Route::resource('laporan', App\Http\Controllers\TU\LaporanController::class);
    Route::get('/laporan/{id}/print', [App\Http\Controllers\TU\LaporanController::class, 'print'])->name('laporan.print');
});
