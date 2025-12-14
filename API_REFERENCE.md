# API Reference - Website Film

## Models & Relationships

### User Model
**Location**: `app/Models/User.php`

**Relationships**:
- `role()` - BelongsTo Role
- `films()` - HasMany Film (uploaded films)
- `ratings()` - HasMany Rating
- `comments()` - HasMany Comment

**Methods**:
- `isAdmin()` - Check if user is admin
- `isUser()` - Check if user is regular user

---

### Role Model
**Location**: `app/Models/Role.php`

**Relationships**:
- `users()` - HasMany User

---

### Film Model
**Location**: `app/Models/Film.php`

**Fillable**:
- title, slug, synopsis, release_year, thumbnail, video_path, average_rating, total_ratings, views, uploaded_by

**Relationships**:
- `uploader()` - BelongsTo User
- `genres()` - BelongsToMany Genre
- `ratings()` - HasMany Rating
- `comments()` - HasMany Comment

**Methods**:
- `updateRating()` - Recalculate average rating
- `incrementViews()` - Increment view count

---

### Genre Model
**Location**: `app/Models/Genre.php`

**Relationships**:
- `films()` - BelongsToMany Film

---

### Rating Model
**Location**: `app/Models/Rating.php`

**Fillable**: user_id, film_id, rating

**Relationships**:
- `user()` - BelongsTo User
- `film()` - BelongsTo Film

---

### Comment Model
**Location**: `app/Models/Comment.php`

**Fillable**: user_id, film_id, comment

**Relationships**:
- `user()` - BelongsTo User
- `film()` - BelongsTo Film

---

## Controllers

### FilmController
**Location**: `app/Http/Controllers/FilmController.php`

**Methods**:
- `index(Request $request)` - List films with filters
  - Query params: search, genre, sort
- `show($slug)` - Show film detail & increment views

---

### AdminFilmController
**Location**: `app/Http/Controllers/Admin/AdminFilmController.php`

**Methods**:
- `index()` - List all films (paginated)
- `create()` - Show create form
- `store(Request $request)` - Save new film
- `edit(Film $film)` - Show edit form
- `update(Request $request, Film $film)` - Update film
- `destroy(Film $film)` - Delete film

**Validations (store)**:
```php
[
    'title' => 'required|string|max:255',
    'synopsis' => 'required|string',
    'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
    'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    'video' => 'required|mimetypes:video/mp4,video/mpeg,video/quicktime|max:512000',
    'genres' => 'required|array|min:1',
    'genres.*' => 'exists:genres,id'
]
```

---

### RatingController
**Location**: `app/Http/Controllers/RatingController.php`

**Methods**:
- `store(Request $request, Film $film)` - Create/update rating
  - Uses `updateOrCreate` for upsert
  - Calls `$film->updateRating()` after save

---

### CommentController
**Location**: `app/Http/Controllers/CommentController.php`

**Methods**:
- `store(Request $request, Film $film)` - Create comment
- `destroy(Comment $comment)` - Delete comment
  - Only owner or admin can delete

---

### AuthController
**Location**: `app/Http/Controllers/Auth/AuthController.php`

**Methods**:
- `showLogin()` - Show login form
- `login(Request $request)` - Process login
- `showRegister()` - Show register form
- `register(Request $request)` - Process registration
- `logout(Request $request)` - Logout user

---

### DashboardController
**Location**: `app/Http/Controllers/Admin/DashboardController.php`

**Methods**:
- `index()` - Show admin dashboard with stats

---

## Middleware

### AdminMiddleware
**Location**: `app/Http/Middleware/AdminMiddleware.php`

Checks if user is authenticated and has admin role.
Returns 403 if not authorized.

### UserMiddleware
**Location**: `app/Http/Middleware/UserMiddleware.php`

Checks if user is authenticated.
Redirects to login if not.

---

## Routes

### Public Routes
```php
GET  /                        FilmController@index
GET  /films/{slug}            FilmController@show
```

### Auth Routes (Guest)
```php
GET  /login                   AuthController@showLogin
POST /login                   AuthController@login
GET  /register                AuthController@showRegister
POST /register                AuthController@register
```

### Auth Routes (Authenticated)
```php
POST /logout                  AuthController@logout
```

### User Routes (Authenticated + User Middleware)
```php
POST /films/{film}/rate       RatingController@store
POST /films/{film}/comment    CommentController@store
DELETE /comments/{comment}    CommentController@destroy
```

### Admin Routes (Authenticated + Admin Middleware)
```php
GET    /admin/dashboard              DashboardController@index
GET    /admin/films                  AdminFilmController@index
GET    /admin/films/create           AdminFilmController@create
POST   /admin/films                  AdminFilmController@store
GET    /admin/films/{film}/edit      AdminFilmController@edit
PUT    /admin/films/{film}           AdminFilmController@update
DELETE /admin/films/{film}           AdminFilmController@destroy
```

---

## Database Schema

### users
- id
- name
- email
- password
- role_id (FK -> roles)
- remember_token
- email_verified_at
- created_at, updated_at

### roles
- id
- name (unique)
- description
- created_at, updated_at

### films
- id
- title
- slug (unique)
- synopsis (text)
- release_year
- thumbnail
- video_path
- average_rating (decimal 3,2)
- total_ratings
- views
- uploaded_by (FK -> users)
- created_at, updated_at

### genres
- id
- name (unique)
- slug (unique)
- created_at, updated_at

### film_genre (pivot)
- id
- film_id (FK -> films)
- genre_id (FK -> genres)
- created_at, updated_at

### ratings
- id
- user_id (FK -> users)
- film_id (FK -> films)
- rating (integer 1-5)
- created_at, updated_at
- UNIQUE (user_id, film_id)

### comments
- id
- user_id (FK -> users)
- film_id (FK -> films)
- comment (text)
- created_at, updated_at

---

## Seeders

### RoleSeeder
Creates:
- Admin role
- User role

### GenreSeeder
Creates 12 genres:
Action, Comedy, Drama, Horror, Romance, Sci-Fi, Thriller, Animation, Documentary, Fantasy, Mystery, Adventure

### AdminSeeder
Creates default admin:
- Email: admin@admin.com
- Password: password
- Role: Admin

---

## File Storage

### Structure
```
storage/app/public/
├── thumbnails/     (Film thumbnails)
└── videos/         (Film videos)
```

### Public Access
Files are accessible via `/storage/` URL after running:
```bash
php artisan storage:link
```

### Upload Handling
- Thumbnails: Stored with `->store('thumbnails', 'public')`
- Videos: Stored with `->store('videos', 'public')`
- Display: `{{ asset('storage/' . $film->thumbnail) }}`

---

## Helper Functions

### User Authentication Check
```php
@auth
    // User is logged in
@endauth

@guest
    // User is not logged in
@endguest
```

### Role Check
```php
@if(auth()->user()->isAdmin())
    // Admin only content
@endif
```

### Flash Messages
```php
// In controller
return redirect()->back()->with('success', 'Message');

// In view (already in layout)
@if(session('success'))
    <div>{{ session('success') }}</div>
@endif
```

---

## Customization

### Change Upload Limits
Edit `AdminFilmController.php` validation rules:
```php
'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB
'video' => 'required|mimetypes:video/mp4|max:1024000', // 1GB
```

### Add New Genre
Run in tinker or create seeder:
```php
Genre::create([
    'name' => 'Western',
    'slug' => 'western'
]);
```

### Change Pagination
In controller:
```php
$films = Film::paginate(20); // Change from 12 to 20
```

---

## Testing

### Tinker Commands
```bash
php artisan tinker
```

```php
// Count films
Film::count()

// Get admin user
User::where('email', 'admin@admin.com')->first()

// Get films by genre
Genre::where('slug', 'action')->first()->films

// Calculate average rating for a film
Film::first()->updateRating()
```

### Database Commands
```bash
# Reset database
php artisan migrate:fresh --seed

# Check migration status
php artisan migrate:status

# Rollback last migration
php artisan migrate:rollback
```

---

## Performance Tips

### Eager Loading
```php
// In controller
$films = Film::with('genres', 'ratings')->get();

// Avoid N+1 queries
$films = Film::with(['genres', 'comments.user'])->paginate(12);
```

### Caching
Add to controller:
```php
$genres = Cache::remember('genres', 3600, function () {
    return Genre::all();
});
```

### Index Database
Add in migration:
```php
$table->index('slug');
$table->index('release_year');
$table->index('average_rating');
```

---

Happy coding! 🎬
