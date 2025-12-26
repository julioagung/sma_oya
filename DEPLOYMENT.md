# 🚀 Panduan Deployment SIAKAD SMA OYA

## ⚠️ Penting: Tentang Netlify

**Netlify hanya mendukung static sites (HTML, CSS, JS)**, sedangkan SIAKAD SMA OYA adalah aplikasi Laravel (PHP) yang membutuhkan server backend. 

**Alternatif deployment yang direkomendasikan:**

## 1. 🌐 Hosting PHP (Recommended)

### A. Shared Hosting (Mudah & Murah)
- **Hostinger** - Rp 20rb/bulan
- **Niagahoster** - Rp 15rb/bulan  
- **DomainRacer** - Rp 25rb/bulan
- **cPanel Hosting** lainnya

### B. VPS/Cloud (Lebih Fleksibel)
- **DigitalOcean** - $5/bulan
- **Vultr** - $3.50/bulan
- **AWS EC2** - Pay as use
- **Google Cloud** - Pay as use

### C. Platform as a Service
- **Heroku** - Free tier tersedia
- **Railway** - $5/bulan
- **Render** - Free tier tersedia

## 2. 📁 Persiapan File untuk Upload

### Langkah 1: Build Assets
```bash
cd siakad_sma_oya
npm run build
```

### Langkah 2: Optimize untuk Production
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Langkah 3: File yang Perlu Diupload
```
siakad_sma_oya/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/          # Document root
├── resources/
├── routes/
├── storage/         # Pastikan writable
├── vendor/          # Hasil composer install
├── .env.example
├── artisan
├── composer.json
├── composer.lock
└── package.json
```

## 3. 🔧 Konfigurasi Hosting

### A. Shared Hosting (cPanel)

1. **Upload Files**
   - Upload semua file ke `public_html/`
   - Atau buat subfolder: `public_html/siakad/`

2. **Database Setup**
   - Buat database MySQL di cPanel
   - Import file SQL atau jalankan migrations

3. **Environment Setup**
   ```bash
   # Copy .env.example ke .env
   # Edit konfigurasi database:
   DB_HOST=localhost
   DB_DATABASE=your_db_name
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   ```

4. **Permissions**
   ```bash
   chmod 755 storage/
   chmod 755 bootstrap/cache/
   ```

### B. VPS/Cloud Server

1. **Server Setup**
   ```bash
   # Install LAMP/LEMP stack
   sudo apt update
   sudo apt install apache2 mysql-server php8.2 php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip
   
   # Install Composer
   curl -sS https://getcomposer.org/installer | php
   sudo mv composer.phar /usr/local/bin/composer
   
   # Install Node.js
   curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
   sudo apt-get install -y nodejs
   ```

2. **Deploy Application**
   ```bash
   # Clone repository
   git clone https://github.com/username/siakad-sma-oya.git
   cd siakad-sma-oya
   
   # Install dependencies
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   
   # Setup environment
   cp .env.example .env
   php artisan key:generate
   
   # Database setup
   php artisan migrate
   php artisan db:seed
   
   # Set permissions
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 775 storage bootstrap/cache
   ```

3. **Apache Virtual Host**
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/siakad-sma-oya/public
       
       <Directory /var/www/siakad-sma-oya/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

## 4. 🐙 Git Repository Setup

```bash
cd siakad_sma_oya

# Initialize git (jika belum)
git init

# Add remote repository
git remote add origin https://github.com/username/siakad-sma-oya.git

# Add all files
git add .

# Commit
git commit -m "Initial commit: SIAKAD SMA OYA v1.0"

# Push to GitHub
git push -u origin main
```

## 5. 🔄 Deployment dengan Git

### Auto-deployment script
```bash
#!/bin/bash
# deploy.sh

echo "🚀 Deploying SIAKAD SMA OYA..."

# Pull latest changes
git pull origin main

# Install/update dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Clear and cache
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

echo "✅ Deployment completed!"
```

## 6. 📊 Database Migration untuk Production

### Export dari Development
```bash
# Export database
mysqldump -u root -p siakad_sma_oya > siakad_backup.sql
```

### Import ke Production
```bash
# Import ke production database
mysql -u username -p production_db < siakad_backup.sql
```

## 7. 🔒 Security Checklist

- [ ] Set `APP_DEBUG=false` di production
- [ ] Set `APP_ENV=production`
- [ ] Gunakan HTTPS
- [ ] Set proper file permissions
- [ ] Backup database secara berkala
- [ ] Update dependencies secara berkala

## 8. 📱 Alternative: Convert to Static (Advanced)

Jika tetap ingin menggunakan Netlify, Anda bisa:

1. **Convert ke Static Site Generator**
   - Export data ke JSON
   - Build dengan Next.js/Nuxt.js
   - Deploy static files ke Netlify

2. **Headless CMS Approach**
   - Laravel sebagai API backend (deploy di hosting PHP)
   - Frontend terpisah (deploy di Netlify)

## 🎯 Rekomendasi Terbaik

Untuk SIAKAD SMA OYA, saya merekomendasikan:

1. **Untuk Testing**: Heroku (free tier)
2. **Untuk Production**: VPS DigitalOcean ($5/bulan)
3. **Untuk Mudah**: Shared hosting Hostinger (Rp 20rb/bulan)

## 📞 Bantuan Deployment

Jika butuh bantuan deployment, silakan:
1. Buat issue di repository
2. Sertakan detail hosting yang digunakan
3. Sertakan error message jika ada

---

**Happy Deploying! 🚀**