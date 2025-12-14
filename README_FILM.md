# Website Film Streaming - Laravel 12

Website film streaming yang dibangun dengan Laravel 12 dan TailwindCSS. User dapat menonton film tanpa login, sedangkan fitur rating dan komentar memerlukan autentikasi. Admin dapat mengelola film dengan upload thumbnail dan video.

## Fitur Utama

### Public (Tanpa Login)
- ✅ Browse dan menonton film
- ✅ Filter berdasarkan genre
- ✅ Search film
- ✅ Sort berdasarkan: terbaru, terpopuler, rating tertinggi
- ✅ Lihat detail film, rating, dan komentar

### User (Setelah Login)
- ✅ Semua fitur public
- ✅ Memberikan rating film (1-5 bintang)
- ✅ Menulis komentar pada film
- ✅ Menghapus komentar sendiri

### Admin
- ✅ Dashboard dengan statistik
- ✅ Upload film dengan:
  - Judul
  - Thumbnail (image)
  - Video (MP4)
  - Tahun rilis
  - Genre (multiple)
  - Sinopsis
- ✅ Edit dan hapus film
- ✅ Hapus komentar user

## Role-Based Access Control (RBAC)

Sistem menggunakan RBAC dengan 2 role:
- **Admin**: Full access ke admin panel
- **User**: Dapat memberikan rating dan komentar

## Tech Stack

- **Backend**: Laravel 12
- **Frontend**: TailwindCSS (bukan Bootstrap!)
- **Database**: MySQL/PostgreSQL
- **Storage**: Local storage untuk file uploads

## Instalasi

### 1. Clone & Install Dependencies

```bash
cd d:\Me\web-film
composer install
```

### 2. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_film
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Setup Database

```bash
# Buat database 'web_film' di MySQL

# Jalankan migrations
php artisan migrate

# Jalankan seeders (roles, genres, admin user)
php artisan db:seed
```

### 4. Setup Storage Link

```bash
php artisan storage:link
```

Ini akan membuat symbolic link dari `public/storage` ke `storage/app/public` untuk akses file uploads.

### 5. Compile Assets

```bash
npm install
npm run dev
```

Untuk production:
```bash
npm run build
```

### 6. Jalankan Server

```bash
php artisan serve
```

Akses di: http://localhost:8000

## Default Credentials

### Admin
- **Email**: admin@admin.com
- **Password**: password

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── AdminFilmController.php
│   │   │   └── DashboardController.php
│   │   ├── Auth/
│   │   │   └── AuthController.php
│   │   ├── CommentController.php
│   │   ├── FilmController.php
│   │   └── RatingController.php
│   └── Middleware/
│       ├── AdminMiddleware.php
│       └── UserMiddleware.php
├── Models/
│   ├── Comment.php
│   ├── Film.php
│   ├── Genre.php
│   ├── Rating.php
│   ├── Role.php
│   └── User.php
database/
├── migrations/
│   ├── 2024_12_14_000003_create_roles_table.php
│   ├── 2024_12_14_000004_create_genres_table.php
│   ├── 2024_12_14_000005_create_films_table.php
│   ├── 2024_12_14_000006_create_film_genre_table.php
│   ├── 2024_12_14_000007_create_ratings_table.php
│   └── 2024_12_14_000008_create_comments_table.php
└── seeders/
    ├── RoleSeeder.php
    ├── GenreSeeder.php
    └── AdminSeeder.php
resources/
└── views/
    ├── admin/
    │   ├── dashboard.blade.php
    │   └── films/
    │       ├── index.blade.php
    │       ├── create.blade.php
    │       └── edit.blade.php
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── films/
    │   ├── index.blade.php
    │   └── show.blade.php
    └── layouts/
        ├── app.blade.php
        └── admin.blade.php
```

## Upload Limits

- **Thumbnail**: Max 2MB (JPG, PNG)
- **Video**: Max 500MB (MP4)

Jika perlu upload video lebih besar, edit di `php.ini`:
```ini
upload_max_filesize = 1000M
post_max_size = 1000M
max_execution_time = 600
```

Dan di [AdminFilmController.php](app/Http/Controllers/Admin/AdminFilmController.php) line 27:
```php
'video' => 'required|mimetypes:video/mp4,video/mpeg,video/quicktime|max:1000000', // 1GB
```

## Genres Default

Sistem sudah include 12 genre:
- Action
- Comedy
- Drama
- Horror
- Romance
- Sci-Fi
- Thriller
- Animation
- Documentary
- Fantasy
- Mystery
- Adventure

## Routes

### Public Routes
- `GET /` - Homepage (daftar film)
- `GET /films/{slug}` - Detail & nonton film

### Auth Routes
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `GET /register` - Halaman register
- `POST /register` - Proses register
- `POST /logout` - Logout

### User Routes (Authenticated)
- `POST /films/{film}/rate` - Beri rating
- `POST /films/{film}/comment` - Beri komentar
- `DELETE /comments/{comment}` - Hapus komentar

### Admin Routes (Admin Only)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/films` - Daftar film
- `GET /admin/films/create` - Form tambah film
- `POST /admin/films` - Simpan film baru
- `GET /admin/films/{film}/edit` - Form edit film
- `PUT /admin/films/{film}` - Update film
- `DELETE /admin/films/{film}` - Hapus film

## Features Detail

### Video Player
- HTML5 video player dengan controls
- Support MP4 format
- No download button (controlsList="nodownload")
- Responsive design

### Rating System
- 1-5 bintang
- User hanya bisa rate 1x per film (bisa update)
- Auto calculate average rating
- Display total ratings

### Comment System
- Authenticated users only
- Show user name & timestamp
- User dapat hapus komentar sendiri
- Admin dapat hapus semua komentar
- Sort by latest

### Admin Dashboard
- Total films
- Total users
- Total views
- Total comments
- Recent films (5 terbaru)
- Popular films (5 terpopuler by views)

## Troubleshooting

### Storage Link Error
```bash
rm public/storage
php artisan storage:link
```

### Video Tidak Muncul
Pastikan storage link sudah dibuat dan video ada di `storage/app/public/videos/`

### Upload Failed
Check php.ini upload limits dan folder permissions (775 untuk storage/)

## License

This project is open-source.
