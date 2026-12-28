# CineBook 🎬

**CineBook — Movie Ticket Booking System**

## 1. Project Introduction

CineBook is a web-based movie ticket booking system developed as a full-stack final course project.

It allows customers to browse movies, view cinema branches and showtimes, select available seats, book movie tickets with a simulated (demo) payment flow, and view digital booking receipts. Cinema administrators manage movies, cinemas, halls, seats, showtimes, and bookings through an admin dashboard, while the Super Admin manages Admin accounts.

## 2. Project Purpose

The main purpose of CineBook is to make movie ticket booking easier and more convenient through a simple, reliable web application built within a 1–2 month timeline.

To keep the project focused and achievable, CineBook does not include AI chatbots, AI recommendations, real online payment gateways, real-time seat updates, or email/SMS notifications.

## 3. Technologies Used

- **Backend:** Laravel 13.47.0 (PHP 8.5.10)
- **Database:** MySQL 8.0.46
- **Frontend:** HTML, CSS, JavaScript, Tailwind CSS 4
- **Package Manager:** Composer 2.10.3
- **Version Control:** Git and GitHub

## 4. User Roles

All three roles share one `users` table and one login page. After login, Laravel checks the user's `role` and redirects them to the appropriate dashboard:

- **Customer (`customer`):** Registers an account, browses movies, selects seats, books tickets via demo payment, and views their own booking history and digital receipts.
- **Admin (`admin`):** Created by the Super Admin. Manages movies, cinema branches, halls, seats, seat categories/prices, showtimes, and bookings.
- **Super Admin (`super_admin`):** Created manually by the developer. Has all Admin management features through the Super Admin Dashboard (and does not access `/admin/dashboard` directly — Option A) and can create, view, edit, and deactivate Admin accounts.

## 5. Main System Features

### Customer
- Register and log in.
- Browse and search movies by title.
- View movie details, cinema branches, and showtimes.
- Select multiple available seats.
- Book movie tickets and complete simulated (demo) payment.
- View booking history and digital booking receipts.

### Admin
- Log in to the Admin dashboard.
- Manage movies (Create, Read, Update, Delete).
- Manage cinema branches.
- Manage halls and seats (including screening formats: 2D, 3D, 4DX, ScreenX, IMAX).
- Manage seat categories and prices (`Standard`, `VIP`, `Premium`).
- Manage showtimes.
- View and manage bookings (including cancelling confirmed bookings when necessary).

### Super Admin
- Super Admin dashboard (includes all Admin permissions).
- Create, view, edit, and deactivate Admin accounts.

## 6. Current Development Progress

**Current Stage:** Cinema Management — In Progress (December 28, 2026) — Migrations, Model, Controller, and Routes Complete; Next: **Cinema Create Form**

### Completed
- Project planning, requirements, and system rules (`PROJECT_CONTEXT.md`, `DEVELOPMENT_RULES.md`, `SYSTEM_REQUIREMENTS.md`).
- Finalized Entity Relationship Diagram (`docs/CineBook_ERD.drawio`).
- Laravel 13.47.0 configured and connected to MySQL 8.0.46 (`cinebook` database).
- All 9 CineBook database tables created and verified in MySQL Workbench (`users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`).
- All 9 Eloquent models created (`User` reviewed and kept safe; `Movie`, `Cinema`, `Hall`, `SeatType`, `Seat`, `Showtime`, `Booking`, and `BookingSeat` created with fillable fields and casts).
- All 18 Eloquent model relationships (both sides of all 9 pairs) implemented, syntax-checked, and tested in Laravel Tinker with actual database records; temporary test records were cleaned up afterward.
- Database seeders completed and verified (`SeatTypeSeeder` for `$3 / $6 / $9` base prices, `SuperAdminSeeder` for the initial Super Admin account, and `DatabaseSeeder`).
- Authentication completed and hardened (`AuthController`, `routes/web.php`, login/register views): password validation and hashing, inactive-account rejection, login rate limiting (max 5 failed attempts per email/IP, 60s decay, cleared on success), session regeneration after login, `guest` middleware on login/register, `auth` middleware on logout, invalid-role session invalidation, secure logout (`POST`, `@csrf`, session invalidation, token regeneration), and direct role-based redirects for `customer`, `admin`, and `super_admin`.
- Frontend styling configured with **Tailwind CSS 4** (`npm install` and `npm run build` completed successfully; the optional `fontaine` warning is not a build failure).
- All three dashboard views completed with **Tailwind CSS 4** (`resources/views/customer/dashboard.blade.php`, `resources/views/admin/dashboard.blade.php`, and `resources/views/super_admin/dashboard.blade.php`), each displaying the logged-in user's name and a `POST` Logout form with `@csrf`.
- Role-based middleware and route protection completed (`app/Http/Middleware/RoleMiddleware.php`, `'role'` alias registered in `bootstrap/app.php`, and `auth` + `role:...` applied to all dashboard routes): unauthorized or inactive users receive HTTP `403`, and **Option A** is intentionally enforced (Super Admin cannot access `/admin/dashboard`).
- Welcome page (`resources/views/welcome.blade.php`) Dashboard link fixed to route by the authenticated user's role with restored Tailwind CSS classes and `POST` + `@csrf` Logout form preserved; Customer, Admin, and Super Admin Dashboard links manually tested successfully.
- Automated and manual testing verified: `tests/Feature/AuthenticationTest.php` passes, full automated suite passes (**4 tests passed, 5 assertions** on SQLite in-memory `:memory:`), and manual role-based access tests passed.
- **Movie Management CRUD completed and verified** (December 27, 2026): `MovieController` (`index`, `create`, `store`, `edit`, `update`, `destroy`), Tailwind CSS 4 Blade views under `resources/views/admin/movies/`, resource routes protected by `['auth', 'role:admin,super_admin']`, poster upload/replacement/deletion via `public` storage (`php artisan storage:link`), invalid/oversized poster validation, native JS delete confirmation (Cancel & OK), deletion protection for movies with existing showtimes, and dismissible success/error notifications. All 4 CRUD operations verified (**PASS**) with temporary test data cleaned up and existing database/poster files preserved.
- **Cinema Management backend foundation completed** (December 28, 2026): Added `opening_time` (`TIME`), `closing_time` (`TIME`), and `google_map_link` (`VARCHAR(2048)`) columns via migrations, updated `Cinema` model fillable fields (`halls()` `HasMany` preserved), configured `CinemaController` validation (`H:i` 24-hour times, `url:http,https`, `max:2048`, deletion blocked when halls exist), and registered `Route::resource('/admin/cinemas', CinemaController::class)->except(['show'])` restricted to `admin` and `super_admin`.

### Not Yet Completed
- **Cinema Management views & testing:** Cinema Create form, Cinema Edit form, Cinema Index page updates (operating hours and Google Maps link), and full Cinema CRUD testing.
- Feature development: halls/seats, showtimes, seat selection, ticket booking, booking history, and Admin/Super Admin management CRUD features.
- Minor Movie Management follow-ups: empty-state UI check (not yet tested), table spacing/overflow and `Current Poster` accessibility label polish, Super Admin navigation links, and dedicated automated feature tests for Movie Management.
- Expanded automated test coverage for remaining authentication/role scenarios and final end-to-end testing.

## 7. Upcoming Development Tasks

1. **Cinema Management** (complete Create form, Edit form, Index page updates, and full CRUD testing).
2. Hall, seat, and showtime management.
3. Seat selection, ticket booking (demo payment), and booking history/receipts.
4. Admin and Super Admin management CRUD features (including Admin account management).
5. Expanded automated tests and final end-to-end testing.

## Developer

Individual Student — Final Course Project
