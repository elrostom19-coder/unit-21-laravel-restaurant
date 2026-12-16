# Restaurant Menu & Management Portal - Unit 21 (Laravel)

Laravel CRUD application built for the Grade 3 Semester 1 field training guide, Unit 21: Laravel Breeze authentication, Eloquent models with a one-to-many relationship, resource-style controllers protected by middleware, Blade views and a public menu page.

## Stack

- Laravel 12 + Laravel Breeze (Blade)
- MySQL (`restaurant_db`)
- Eloquent: `Category` hasMany `Meal`, `Meal` belongsTo `Category`
- Bootstrap 5 from the CDN

## Requirements

- PHP 8.2 or newer with the `pdo_mysql` extension
- Composer
- MySQL 8 (XAMPP is fine)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create a database named `restaurant_db`, then set the connection in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=root
DB_PASSWORD=
```

Create the tables and the demo accounts:

```bash
php artisan migrate --seed
```

If you prefer phpMyAdmin, import `database/restaurant_db.sql` instead; it creates the tables, the three accounts, four categories and nine meals.

Start the server:

```bash
php artisan serve
```

The site is then on http://127.0.0.1:8000.

## Accounts

| Email | Password | Lands on |
| --- | --- | --- |
| `admin@restaurant.test` | `Admin@123` | `/categories` |
| `owner@restaurant.test` | `Owner@123` | `/dashboard` |
| `student@restaurant.test` | `Student@123` | `/` - public menu |

Anyone can also register on `/register`; new accounts get the `student` role.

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

`/categories` and `/meals` sit behind the `auth` middleware and the `role:admin,owner` gate, so a visitor is sent to the login page and a student back to the dashboard. Register, login and logout come from Laravel Breeze.
