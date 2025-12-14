# Troubleshooting Guide - Website Film

## Common Issues & Solutions

---

## 1. Storage Link Issues

### Problem: Images/Videos tidak muncul
**Symptoms**: 
- Thumbnail tidak tampil
- Video tidak bisa diputar
- URL mengarah ke `/storage/...` tapi 404

**Solution**:
```powershell
# Hapus link lama jika ada
Remove-Item public/storage -Force

# Buat link baru
php artisan storage:link
```

**Verify**:
- Check `public/storage` exists and is a link
- Check files exist in `storage/app/public/thumbnails/` dan `/videos/`

---

## 2. Upload File Gagal

### Problem: File terlalu besar
**Error**: `The file exceeds your upload_max_filesize`

**Solution**:
Edit `php.ini`:
```ini
upload_max_filesize = 1000M
post_max_size = 1000M
max_execution_time = 600
max_input_time = 600
memory_limit = 512M
```

Restart web server setelah edit.

### Problem: Video format tidak didukung
**Error**: `The video must be a file of type: video/mp4`

**Solution**:
- Pastikan video format MP4
- Convert dengan FFmpeg jika perlu:
```bash
ffmpeg -i input.avi -c:v libx264 -c:a aac output.mp4
```

---

## 3. Database Issues

### Problem: Migration error
**Error**: `SQLSTATE[42S01]: Base table or view already exists`

**Solution**:
```powershell
# Reset database
php artisan migrate:fresh --seed
```

**Warning**: Ini akan menghapus semua data!

### Problem: Connection refused
**Error**: `SQLSTATE[HY000] [2002] Connection refused`

**Solution**:
1. Check MySQL running: `mysql --version`
2. Check credentials di `.env`
3. Check database exists:
```sql
CREATE DATABASE web_film;
```

---

## 4. Authentication Issues

### Problem: Tidak bisa login
**Symptoms**: Redirect ke login terus

**Solution**:
```powershell
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan session:clear

# Check session driver di .env
SESSION_DRIVER=file
```

### Problem: Admin tidak bisa akses admin panel
**Error**: 403 Unauthorized

**Solution**:
Check role_id di database:
```sql
SELECT id, name, email, role_id FROM users WHERE email = 'admin@admin.com';
```

Role ID harus 1 (admin). Fix:
```sql
UPDATE users SET role_id = 1 WHERE email = 'admin@admin.com';
```

---

## 5. Tailwind CSS Issues

### Problem: Style tidak muncul
**Symptoms**: Website tampil tanpa styling

**Solution**:
```powershell
# Install dependencies
npm install

# Build assets
npm run build

# Atau untuk development
npm run dev
```

### Problem: Hot reload tidak jalan
**Solution**:
```powershell
# Kill proses npm
Stop-Process -Name node

# Run lagi
npm run dev
```

---

## 6. Permission Issues

### Problem: Storage write error
**Error**: `Unable to write file to disk`

**Solution (Windows)**:
```powershell
# Set full permissions untuk storage
icacls storage /grant Everyone:F /t
icacls bootstrap/cache /grant Everyone:F /t
```

**Solution (Linux/Mac)**:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

## 7. Rating & Comment Issues

### Problem: Rating tidak tersimpan
**Check**:
1. User sudah login?
2. Check network tab di browser untuk error
3. Check Laravel logs: `storage/logs/laravel.log`

**Solution**:
```sql
-- Check ratings table
SELECT * FROM ratings WHERE user_id = 1;

-- Check unique constraint
SHOW INDEXES FROM ratings;
```

### Problem: Komentar tidak muncul
**Check**:
1. Relationship di model benar?
2. Query di controller load comments?

**Solution**:
Edit `FilmController@show`:
```php
$film = Film::with(['comments.user'])->where('slug', $slug)->firstOrFail();
```

---

## 8. Video Player Issues

### Problem: Video tidak bisa diputar
**Possible causes**:
1. File corrupted
2. Wrong codec
3. Browser tidak support

**Solution**:
1. Check video dengan VLC player
2. Re-encode video:
```bash
ffmpeg -i input.mp4 -c:v libx264 -profile:v baseline -level 3.0 -pix_fmt yuv420p -c:a aac -strict experimental output.mp4
```

---

## 9. Slug Duplicate Issues

### Problem: Slug already exists
**Error**: `SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry`

**Solution**:
Film model sudah handle ini otomatis. Jika masih error, manual generate unique slug:
```php
use Illuminate\Support\Str;

$slug = Str::slug($title);
$count = 1;
while (Film::where('slug', $slug)->exists()) {
    $slug = Str::slug($title) . '-' . $count++;
}
```

---

## 10. Performance Issues

### Problem: Website lambat
**Solutions**:
1. Enable query caching:
```php
$genres = Cache::remember('genres', 3600, fn() => Genre::all());
```

2. Add database indexes:
```bash
php artisan make:migration add_indexes_to_films_table
```
```php
public function up()
{
    Schema::table('films', function (Blueprint $table) {
        $table->index('slug');
        $table->index('average_rating');
        $table->index('views');
    });
}
```

3. Optimize autoloader:
```bash
composer dump-autoload -o
```

4. Config caching (production):
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 11. Genre Tidak Tersimpan

### Problem: Film disimpan tapi tidak ada genre
**Check**:
Controller menggunakan `attach()` atau `sync()`?

**Solution**:
Di `AdminFilmController@store`:
```php
$film->genres()->attach($validated['genres']);
```

Di `AdminFilmController@update`:
```php
$film->genres()->sync($validated['genres']);
```

---

## 12. 404 Page Not Found

### Problem: Route tidak ditemukan
**Solutions**:

1. Clear route cache:
```bash
php artisan route:clear
```

2. Check routes:
```bash
php artisan route:list
```

3. Verify middleware di `bootstrap/app.php`

---

## 13. Seeder Issues

### Problem: Seeder tidak jalan
**Error**: `Class RoleSeeder does not exist`

**Solution**:
```bash
composer dump-autoload
php artisan db:seed
```

### Problem: Duplicate entry saat seed
**Solution**:
Tambah check di seeder:
```php
if (Role::where('name', 'admin')->doesntExist()) {
    Role::create(['name' => 'admin']);
}
```

---

## 14. CSRF Token Mismatch

### Problem: 419 Page Expired
**Error**: `CSRF token mismatch`

**Solution**:
1. Check form ada `@csrf`:
```blade
<form method="POST">
    @csrf
    ...
</form>
```

2. Clear session:
```bash
php artisan session:clear
```

3. Check session configuration di `.env`:
```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

---

## 15. Debugging Tools

### Enable Debug Mode
`.env`:
```env
APP_DEBUG=true
APP_ENV=local
```

### View Logs
```powershell
# Real-time logs
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

### Database Query Logging
Add to `AppServiceProvider@boot`:
```php
\DB::listen(function($query) {
    \Log::info($query->sql, $query->bindings);
});
```

### Tinker for Testing
```bash
php artisan tinker
```
```php
// Test film creation
$film = Film::first();
dd($film->genres);

// Test relationships
User::find(1)->films;

// Test rating calculation
$film->updateRating();
```

---

## Getting Help

### Log Files
Check: `storage/logs/laravel.log`

### Debug Bar
Install Laravel Debugbar:
```bash
composer require barryvdh/laravel-debugbar --dev
```

### Browser Console
Check browser console (F12) for JavaScript errors

### Network Tab
Check Network tab di browser DevTools untuk melihat API calls

---

## Still Having Issues?

1. Check Laravel logs: `storage/logs/laravel.log`
2. Check web server logs (Apache/Nginx)
3. Check PHP error log
4. Clear all caches:
```bash
php artisan optimize:clear
```

5. Restart everything:
```bash
# Stop servers
# Clear caches
php artisan optimize:clear
# Restart servers
php artisan serve
npm run dev
```

---

Good luck! 🚀
