# Restaurant Menu & Management Portal - Unit 21 (Laravel)

Laravel application built for the Grade 3 Semester 1 field training guide, Unit 21 (PHP Level 3 - Laravel Framework). It follows the session "Restaurant Menu & Management Portal" step by step: a Laravel project created with Composer, a MySQL connection in `.env`, Laravel Breeze authentication, Eloquent models with a one-to-many relationship, category and meal CRUD behind the `auth` middleware, and a public menu page.

## Stack

- Laravel 12 with Laravel Breeze (Blade)
- MySQL database `restaurant_db`
- Eloquent: `Category` hasMany `Meal`, `Meal` belongsTo `Category`
- Bootstrap 5 from the CDN

## Requirements

- PHP 8.2 or newer with the `pdo_mysql` extension
- Composer
- MySQL 8 (XAMPP works)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create a database named `restaurant_db` and set the connection in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=root
DB_PASSWORD=
```

Create the tables and the demo data:

```bash
php artisan migrate --seed
```

If you prefer phpMyAdmin, import `database/restaurant_db.sql` instead. It creates the three tables, the three accounts, four categories and nine meals.

Start the server:

```bash
php artisan serve
```

The site runs on http://127.0.0.1:8000.

## Accounts

| Email | Password | Role | Lands on |
| --- | --- | --- | --- |
| `admin@restaurant.test` | `Admin@123` | admin | `/categories` |
| `owner@restaurant.test` | `Owner@123` | owner | `/dashboard` |
| `student@restaurant.test` | `Student@123` | student | `/` - public menu |

Registering on `/register` creates a `student` account. Every signed-in account can manage the menu: the role only decides where you land after login and what the dashboard shows, it does not gate any route.

## Routes

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/` | Public menu with every meal and its category |
| GET | `/dashboard` | Signed-in landing page |
| GET | `/categories` | Categories list and add form |
| POST | `/categories` | Create a category |
| DELETE | `/categories/{category}` | Delete a category |
| GET | `/meals` | Meals list and add form |
| POST | `/meals` | Create a meal |
| DELETE | `/meals/{meal}` | Delete a meal |

`/dashboard`, `/categories` and `/meals` sit inside the `auth` middleware group in `routes/web.php`, so visitors are sent to the login page. Register, login, logout and password reset come from Laravel Breeze.

## Validation

- Category name: `required|string|max:255`
- Meal name: `required|string|max:255`
- Meal price: `required|numeric|min:0`
- Meal category: `required|exists:categories,id`

Errors are shown above the form and next to each field, and the submitted values are kept.

## Tests

```bash
php artisan test
```

The feature tests cover the public menu, guest redirects, registration, category and meal CRUD, every validation rule and the cascade delete from category to meal.
