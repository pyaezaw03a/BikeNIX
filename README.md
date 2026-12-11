# BikeNix — Motorbike Review Platform

Laravel + PHP + MySQL community platform where riders post reviews about their motorcycles. Dark/red UI inspired by the BikeNix design mockup.

## Features

- Home hero, category explorer, top rides grid, newsletter, footer
- Auth (register / login) with rider accounts
- **Post Your Bike** form: specs (cc, HP, torque, weight, top speed, mileage, year, price), ratings, pros/cons, photo upload
- Public review browse/filter by Scooter, Sport, Cruiser, Dirt, Bicycle
- Rider garage (My Garage) with submission status
- Admin moderation queue (publish / reject)

## Prerequisites

1. **XAMPP** (PHP 8.2+ and MySQL/MariaDB)
2. Start **MySQL** from the XAMPP control panel (required for the MySQL workflow)
3. Composer (`../composer.phar` in the repo root, or a global Composer)

## Setup with MySQL (recommended)

```bash
cd bikenix
export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"

# After MySQL is running in XAMPP:
bash scripts/setup-mysql.sh

# Then flip .env to MySQL (uncomment DB_CONNECTION=mysql block) and run:
php artisan serve
```

## Quick local run (SQLite fallback)

If MySQL is not started yet, the app can run on SQLite (already seeded in this workspace):

```bash
cd bikenix
export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000)

### Accounts

The garage starts **empty** — no bike posts until riders submit and an admin publishes them.

| Role  | Username | Password   |
|-------|----------|------------|
| Admin | `admin`  | `password` |

Riders create their own accounts via **Join / Post**.

Admins open **Admin Panel** at `/admin`. From **Accounts → Sign up Admin**, an existing admin can create more admin (or rider) accounts, or promote a rider with **Make admin**.

## Project layout

```text
bikenix/
  app/Http/Controllers/   Home, Auth, Bike reviews, Admin, Newsletter
  app/Models/             User, BikeReview, NewsletterSubscriber
  database/migrations/    MySQL schema
  database/bikenix.sql    Full XAMPP database export
  database/seeders/       Sample motorcycle reviews
  resources/views/        Blade UI matching the dark/red design
  public/css/bikenix.css  Brand stylesheet
```

## Notes

- Review photos are stored under `storage/app/public/bikes` and served via `public/storage`.
- New posts start as `under_review` until an admin publishes them.
- Default MySQL credentials match XAMPP (`root` / empty password). Edit `.env` if yours differ.

## Database export

A full dump of the XAMPP MySQL database `bikenix` is stored in `database/bikenix.sql`. It includes the schema and current data (reviews, stories, favorites, users, and newsletter subscribers).

Import into a running XAMPP MySQL:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/BikeNIX
export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"
mysql -h 127.0.0.1 -P 3306 -u root < database/bikenix.sql
```

Create a fresh dump after local data changes:

```bash
export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"
mysqldump -h 127.0.0.1 -P 3306 -u root --single-transaction --skip-routines --databases bikenix > database/bikenix.sql
```
