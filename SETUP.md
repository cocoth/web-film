# Quick Setup Guide - Website Film

## Langkah-langkah Setup

### 1. Install Dependencies
```powershell
composer install
npm install
```

### 2. Setup Environment
```powershell
# Copy .env (jika belum ada)
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Konfigurasi Database
Edit file `.env` dan sesuaikan dengan database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_film
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Buat Database
Buat database bernama `web_film` di MySQL:
```sql
CREATE DATABASE web_film;
```

### 5. Migrate & Seed
```powershell
# Jalankan migrations
php artisan migrate

# Seed data awal (roles, genres, admin)
php artisan db:seed
```

### 6. Setup Storage
```powershell
# Buat symbolic link untuk storage
php artisan storage:link
```

### 7. Compile Assets
```powershell
# Development
npm run dev

# Atau untuk production
npm run build
```

### 8. Jalankan Server
```powershell
php artisan serve
```

Buka browser: http://localhost:8000

---

## Login Credentials

**Admin**
- Email: admin@admin.com
- Password: password

**Test User** (Buat sendiri lewat register)

---

## Struktur Database

Berikut adalah tabel-tabel yang akan dibuat:

1. **roles** - Menyimpan role (admin, user)
2. **users** - Data user dengan role_id
3. **genres** - Genre film (Action, Comedy, etc)
4. **films** - Data film (title, synopsis, thumbnail, video, dll)
5. **film_genre** - Pivot table many-to-many film & genre
6. **ratings** - Rating user untuk film
7. **comments** - Komentar user pada film

---

## Upload Limits Default

- Thumbnail: Max 2MB (JPG, PNG)
- Video: Max 500MB (MP4)

Untuk mengubah limit, edit `php.ini`:
```ini
upload_max_filesize = 1000M
post_max_size = 1000M
max_execution_time = 600
```

---

## Troubleshooting

**Error: Storage link exists**
```powershell
rm public/storage
php artisan storage:link
```

**Video tidak bisa diputar**
- Pastikan file ada di `storage/app/public/videos/`
- Pastikan storage link sudah dibuat
- Check file permissions (755 untuk folder, 644 untuk file)

**Upload error: File too large**
- Check php.ini upload limits
- Check validation di AdminFilmController.php

---

## Development Tips

### Compile TailwindCSS
Jika style tidak muncul:
```powershell
npm run dev
```

### Clear Cache
```powershell
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Reset Database
```powershell
php artisan migrate:fresh --seed
```

---

## Testing

Untuk testing aplikasi:

1. **Public Access** - Buka `/` tanpa login
2. **Register** - Buat akun user baru
3. **Login User** - Test rating & comment
4. **Login Admin** - Login sebagai admin (admin@admin.com / password)
5. **Upload Film** - Upload film di admin panel
6. **Test Film** - Coba nonton & beri rating/comment

---

Selamat menggunakan! 🎬
