<<<<<<< HEAD
# Laravel Simple Blog
> **Search**  
> [https://drive.google.com/file/d/1435iXjeanwvtm9JntSBH79007U7yD_-i/view?usp=sharing](#)

<div align="center">

![Simple Blog](public/favicon.ico)

**A complete beginner-friendly Laravel blog project built with Blade, Eloquent, and Pest.**

[![Laravel](https://img.shields.io/badge/Laravel-13-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-blue.svg)](https://www.php.net)
[![SQLite Tests](https://img.shields.io/badge/Tests-Pest-green.svg)](https://pestphp.com)

</div>

## Project Description

Laravel Simple Blog is a complete CRUD blog application created for learning Laravel fundamentals. It demonstrates database migrations, foreign keys, Eloquent relationships, Form Requests, Blade views, pagination, search, factories, seeders, Faker, joins, eager loading, and transactions.

The project includes:

- Post home page with pagination and search
- Full Category CRUD
- Post create, read, update, and delete operations
- A category page showing posts from one category
- A single post details page
- One-to-many relationships for authors and categories
- A many-to-many relationship between posts and tags




### Project Explanation Video

> **Place for the video link:**  
> [Add your project explanation video link here](#)

You can replace the placeholder above with a YouTube, Google Drive, or Loom link.

## Project Preview

The project uses the existing icon from [`public/favicon.ico`](public/favicon.ico) as a small preview image in this README.

If you add a full screenshot later, replace the README logo line with:

```md
![Project Screenshot](docs/images/project-screenshot.png)
```

## Technologies Used

- Laravel 13
- PHP 8.5
- Blade Templates
- Eloquent ORM
- Bootstrap 5 RTL
- MySQL / SQLite for testing
- Pest
- Faker
- Laravel Pint
- Laravel Boost

## Main Features

### Posts

- Display all posts on the home page
- Search post titles, content, and category names
- Paginate 10 posts per page
- Show category, author, and tags
- Create, edit, and delete posts
- Attach or remove tags using a pivot table

### Categories

- Create categories
- View all categories
- Update category names
- Delete only categories that contain no posts
- View all posts belonging to each category

### Relationships

- `User -> posts`: One-to-many
- `Category -> posts`: One-to-many
- `Post -> category`: Many-to-one
- `Post <-> Tag`: Many-to-many

## Project Structure

```text
app/
  Http/
    Controllers/
    Requests/
  Models/
  Services/

database/
  factories/
  migrations/
  seeders/

resources/
  views/

routes/
  web.php

tests/
  Feature/
```

## Installation

### 1. Clone the project

```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
cd YOUR_REPOSITORY
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install JavaScript dependencies

```bash
npm install
```

### 4. Create the environment file

```bash
cp .env.example .env
```

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Open `.env` and update these values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Add sample data

The optional seeder creates sample users, categories, tags, and posts:

```bash
php artisan db:seed
```

### 9. Build frontend assets

```bash
npm run build
```

### 10. Start the application

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

## Running Tests

The feature tests use SQLite in memory as configured in [`phpunit.xml`](phpunit.xml).

If SQLite is not enabled in the default PHP configuration, run:

```powershell
php -d extension=php_sqlite3.dll -d extension=php_pdo_sqlite.dll vendor/bin/pest --compact
```

To run the tests with Pest normally:

```bash
php artisan test
```

## Important Artisan Commands

```bash
php artisan migrate
php artisan migrate:fresh
php artisan db:seed
php artisan route:list
php artisan make:model Post
php artisan make:factory PostFactory --model=Post
php artisan make:request StorePostRequest
php artisan make:controller PostController
php artisan test
vendor/bin/pint --dirty --format agent
```

## Laravel Topics Practiced

- Migrations and foreign keys
- Eloquent ORM and mass assignment
- `$fillable`
- `belongsTo()`
- `hasMany()`
- `belongsToMany()`
- Resource routes and route model binding
- Form Request validation
- Service classes
- SQL joins using `join()`
- Eager loading using `with()`
- The N+1 query problem
- Pagination
- Post search
- Factories and Faker
- Database seeders
- Pest feature tests
- Blade layouts and partials

## License

This project is open source and available for educational use.
=======
# blog-system
>>>>>>> 2ecc44abb3ff975e5a2dc6e3f6adc907815d2aa1
