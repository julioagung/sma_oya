# SIAKAD SMA OYA - Sistem Informasi Akademik

![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.x-teal.svg)

Sistem Informasi Akademik (SIAKAD) untuk SMA OYA yang dibangun dengan Laravel 12 dan TailwindCSS. Sistem ini menyediakan manajemen data akademik lengkap untuk sekolah menengah atas.

## 🎯 Fitur Utama

### 👨‍💼 Admin
- Dashboard dengan statistik lengkap
- Manajemen data guru, siswa, dan staff
- Manajemen jurusan dan tahun ajaran
- Manajemen mata pelajaran dan kelas
- Manajemen jadwal pelajaran
- Manajemen pengumuman
- Laporan akademik

### 👨‍🏫 Guru
- Dashboard guru dengan statistik mengajar
- Melihat dan mengelola kelas yang diampu
- Input dan konfirmasi nilai siswa
- Melihat jadwal mengajar
- Melihat pengumuman sekolah
- Manajemen profil dan password

### 👨‍🎓 Siswa
- Dashboard siswa dengan informasi akademik
- Melihat nilai dan rapor
- Melihat jadwal pelajaran
- Melihat pengumuman sekolah
- Melihat informasi kelas
- Manajemen profil dan password

### 👩‍💼 Tata Usaha (TU)
- Dashboard TU dengan statistik administrasi
- Manajemen data guru dan siswa
- Manajemen jurusan dan kelas
- Validasi kelengkapan berkas siswa
- Penerbitan surat keterangan
- Melihat data akademik siswa
- Mencetak laporan akademik

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12.x
- **Frontend**: Blade Templates + TailwindCSS 4.x
- **Database**: MySQL 8.0+
- **Build Tool**: Vite
- **Icons**: Font Awesome
- **Authentication**: Laravel Auth dengan Multi-Role

## 📋 Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- MySQL 8.0 atau lebih tinggi
- Web Server (Apache/Nginx)

## 🚀 Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/username/siakad-sma-oya.git
cd siakad-sma-oya
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup
```bash
# Edit .env file dengan konfigurasi database Anda
# DB_DATABASE=siakad_sma_oya
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed database dengan data sample
php artisan db:seed
```

### 5. Build Assets
```bash
# Build untuk development
npm run dev

# Build untuk production
npm run build
```

### 6. Start Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 👤 Login Credentials

Setelah seeding database, Anda dapat login dengan:

- **Admin**: admin@smaoya.sch.id / password
- **Guru**: guru@smaoya.sch.id / password
- **Siswa**: siswa@smaoya.sch.id / password
- **TU**: tu@smaoya.sch.id / password

## 📊 Database Schema

Sistem ini menggunakan 15 tabel utama:
- `roles` - Role pengguna
- `users` - Data pengguna
- `jurusan` - Data jurusan
- `tahun_ajaran` - Data tahun ajaran
- `mata_pelajaran` - Data mata pelajaran
- `kelas` - Data kelas
- `guru` - Data guru
- `siswa` - Data siswa
- `jadwal_pelajaran` - Jadwal pelajaran
- `nilai` - Data nilai siswa
- `pengumuman` - Pengumuman sekolah
- `laporan_akademik` - Laporan akademik
- `surat_keterangan` - Surat keterangan
- `absensi` - Data absensi
- Dan tabel sistem lainnya

## 🎨 UI/UX Features

- **Responsive Design**: Mendukung desktop, tablet, dan mobile
- **Dark Theme**: Tema gelap dengan gradien modern
- **Smooth Animations**: Transisi dan animasi yang halus
- **Role-based Colors**: Setiap role memiliki tema warna berbeda
  - Admin: Blue/Cyan gradient
  - Guru: Emerald/Teal gradient
  - Siswa: Purple/Pink gradient
  - TU: Purple/Indigo gradient

## 🔧 Konfigurasi Production

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database production
DB_CONNECTION=mysql
DB_HOST=your_production_host
DB_DATABASE=your_production_db
DB_USERNAME=your_production_user
DB_PASSWORD=your_production_password
```

### Web Server Configuration
Pastikan document root mengarah ke folder `public/` dan konfigurasi rewrite rules untuk Laravel.

## 📝 Changelog

### Version 1.0.0
- ✅ Multi-role authentication system
- ✅ Complete CRUD operations for all modules
- ✅ Responsive dashboard for all roles
- ✅ Database migrations and seeders
- ✅ Modern UI with TailwindCSS
- ✅ All SQL GROUP BY issues resolved
- ✅ Complete testing and validation

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Developer

Developed with ❤️ for SMA OYA

## 📞 Support

Jika Anda mengalami masalah atau memiliki pertanyaan, silakan buat issue di repository ini.

---

**SIAKAD SMA OYA** - Sistem Informasi Akademik Modern untuk Pendidikan Berkualitas