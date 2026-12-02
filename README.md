# Mini CRM (Laravel + MySQL)

Admin manages leads. Sales users track follow-ups. Includes sales reports and a dashboard.

**Stack:** PHP 8.2+, Laravel 11/12, MySQL, Laravel Breeze (auth), Bootstrap 5 (CDN)

## Features
- Roles: **Admin** (full access) and **Sales** (only their assigned leads), enforced by `RoleMiddleware` and an Eloquent `visibleTo` scope
- Lead CRUD (admin): add, edit, delete, assign sales user
- Status workflow: `new → contacted → qualified → converted / lost` (invalid jumps are rejected)
- Follow-ups: add, view history per lead, mark completed, list today's and overdue
- Search and filters: name, status, assigned user, source, created date range
- Sales report: totals, expected vs converted revenue, per-sales-user table (`groupBy`, `sum`, `count`)
- Dashboard: Total Leads, New Leads, Follow-ups Today, Converted Leads
- Resource controller, Eloquent relationships (`Lead hasMany FollowUps`), pagination (10/page), CSRF, validation

## Setup

This repo contains only the app-specific files. Lay them over a fresh Laravel + Breeze install.

```bash
# 1. New Laravel app + Breeze (Blade)
composer create-project laravel/laravel mini-crm
cd mini-crm
composer require laravel/breeze --dev
php artisan breeze:install blade      # answer the prompts (PHPUnit is fine)
npm install && npm run build

# 2. Copy this project's files over the app (overwrite when asked)
#    app/, bootstrap/app.php, database/, resources/views/, routes/web.php

# 3. Configure MySQL in .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=mini_crm
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Create the database, then migrate and seed
mysql -u root -e "CREATE DATABASE IF NOT EXISTS mini_crm"
php artisan migrate --seed

# 5. Run
php artisan serve
```

`setup.sh` automates steps 1, 2 and 4 (set your DB credentials in `.env` first).

**SQL alternative:** import `sql/mini_crm.sql` instead of running migrations (it creates the `mini_crm` database with sample data).

## Demo logins (password: `password`)
| Role  | Email             |
|-------|-------------------|
| Admin | admin@example.com |
| Sales | riya@example.com  |
| Sales | arjun@example.com |

New registrations through the Breeze form get the `sales` role by default.

## Notes
- Sales users can change the status of leads assigned to them (via the lead page); only admins can create, edit, delete and reassign leads. Remove the `leads.status` route access in `routes/web.php` if you want status changes to be admin-only.
- Folder layout follows the brief: Controllers, Models, Migrations, `RoleMiddleware`, Blade Views, `routes/web.php`.

