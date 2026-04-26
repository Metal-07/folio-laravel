# 📚 Folio — Laravel Book Review Community

A full-featured book review community rebuilt in **PHP / Laravel 11**.

## Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Create SQLite database
touch database/database.sqlite

# 4. Run migrations & seed
php artisan migrate --seed

# 5. Create storage symlink (for image uploads)
php artisan storage:link

# 6. Start server
php artisan serve
```

Open **http://localhost:8000**

## Login Credentials

| Role  | Username/Email        | Password     |
|-------|-----------------------|--------------|
| Admin | admin@folio.com       | admin123     |
| User  | alice@example.com     | password123  |

## Project Structure

```
folio-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── BookController.php
│   │   ├── ReviewController.php
│   │   ├── AuthController.php
│   │   ├── ProfileController.php
│   │   ├── CommunityController.php
│   │   └── ReadingListController.php
│   └── Models/
│       ├── User.php
│       ├── Book.php
│       ├── Review.php
│       ├── UserProfile.php
│       └── ReadingList.php
├── database/
│   ├── migrations/         # All table schemas
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── books/              # home, index, show, form
│   ├── auth/               # login, register
│   ├── profile/            # show, edit
│   └── community/          # index
└── routes/web.php
```

## Tech Stack

| Layer       | Technology              |
|-------------|-------------------------|
| Language    | PHP 8.2+                |
| Framework   | Laravel 11              |
| Database    | SQLite (dev) / MySQL/PG |
| ORM         | Eloquent                |
| Auth        | Laravel built-in        |
| Templating  | Blade                   |
| Styling     | Pure CSS                |
| Images      | Laravel Storage         |

## Features

- 📚 Browse, search & filter books by genre/rating
- ⭐ 1–5 star reviews with written reviews
- 📌 Reading lists (Want / Reading / Read)
- 👍 Helpful votes on reviews
- 👤 User profiles with reading goal progress
- 🏘 Community feed with top members
- 🔐 Full auth (register, login, logout)
- 🛠 Eloquent models with accessors

## Deploy to Railway

```bash
# Add to .env for production:
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=pgsql
DATABASE_URL=your_railway_postgres_url
```

Procfile:
```
web: php artisan serve --host=0.0.0.0 --port=$PORT
```
