- ** Search:** https://drive.google.com/file/d/1435iXjeanwvtm9JntSBH79007U7yD_-i/view?usp=sharing
- **Project Explanation Video:** [Watch Project Explanation](https://drive.google.com/file/d/1T3u-gpdqhEgnnNlvoDTsKf5kzyKpJCjZ/view?usp=sharing)
- **GitHub Repository:** [Laravel Simple Blog](https://github.com/Mohamedabolhassen/blog-system)
- ---
##  Other Versions

Check out the latest version:
 [My Blog - Version 2](https://github.com/Mohamedabolhassen/full-blog-system)
-----------------------------------------------------------------------------

## Project Description

Laravel Simple Blog is a CRUD-based blog application developed as a practical learning project.

It demonstrates how Laravel handles database operations, Eloquent relationships, validation, business logic, and database queries.

The project includes:

- Blog homepage with pagination and search.
- Full Category CRUD operations.
- Post creation, editing, viewing, and deletion.
- Category pages displaying related posts.
- Single post details pages.
- One-to-Many and Many-to-Many relationships.
- Form Request validation.
- Service Classes for organizing business logic.
- Database seeders, factories, and Faker.

## Technologies Used

- Laravel 13
- PHP 8.5
- MySQL
- Blade Templates
- Eloquent ORM
- Bootstrap 5 RTL

## Main Features

### Posts

- Display all posts on the homepage.
- Search by post title, content, and category name.
- Paginate posts (10 posts per page).
- Display post categories, authors, and tags.
- Create, edit, and delete posts.

### Categories

- Create new categories.
- Display all categories.
- Update category names.
- Delete categories only when they have no related posts.
- Display all posts belonging to a specific category.

### Eloquent Relationships

- `User -> Posts`: One-to-Many
- `Category -> Posts`: One-to-Many
- `Post -> Category`: Many-to-One
- `Post <-> Tags`: Many-to-Many

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   └── Requests/
├── Models/
└── Services/

database/
├── factories/
├── migrations/
└── seeders/

resources/
└── views/

routes/
└── web.php

tests/
└── Feature/
```

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/Mohamedabolhassen/blog-system.git
cd blog-system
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

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For Linux or macOS:

```bash
cp .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Create a MySQL database, then update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Insert sample data

```bash
php artisan db:seed
```

### 9. Build frontend assets

```bash
npm run build
```

### 10. Start the development server

```bash
php artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## Important Artisan Commands

```bash
# Database
php artisan migrate
php artisan migrate:fresh
php artisan db:seed

# Models and Factories
php artisan make:model Post
php artisan make:factory PostFactory --model=Post

# Controllers and Requests
php artisan make:controller PostController
php artisan make:request StorePostRequest

# Routes
php artisan route:list

# Code Formatting
vendor/bin/pint --dirty
```

## Laravel Concepts Practiced

- Database Migrations and Foreign Keys.
- Eloquent ORM and Mass Assignment.
- `$fillable` and Model Configuration.
- Eloquent Relationships:
  - `belongsTo()`
  - `hasMany()`
  - `belongsToMany()`
- Resource Routes and Route Model Binding.
- Form Request Validation.
- Service Classes.
- SQL Joins using `join()`.
- Eager Loading using `with()`.
- Understanding and preventing the N+1 Query Problem.
- Pagination.
- Search Functionality.
- Model Factories and Faker.
- Database Seeders.
- Blade Layouts and Partials.

## License

This project is open source and intended for educational purposes.
