# 🚀 PANDUAN DEPLOYMENT SIAKAD SMA OYA

## ⚠️ PENTING: Tentang Netlify

**Netlify TIDAK BISA digunakan untuk aplikasi Laravel** karena:
- Netlify hanya untuk static sites (HTML, CSS, JS)
- Laravel membutuhkan PHP server dan database MySQL
- SIAKAD SMA OYA adalah aplikasi full-stack dengan backend

## 🎯 ALTERNATIF DEPLOYMENT YANG TEPAT

### 1. 🌐 HOSTING PHP (PALING MUDAH)

#### A. Shared Hosting Indonesia
- **Hostinger**: Rp 20.000/bulan - [hostinger.co.id](https://hostinger.co.id)
- **Niagahoster**: Rp 15.000/bulan - [niagahoster.co.id](https://niagahoster.co.id)
- **DomainRacer**: Rp 25.000/bulan - [domainracer.com](https://domainracer.com)

#### B. Cloud Hosting
- **Heroku**: Free tier - [heroku.com](https://heroku.com)
- **Railway**: $5/bulan - [railway.app](https://railway.app)
- **Render**: Free tier - [render.com](https://render.com)

### 2. 📋 LANGKAH DEPLOYMENT KE SHARED HOSTING

#### Step 1: Persiapan File
```bash
# 1. Build assets
npm run build

# 2. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Zip semua file kecuali:
#    - node_modules/
#    - .git/
#    - .env (buat baru di hosting)
```

#### Step 2: Upload ke Hosting
1. **Login ke cPanel hosting Anda**
2. **Buka File Manager**
3. **Upload zip file ke public_html/**
4. **Extract file**
5. **Set permissions:**
   - `storage/` → 755
   - `bootstrap/cache/` → 755

#### Step 3: Setup Database
1. **Buat database MySQL di cPanel**
2. **Catat informasi database:**
   - Database name
   - Username
   - Password
   - Host (biasanya localhost)

#### Step 4: Konfigurasi Environment
1. **Buat file `.env` di root folder**
2. **Copy dari `.env.example`**
3. **Edit konfigurasi:**
```env
APP_NAME="SIAKAD SMA OYA"
APP_ENV=production
APP_KEY=base64:JpXCp8A1k16FS1QQ1Zn6ZSLB+9kpJJSGebxwcYQqChU=
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

#### Step 5: Install Dependencies & Migrate
```bash
# Via SSH atau Terminal di cPanel
composer install --optimize-autoloader --no-dev
php artisan migrate
php artisan db:seed
```

### 3. 🔄 DEPLOYMENT KE HEROKU (FREE)

#### Step 1: Persiapan
```bash
# Install Heroku CLI
# Download dari: https://devcenter.heroku.com/articles/heroku-cli

# Login Heroku
heroku login
```

#### Step 2: Setup Heroku App
```bash
# Buat app baru
heroku create siakad-sma-oya

# Add buildpack PHP
heroku buildpacks:set heroku/php

# Add MySQL addon
heroku addons:create cleardb:ignite
```

#### Step 3: Konfigurasi Environment
```bash
# Set environment variables
heroku config:set APP_NAME="SIAKAD SMA OYA"
heroku config:set APP_ENV=production
heroku config:set APP_DEBUG=false
heroku config:set APP_KEY=base64:JpXCp8A1k16FS1QQ1Zn6ZSLB+9kpJJSGebxwcYQqChU=

# Database akan otomatis dari ClearDB addon
```

#### Step 4: Deploy
```bash
# Push ke Heroku
git push heroku main

# Run migrations
heroku run php artisan migrate
heroku run php artisan db:seed
```

### 4. 🐙 PUSH KE GITHUB

```bash
# Buat repository di GitHub
# Kemudian:

git remote add origin https://github.com/username/siakad-sma-oya.git
git branch -M main
git push -u origin main
```

### 5. 📱 ALTERNATIF: CONVERT KE STATIC (ADVANCED)

Jika tetap ingin menggunakan Netlify, bisa convert ke:

#### A. Frontend-Only dengan API
1. **Laravel sebagai API** (deploy di hosting PHP)
2. **Frontend terpisah** dengan React/Vue (deploy di Netlify)
3. **Komunikasi via REST API**

#### B. Static Site Generator
1. **Export data ke JSON**
2. **Build dengan Next.js/Nuxt.js**
3. **Deploy static files ke Netlify**

## 🎯 REKOMENDASI BERDASARKAN KEBUTUHAN

### Untuk Sekolah (Production):
- **Shared Hosting Hostinger** (Rp 20rb/bulan)
- Domain .sch.id gratis untuk sekolah
- Support 24/7 dalam bahasa Indonesia

### Untuk Testing/Demo:
- **Heroku Free Tier**
- **Railway Free Tier**
- **Render Free Tier**

### Untuk Development:
- **Local XAMPP/WAMP**
- **Laravel Valet**
- **Docker**

## 📞 BANTUAN DEPLOYMENT

Jika butuh bantuan:

1. **Untuk Shared Hosting**: Hubungi support hosting
2. **Untuk Heroku**: Ikuti dokumentasi resmi
3. **Untuk masalah teknis**: Buat issue di GitHub repository

## 🔗 LINK PENTING

- **Repository**: https://github.com/username/siakad-sma-oya
- **Demo**: (akan tersedia setelah deployment)
- **Dokumentasi**: Lihat README.md

---

**Kesimpulan**: Netlify tidak cocok untuk Laravel. Gunakan hosting PHP atau platform cloud yang mendukung PHP + MySQL.

**Rekomendasi terbaik**: Hostinger shared hosting (Rp 20rb/bulan) untuk kemudahan dan support lokal.