# 🚀 Panduan Deploy BandungDineSpot ke Server

## 📋 Informasi Server

-   **Link Web**: https://triptix.sisteminformasikotacerdas.id/
-   **Host**: sisteminformasikotacerdas.id
-   **SSH Username**: sistem18
-   **SSH Port**: 45022
-   **Database**: sistem18_triptix

---

## 🖥️ LANGKAH 1: Di Komputer Lokal (VS Code Terminal)

### A. Build assets dulu:

```bash
cd "D:\Semester 3\Tubes PABW\bandungdinespot"
npm install
npm run build
```

### B. Push ke GitHub:

```bash
git add .
git commit -m "Ready for production deployment"
git push origin main
```

---

## 🖥️ LANGKAH 2: Di Server (PuTTY)

### A. Konek ke server via SSH:

```bash
ssh sistem18@sisteminformasikotacerdas.id -p 45022
```

Password: `1(#e~mQ3LZ[ckVNb`

### B. Masuk ke folder project:

```bash
cd ~/triptix.sisteminformasikotacerdas.id
pwd
```

Pastikan hasilnya: `/home/sistem18/triptix.sisteminformasikotacerdas.id`

### C. (OPTIONAL) Hapus semua file lama jika perlu:

```bash
find . -maxdepth 1 ! -name '.well-known' ! -name 'public_html' ! -name '.ftpquota' ! -name 'cgi-bin' ! -name '.' ! -name '..' -exec rm -rf {} +
```

### D. Clone dari GitHub:

```bash
git clone https://github.com/muhfiktra/BandungDineSpotWEB.git temp_laravel
```

### E. Pindahkan file-file:

```bash
# Pindahkan semua file dari temp ke folder saat ini
shopt -s dotglob
mv temp_laravel/* .
rm -rf temp_laravel
```

### F. Setup public_html:

```bash
# Copy semua isi public ke public_html
cp -r public/* public_html/
cp public/.htaccess public_html/

# Ganti index.php dengan versi production
cp public/index.php.production public_html/index.php

# Hapus folder public (sudah tidak perlu)
rm -rf public
```

### G. Setup bootstrap untuk production:

```bash
cp bootstrap/app.php.production bootstrap/app.php
```

### H. Setup environment:

```bash
cp .env.production .env
```

### I. Install dependencies:

```bash
composer install --optimize-autoloader --no-dev
```

### J. Generate key & migrate:

```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force  # Jika perlu data awal
```

### K. Set permissions:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### L. Buat symlink storage:

```bash
rm -rf public_html/storage
ln -s ../storage/app/public public_html/storage
```

### M. Cache untuk production:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🔄 Update Deployment (Setelah ada perubahan)

Di lokal:

```bash
npm run build
git add .
git commit -m "Update: deskripsi perubahan"
git push origin main
```

Di server:

```bash
cd ~/triptix.sisteminformasikotacerdas.id
git pull origin main

# Copy ulang public files
cp -r public/* public_html/
cp public/index.php.production public_html/index.php

# Clear & rebuild cache
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## ⚠️ Troubleshooting

### Error 500:

```bash
# Cek log error
tail -f storage/logs/laravel.log

# Fix permissions
chmod -R 775 storage bootstrap/cache
```

### Error Database:

```bash
# Test koneksi database
php artisan migrate:status
```

### Clear semua cache:

```bash
php artisan optimize:clear
```

---

## 📱 Flutter API Config

Pastikan Flutter menggunakan URL production:

```dart
static const String baseUrl = 'https://triptix.sisteminformasikotacerdas.id/api/v1';
```
