# Newsportal

A Laravel-based news portal featuring a public-facing news website and a Filament-powered administration panel.

The system provides tools for publishing articles, managing authors and categories, handling advertisements, and displaying news content to visitors.

## Overview

The project has two main areas:

1. **Public News Website** — Homepage, article details, category listings, and search results.
2. **Admin Panel** — Content management for articles, authors, categories, and advertisements using Filament.

## Features

### Public Website

The public-facing Blade pages include:

- Homepage
- Individual article pages
- Article and category listings
- Search results
- Shared header and footer components

### Content Management

| Module | Functionality |
|---|---|
| Articles | Create, edit, and manage news articles |
| Authors | Manage article authors |
| Categories | Organize articles into categories |
| Advertisements | Manage advertising entries |

### Admin Dashboard

The administration panel uses Filament resources.

Available modules:

- Advertises
- Articles
- Authors
- Categories

The project also includes an `ArticlesChart` widget for article-related dashboard visualization.

## Technology Stack

- **Backend:** PHP and Laravel
- **Admin Panel:** Filament
- **Frontend:** Laravel Blade, CSS, and JavaScript
- **Database:** SQLite database file included in the project structure; other supported Laravel database configurations may be used
- **Asset Management:** Vite-style frontend build
- **ORM:** Laravel Eloquent

Check `composer.json`, `composer.lock`, and `package.json` for exact dependency versions.

## Project Structure

```text
Newsportal/
├── app/
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── Advertises/
│   │   │   ├── Articles/
│   │   │   ├── Authors/
│   │   │   └── Categories/
│   │   └── Widgets/
│   │       └── ArticlesChart.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Frontend/
│   │   │       └── PageController.php
│   │   └── Resources/
│   ├── Models/
│   │   ├── Advertise.php
│   │   ├── Article.php
│   │   ├── Author.php
│   │   ├── Category.php
│   │   └── User.php
│   ├── Providers/
│   └── View/
│       └── Components/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite
├── public/
│   ├── build/
│   ├── css/
│   ├── fonts/
│   ├── js/
│   └── storage/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── components/
│       ├── article-show.blade.php
│       ├── articles-categories.blade.php
│       ├── search-result.blade.php
│       └── welcome.blade.php
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
└── package.json
```

## Installation and Setup

### Requirements

- PHP with the extensions required by Laravel
- Composer
- Node.js and npm
- SQLite or another supported database

### 1. Clone the Repository

```bash
git clone <repository-url>
cd Newsportal
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the Database

Edit your `.env` file.

For SQLite:

```env
DB_CONNECTION=sqlite
```

The project structure includes:

```text
database/database.sqlite
```

For MySQL, configure your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

### 5. Run Migrations

```bash
php artisan migrate
```

To seed the database:

```bash
php artisan db:seed
```

Review the seeder before running it against a database containing important data.

### 6. Install Frontend Dependencies

```bash
npm install
```

Run the development asset server:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 7. Create Storage Link

```bash
php artisan storage:link
```

### 8. Start the Application

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## Important Files

| File or Directory | Purpose |
|---|---|
| `app/Http/Controllers/Frontend/PageController.php` | Public website page controller |
| `app/Models/Article.php` | Article model |
| `app/Models/Author.php` | Author model |
| `app/Models/Category.php` | Category model |
| `app/Models/Advertise.php` | Advertisement model |
| `app/Filament/Resources/` | Admin management resources |
| `app/Filament/Widgets/ArticlesChart.php` | Articles chart widget |
| `app/Providers/Filament/AdminPanelProvider.php` | Filament panel configuration |
| `resources/views/` | Public website Blade templates |
| `routes/web.php` | Web routes |
| `database/migrations/` | Database schema |
| `database/seeders/` | Database seeders |

## Database Structure

The migration files indicate the following main database areas:

- Users
- Categories
- Authors
- Articles
- Advertisements
- Article-category relationship

An article-category pivot table is included, and a later migration removes the original `category_id` column from the articles table.

Review the migration files and Eloquent relationships before changing the content structure.

## Useful Artisan Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Run migrations and seed database
php artisan migrate --seed

# Clear application caches
php artisan optimize:clear

# Create storage link
php artisan storage:link

# Run tests
php artisan test
```

## Testing

The project contains a `tests/` directory with Laravel test scaffolding.

Suggested areas for testing include:

- Homepage loading
- Article detail pages
- Category listings
- Search functionality
- Article creation and editing
- Author management
- Category management
- Advertisement management
- Admin panel authorization

Run tests using:

```bash
php artisan test
```

## Deployment Checklist

Before deploying to production:

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Configure the correct `APP_URL`.
- Configure production database credentials.
- Build frontend assets using `npm run build`.
- Run database migrations.
- Configure writable permissions for `storage/` and `bootstrap/cache/`.
- Configure uploaded-file storage.
- Verify Filament administrator access.
- Back up the database and uploaded media.
- Keep `.env` and credentials private.
- Test public pages and admin functionality.

## Security Notes

- Never commit `.env` files or secret credentials.
- Validate public search and form inputs.
- Apply authorization checks to administrative actions.
- Validate uploaded images and other media.
- Keep Laravel and dependencies updated.
- Protect the admin panel from unauthorized access.

## License

No project-specific license was established from the supplied project structure. Confirm the intended license before distributing or reusing this project.

---

**Project:** Newsportal  
**Framework:** Laravel  
**Administration:** Filament  
**Documentation:** README.md
