# CineBook — Development Progress

## Project Status

**Project:** CineBook — Movie Ticket Booking System

**Overall Status:** Cinema Management CRUD Complete & Verified (December 28, 2026) — Next: **Hall & Seat Management**

**Developer:** Individual Student

**Timeline:** 1–2 Months

## Completed Tasks

- [x] Selected the project name: CineBook.
- [x] Selected the project idea: Movie Ticket Booking System.
- [x] Selected the technology stack: Laravel and MySQL.
- [x] Created the GitHub repository.
- [x] Created PROJECT_CONTEXT.md.
- [x] Created DEVELOPMENT_RULES.md.
- [x] Created AI_WORKFLOW.md.
- [x] Defined system requirements and business rules (SYSTEM_REQUIREMENTS.md).
- [x] Identified user roles and permissions (Customer, Admin, Super Admin).
- [x] Finalized the essential system features.
- [x] Planned the 9 starting database tables and relationships.
- [x] Created first ERD draft (`CineBook_ERD.drawio`) in Draw.io using Mermaid.
- [x] Approved ticket pricing ($3/$6/$9 weekday, +$1 flat weekend surcharge).
- [x] Approved duplicate seat booking prevention (Laravel transactions, row locking, and `UNIQUE (booking_id, seat_id)` on `booking_seats`).
- [x] Confirmed booking cancellation and seat availability rules.
- [x] Reviewed all 9 ERD relationships in `CineBook_ERD.drawio` (all passed, reviewed by Claude).
- [x] Finalized and approved the Entity Relationship Diagram (ERD).
- [x] Configured Laravel 13.47.0, created `cinebook` MySQL database, configured `.env`, and verified connection (`php artisan db:show` + empty `SHOW TABLES`).
- [x] Confirmed status values (`users.status`: `active`/`inactive`, `showtimes.status`: `scheduled`/`cancelled`), verified empty migration status (`Migration table not found`), and approved Option A + keeping `role`/`status` out of `fillable` for `users`.
- [x] Created/updated all 9 migration files (`users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`) with required FKs and no `cascadeOnDelete`.
- [x] Ran `php artisan migrate` without errors; `php artisan migrate:status` confirmed all 11 migrations (including Laravel's 3 default migrations) have status `Ran`.
- [x] Verified in MySQL Workbench that all 9 CineBook tables exist in the `cinebook` database.

- [x] Reviewed `app/Models/User.php` and confirmed it is correct (`Authenticatable`, `HasFactory`, `Notifiable`, `#[Fillable(['name', 'email', 'password'])]`, `#[Hidden(['password', 'remember_token'])]`, `hashed` password cast, with `role` and `status` intentionally excluded from `fillable`); confirmed `app/Models/` currently contains only `User.php`.

- [x] Created all 8 remaining Eloquent models (`Movie`, `Cinema`, `Hall`, `SeatType`, `Seat`, `Showtime`, `Booking`, `BookingSeat`) with `#[Fillable]` attributes and `casts()` on `Movie`, `SeatType`, `Showtime`, `Booking`, and `BookingSeat`; `User.php` left unchanged.

- [x] Added all 18 Eloquent model relationships (9 `HasMany` / `BelongsTo` pairs) across all 9 models (`Cinema`, `Hall`, `SeatType`, `Seat`, `Movie`, `Showtime`, `User`, `Booking`, `BookingSeat`); all 9 files passed `php -l` with no syntax errors.
- [x] Tested all 18 relationships in Laravel Tinker: all returned their expected relationship types with no relationship errors:
  1. `Cinema::halls()` ↔ `Hall::cinema()`
  2. `SeatType::seats()` ↔ `Seat::seatType()`
  3. `Hall::seats()` ↔ `Seat::hall()`
  4. `Movie::showtimes()` ↔ `Showtime::movie()`
  5. `Hall::showtimes()` ↔ `Showtime::hall()`
  6. `User::bookings()` ↔ `Booking::user()`
  7. `Showtime::bookings()` ↔ `Booking::showtime()`
  8. `Booking::bookingSeats()` ↔ `BookingSeat::booking()`
  9. `Seat::bookingSeats()` ↔ `BookingSeat::seat()`
- [x] Tested all 18 Eloquent relationships in Laravel Tinker with actual database records (both sides of all 9 relationship pairs verified successfully):
  1. `Cinema ↔ Hall`
  2. `SeatType ↔ Seat`
  3. `Hall ↔ Seat`
  4. `Hall ↔ Showtime`
  5. `Movie ↔ Showtime`
  6. `User ↔ Booking`
  7. `Showtime ↔ Booking`
  8. `Booking ↔ BookingSeat`
  9. `Seat ↔ BookingSeat`
- [x] Deleted all temporary relationship test records and verified final database state in Tinker:
  - `cinemas`: 0, `halls`: 0, `seats`: 0, `movies`: 0, `showtimes`: 0, `bookings`: 0, `booking_seats`: 0
  - `seat_types`: 3 (original seeded records preserved)
  - Super Admin (`superadmin@gmail.com`, role `super_admin`): `exists()` returned `true` (preserved).

- [x] Implemented and syntax-checked (`php -l`) all 3 database seeders (`SeatTypeSeeder`, `SuperAdminSeeder`, `DatabaseSeeder`; removed temporary Test User factory creation).
- [x] Ran `php artisan db:seed` successfully; verified seeded records in Laravel Tinker:
  - `SeatType`: `Standard` (`3.00`), `VIP` (`6.00`), `Premium` (`9.00`).
  - `User` (Super Admin): `Super Admin` (`superadmin@gmail.com`), role `super_admin`, status `active` (assigned directly outside `fillable`, using `updateOrCreate()`).
  - Password hashing verified via `Hash::check(...)` returning `true` (password not recorded in documentation for security).

- [x] Implemented core authentication locally (syntax-checked `php -l` on `AuthController.php` and `routes/web.php`):
  - `app/Http/Controllers/AuthController.php`: `showLogin()`, `showRegister()`, `login()` (validates email/password, requires `active` status, regenerates session on success, generic error on failure), `logout()` (logs out, invalidates session, regenerates CSRF token), and `register()` (validates name/unique email/min 8-char confirmed password, creates customer via `User::create()`, auto-logs in, regenerates session).
  - `routes/web.php`: `GET /login`, `POST /login`, `GET /register`, `POST /register`, `POST /logout`.
  - Blade views: `resources/views/auth/login.blade.php` and `resources/views/auth/register.blade.php`.
- [x] Verified initial authentication happy-path tests:
  - Registration page displays correctly and creates a customer record in MySQL with automatic `customer` role, `active` status, and hashed password.
  - Successful registration redirects to `/`.
  - Login with the registered customer account succeeds and redirects to `/`.
- [x] Verified additional authentication tests:
  - Duplicate email registration validation tested successfully (Laravel displays: `"The email has already been taken."`).
  - Password confirmation test completed.
  - Added a Logout `POST` form with CSRF protection (`@csrf`) to `resources/views/welcome.blade.php`.
  - Logout functionality tested successfully (redirects to homepage `/` and navigation changes back to `Log in` and `Register`).
  - Invalid registration input tests passed (via Laravel Validator matching `AuthController::register()` rules): empty fields, invalid email format, short password (7 chars), password mismatch, name > 255 chars, and duplicate email.
  - Incorrect login credentials and inactive account login rejection tests passed (via `Auth::attempt` with `DB::beginTransaction()`/`rollBack()` so no temp data remained): wrong email rejected, wrong password rejected, inactive account with right password rejected, active account allowed.

- [x] Implemented and tested role-based redirects after login (`AuthController::login()`) and added the 3 dashboard routes (`routes/web.php`):
  - `customer` → `/customer/dashboard` (`customer.dashboard`) — PASS
  - `admin` → `/admin/dashboard` (`admin.dashboard`) — PASS
  - `super_admin` → `/super-admin/dashboard` (`super_admin.dashboard`) — PASS
  - Invalid role logs user out and redirects to `/login` with an error — PASS
  - Incorrect credentials still rejected — PASS
  - Temporary test users rolled back cleanly via `DB::rollBack()`.
  - *Note:* At that step, the 3 dashboard Blade views (`customer/dashboard.blade.php`, `admin/dashboard.blade.php`, `super_admin/dashboard.blade.php`) existed as empty files; all three dashboards have since been completed below.

- [x] Switched frontend styling from Bootstrap to Tailwind CSS 4 (already installed in Laravel 13; ran `npm install` and `npm run build`; updated project documentation).
- [x] Completed **Task 1.1 — Customer Dashboard** (`resources/views/customer/dashboard.blade.php`) using Tailwind CSS 4 (`@vite`): displays title, welcome message with logged-in user's name, login confirmation, and Logout `POST` form with `@csrf`.
- [x] Completed **Admin Dashboard** (`resources/views/admin/dashboard.blade.php`) using Tailwind CSS 4 (`@vite`): displays title, welcome message with logged-in user's name, 6 management cards, and Logout `POST` form with `@csrf`.
- [x] Completed **Super Admin Dashboard** (`resources/views/super_admin/dashboard.blade.php`) using Tailwind CSS 4 (`@vite`): displays title, welcome message with logged-in user's name, all 6 Admin management cards plus **Admin Account Management**, and Logout `POST` form with `@csrf`.
- [x] Hardened authentication (`app/Http/Controllers/AuthController.php`, `routes/web.php`):
  - Login rate limiting (maximum 5 failed attempts per email/IP within 60 seconds; cleared on successful login).
  - Direct role-based redirects using `redirect()->route(...)` for `customer`, `admin`, and `super_admin`.
  - Session invalidation and CSRF token regeneration on invalid role.
  - `guest` middleware applied to `/login` and `/register` routes; `auth` middleware applied to `POST /logout`.
- [x] Implemented `app/Http/Middleware/RoleMiddleware.php` and registered the `'role'` alias in `bootstrap/app.php`:
  - Verifies an authenticated user exists, matches the required role, and has `status === 'active'`; returns HTTP `403` otherwise.
  - Dashboard routes protected with `['auth', 'role:customer']`, `['auth', 'role:admin']`, and `['auth', 'role:super_admin']`.
  - Enforces **Option A** intentionally: Super Admin has all Admin management features through the Super Admin Dashboard and must not access `/admin/dashboard` directly.
- [x] Fixed the Dashboard link in `resources/views/welcome.blade.php`:
  - Routes authenticated users to their role-specific dashboard (`customer.dashboard`, `admin.dashboard`, or `super_admin.dashboard`).
  - Restored Tailwind CSS classes and kept the Logout form protected with `POST` and `@csrf`.
  - Manually tested Customer, Admin, and Super Admin Dashboard links successfully.
- [x] Ran testing and frontend build verification (December 24, 2026):
  - Created `tests/Feature/AuthenticationTest.php` using `RefreshDatabase` and SQLite in-memory (`:memory:`).
  - Full automated test suite (`php artisan test`) passed: **4 tests passed, 5 assertions**.
  - Manual role-based access tests passed.
  - `npm run build` completed successfully (the optional `fontaine` warning is not a build failure).

### Movie Management Progress (December 25, 2026)

- [x] Reviewed the existing `movies` migration and confirmed required fields: `title`, `description`, `genre`, `duration`, `release_date`, and `poster` (optional).
- [x] Reviewed `app/Models/Movie.php` and confirmed `$fillable` fields, `release_date` date cast, and `showtimes()` `HasMany` relationship (no migration or model changes needed).
- [x] Added Movie Management resource routes in `routes/web.php` (`Route::resource('/admin/movies', MovieController::class)->except(['show'])`), protected by `['auth', 'role:admin,super_admin']`.
  - Route names do not include an `admin.` prefix (e.g., `route('movies.index')`, `route('movies.create')`, `route('movies.store')`, `route('movies.edit', $movie)`).
- [x] Created `app/Http/Controllers/Admin/MovieController.php` with:
  - `index()` — Display all movies.
  - `create()` — Display the Add Movie form.
  - `store()` — Validate movie fields and optional poster (`jpg`, `jpeg`, `png`, `webp`, max 2 MB), store poster in `storage/app/public/posters`, save to MySQL, and redirect to `movies.index` with `->with('success', 'Movie created successfully!')`.
- [x] Created the `public/storage` symbolic link using `php artisan storage:link` so uploaded posters are publicly accessible.
- [x] Created Movie Management Blade views under `resources/views/admin/movies/`:
  - `index.blade.php` — Tailwind CSS 4 Movie Management page with header, statistics cards, movie table, poster thumbnails, and success notification banner.
  - `create.blade.php` — Add Movie form with validation errors and `old()` input preservation.
  - `edit.blade.php` — Completed (see Edit Movie Progress below).
- [x] Manually tested Add Movie flow and poster display:
  - Opened Movie Management from the Admin Dashboard and navigated to Add Movie.
  - Submitted test movie **Interstellar** (`Sci-Fi`, `169` minutes, with poster); release date was intentional test data.
  - Confirmed movie saved in MySQL and poster uploaded and displayed correctly.
  - *Note:* `php artisan test` previously passed (**4 tests, 5 assertions**), though Movie Management does not yet have dedicated automated tests.

### Edit Movie Progress (December 26, 2026)

- [x] Added the `edit()` method in `app/Http/Controllers/Admin/MovieController.php` using route model binding (`Movie $movie`) to pass the selected movie to `admin.movies.edit`.
- [x] Added the `update()` method in `app/Http/Controllers/Admin/MovieController.php` with validation, optional poster replacement (`jpg`, `jpeg`, `png`, `webp`, max 2 MB), saving the new poster, deleting the old poster via `Storage::disk('public')->delete(...)` after `$movie->update($validated)`, and redirecting to `movies.index` with `'Movie updated successfully!'`.
- [x] Built `resources/views/admin/movies/edit.blade.php` with:
  - Prefilled edit form using Laravel's `old()` helper (`old('field', $movie->field)`).
  - `@csrf` and `@method('PUT')` targeting `route('movies.update', $movie)`.
  - Validation error messages (`@error(...)`).
  - Current poster display (or `"No poster uploaded."` fallback).
  - Optional poster replacement input (`accept=".jpg,.jpeg,.png,.webp"`) with format and 2 MB size guidance.
- [x] Confirmed `app/Models/Movie.php` casts `release_date` as a `date`.
- [x] Confirmed movie resource routes include `edit` and `update`.
- [x] Completed initial checks:
  - `php -l app/Http/Controllers/Admin/MovieController.php` passed.
  - `php artisan view:cache` passed.
  - `php artisan route:list --name=movies` confirmed the resource routes.
  - Movie Management page displayed the `"Movie updated successfully!"` notification.
  - MySQL Workbench displayed the movie records and poster paths.
- [x] Completed manual/verified testing for Edit Movie (December 27, 2026):
  - [x] Tested editing movie details without replacing the poster — PASS.
  - [x] Confirmed the existing poster path and file remained unchanged — PASS.
  - [x] Tested replacing a poster with a new valid image — PASS.
  - [x] Confirmed the new poster displayed correctly in Chrome (HTTP `200`) — PASS.
  - [x] Confirmed the old poster file was deleted from public storage — PASS.
  - [x] Tested validation errors for invalid poster uploads (`.txt` and `> 2 MB` PNG) — PASS.

### Delete Movie & Complete Movie Management CRUD Verification (December 27, 2026)

- [x] Implemented `destroy(Movie $movie)` in `app/Http/Controllers/Admin/MovieController.php` (committed and pushed in `2dde410`):
  - Prevents deletion when `$movie->showtimes()->exists()`, redirecting to `movies.index` with `'This movie cannot be deleted because it has existing showtimes.'`.
  - Saves `$poster = $movie->poster` before deleting the database record, then removes the poster file from the `public` disk if present.
  - Redirects to `movies.index` with `'Movie deleted successfully!'`.
- [x] Updated `resources/views/admin/movies/index.blade.php` (committed and pushed in `2dde410`):
  - Added Delete form per row using `@csrf`, `@method('DELETE')`, and JavaScript `confirm('Are you sure you want to delete this movie?')`.
  - Added dismissible error notification banner (`id="error-alert"`, `role="alert"`, `aria-live="assertive"`) displaying `session('error')`.
- [x] Verified all four Movie Management CRUD operations end-to-end:
  - Create Movie — **PASS**
  - Read Movie — **PASS**
  - Update Movie — **PASS**
  - Delete Movie — **PASS**
  - Poster upload and replacement — **PASS**
  - Invalid poster validation (`.txt`) — **PASS**
  - Oversized poster validation (`> 2 MB` PNG) — **PASS**
  - Delete confirmation (Cancel and OK in Chrome) — **PASS**
  - Deletion protection for movies with existing showtimes — **PASS**
  - Success and error notifications — **PASS**
- [x] Cleanup and safety verified:
  - All temporary test records (movies, cinema, hall, showtime) and temporary poster files (including `storage/app/temp_crud_test/`) were cleaned up in foreign-key order.
  - Existing database records were preserved identically (`users`: `4`, `movies`: `3` `[2, 4, 5]`, `cinemas`: `0`, `halls`: `0`, `seats`: `0`, `showtimes`: `0`, `bookings`: `0`, `booking_seats`: `0`).
  - Existing poster files (`3` files in `storage/app/public/posters/`) were preserved, and `storage/logs/laravel.log` gained `0` bytes.

#### Testing Limitations & Remaining Minor Items (Not Yet Completed)

- [ ] Empty-state UI (`No movies yet`) has **not** been tested yet (skipped to preserve existing movie records).
- [ ] Browser MCP file-picker uploads (`upload_file`) could **not** be automated due to workspace-root restrictions. Multipart uploads (Create poster, Replace poster, `.txt`, `> 2 MB` PNG) were instead tested through Laravel's HTTP kernel, and the resulting posters were visually verified in Chrome.
- [ ] Minor UI improvements remain:
  - Movie list table spacing/overflow when displaying longer movie titles (`resources/views/admin/movies/index.blade.php`).
  - Accessibility observation on `Current Poster` label (`No label associated with a form field` in `resources/views/admin/movies/edit.blade.php`).
  - Existing follow-up items: Super Admin dashboard Movie Management link & role-aware Back to Dashboard link, `create.blade.php` poster `accept`/help text polish, singular/plural `"1 Movies"` wording, and dedicated automated feature tests for Movie Management.

### Cinema Management Progress (December 28, 2026)

| Field | Requirement | Database type |
|---|---|---|
| `name` | Required | `VARCHAR(255)` |
| `address` | Required | `VARCHAR(255)` |
| `city` | Required | `VARCHAR(255)` |
| `phone` | Optional | `VARCHAR(255)` |
| `opening_time` | Required | `TIME` |
| `closing_time` | Required | `TIME` |
| `google_map_link` | Required | `VARCHAR(2048)` |

**Cinema Management Backend**
- [x] Cinema database migration (`2026_12_18_084014_create_cinemas_table.php`).
- [x] Add opening and closing time columns (`opening_time` `TIME`, `closing_time` `TIME`) and Google Maps URL column (`google_map_link`) via `2026_12_28_050130_add_operating_hours_and_google_map_link_to_cinemas_table.php`.
- [x] Increase Google Maps URL column length to `VARCHAR(2048)` via `2026_12_28_050931_increase_google_map_link_column_length_in_cinemas_table.php`.
- [x] Cinema model (`app/Models/Cinema.php`) with all 7 `#[Fillable]` fields and `halls()` `HasMany` relationship preserved.
- [x] `app/Http/Controllers/Admin/CinemaController.php` with full CRUD methods (`index`, `create`, `store`, `edit`, `update`, `destroy`).
- [x] Cinema CRUD routes in `routes/web.php` (`Route::resource('/admin/cinemas', CinemaController::class)->except(['show'])`).
- [x] Admin and Super Admin authorization (`['auth', 'role:admin,super_admin']`).
- [x] Cinema validation rules (`name`, `address`, `city` required `max:255`; `phone` nullable `max:255`; `opening_time` and `closing_time` required `date_format:H:i` 24-hour format; `google_map_link` required `url:http,https` `max:2048`).
- [x] Protection against deleting cinemas that have existing halls (`$cinema->halls()->exists()`).

**Cinema Management Frontend**
- [x] Cinema list page (`resources/views/admin/cinemas/index.blade.php`).
- [x] Create Cinema form (`resources/views/admin/cinemas/create.blade.php`).
- [x] Edit Cinema form (`resources/views/admin/cinemas/edit.blade.php`, formatting `opening_time`/`closing_time` as `H:i`).
- [x] Delete functionality (`@csrf`, `@method('DELETE')`).
- [x] Cinema information table (name, ID, address, city, optional phone, opening hours, Google Maps, actions).
- [x] Opening and closing time display (readable AM/PM format).
- [x] Google Maps clickable link (`target="_blank" rel="noopener noreferrer"`).
- [x] Success and error notifications (dismissible alerts).
- [x] Delete confirmation dialog (`onsubmit="return confirm(...)"`).

**Testing Results & Checks (December 28, 2026)**
- [x] Create Cinema — **PASS** (including optional empty `phone` stored as `null` and displayed as `Not provided`).
- [x] Read Cinema — **PASS**.
- [x] Update Cinema — **PASS**.
- [x] Delete Cinema — **PASS**.
- [x] Required field validation — **PASS** (`name`, `address`, `city`, `opening_time`, `closing_time`).
- [x] Google Maps URL validation — **PASS** (invalid text and non-HTTP/HTTPS `ftp://` rejected).
- [x] Role authorization — **PASS** (guest `302` → `/login`, customer HTTP `403`).
- [x] Hall deletion protection — **PASS** (`This cinema cannot be deleted because it has existing halls.`).
- [x] Temporary test data cleanup — **PASS** (`Legend Cinema` `#4` preserved; `cinemas`: `1`, `halls`: `0`; `laravel.log` `+0` bytes).
- [x] `php artisan route:list --name=cinemas` passed (6 routes).
- [x] PHP syntax checks (`php -l`) passed on `Cinema.php`, `Hall.php`, and `CinemaController.php`.
- [x] `php artisan view:cache` passed.
- [x] `php artisan test` passed (**4 tests, 5 assertions**).
- [x] Final Cinema Management code review: **PASS WITH MINOR ISSUES** (no blocking bugs).

**Optional Improvements / Minor Notes (Not Blockers)**
- [ ] Remove leading blank lines on line 1 of the two new cinema migrations and `create.blade.php` / `edit.blade.php`.
- [ ] Make **Back to Dashboard** in `admin/cinemas/index.blade.php` route by role for Super Admin (Option A) and link Cinema Management on `super_admin/dashboard.blade.php`.
- [ ] Optional stricter Google Maps domain validation and opening/closing time comparison (if overnight hours are not needed).
- [ ] Minor singular/plural wording polish (`"1 Cinemas"` / `"Showing 1 cinema branches"`), extra blank line in `Cinema::halls()`.
- [ ] Live empty-state UI check (`No cinema branches yet`, skipped to preserve `Legend Cinema`), interactive native Chrome `confirm()` dialog click check, and dedicated automated Cinema feature tests.

## Current Stage

Cinema Management CRUD Complete & Verified (December 28, 2026):
- **Completed:** Migrations, `Cinema` model, `CinemaController`, routes, authorization, Blade views (`index`, `create`, `edit`), validation, AM/PM operating hours display, secure Google Maps links, delete confirmation, hall deletion protection, and notifications. Final review: **PASS WITH MINOR ISSUES** (no blocking bugs).
- **Optional Follow-Ups:** Minor style/pluralization cleanup, Super Admin navigation links, empty-state UI check, interactive Chrome confirm click check, and dedicated automated feature tests.
- **Next Stage:** **Hall & Seat Management**.

## Pending Tasks

### Project Planning

- [x] Finalized database fields, migration constraints, status values, and booking/showtime validation rules.

### Environment Setup

- [x] Check development environment.
- [x] Set up PHP and Composer (PHP 8.5.10, Composer 2.10.3 installed).
- [x] Set up MySQL (MySQL 8.0.46 installed and running).
- [x] Configure Laravel (Laravel 13.47.0 installed, `cinebook` database created, `.env` connected to MySQL, verified empty database).
- [x] Connect the project to Google Antigravity.

### Development

- [x] Create and run the 9 database migrations (all 11 migrations `Ran`; verified in MySQL Workbench).
- [x] Create database seeders (`seat_types` starting prices `$3`, `$6`, `$9`, and initial Super Admin account).
- [x] Develop authentication (completed December 24, 2026 — core auth, hardening, all 3 dashboards, `RoleMiddleware`, welcome page Dashboard link fix, manual role-based access tests, and initial automated tests passing).
- [x] Develop movie management (completed and verified December 27, 2026 — Create, Read, Update, Delete, poster handling, validation, confirm dialog, and showtime deletion protection all passed; minor polish/limitations noted above).
  - [x] Refresh Movie Management page and test creating a movie to confirm the success notification displays correctly above the Statistics grid.
  - [x] Implement Edit Movie and Update Movie in `MovieController.php` and `edit.blade.php`.
  - [x] Add poster replacement and old-poster deletion handling in `MovieController::update()`.
  - [x] Finish verification for Edit Movie (without replacing poster, replacing poster, old poster deletion, and invalid/oversized poster validation).
  - [x] Implement Delete Movie functionality (`MovieController::destroy()`, Delete form with confirmation, error alert banner).
  - [x] Test the complete Movie Management CRUD feature and restore clean baseline.
  - [ ] Optional follow-ups (empty-state UI test, minor table spacing/overflow & `Current Poster` accessibility label polish, Super Admin navigation links, dedicated automated feature tests for Movie Management).
- [x] Develop cinema management (completed and verified December 28, 2026 — Create, Read, Update, Delete, validation, role authorization, hall deletion protection, AM/PM hours, secure Google Maps links, and notifications all passed; final review **PASS WITH MINOR ISSUES**, no blocking bugs).
  - [x] Cinema database migration.
  - [x] Add opening and closing time columns (`opening_time`, `closing_time`).
  - [x] Add Google Maps URL column (`google_map_link`).
  - [x] Increase Google Maps URL column length (`VARCHAR(2048)`).
  - [x] Update Cinema model Fillable fields.
  - [x] Update CinemaController validation and hall deletion protection.
  - [x] Configure Cinema CRUD routes (Admin and Super Admin).
  - [x] Implement Cinema Create form (`resources/views/admin/cinemas/create.blade.php`).
  - [x] Implement Cinema Edit form (`resources/views/admin/cinemas/edit.blade.php`).
  - [x] Update Cinema Index page (`resources/views/admin/cinemas/index.blade.php`) with operating hours and Google Maps link.
  - [x] Complete full Cinema CRUD testing and cleanup.
  - [ ] Optional follow-ups (minor blank-line/wording cleanup, Super Admin navigation links, live empty-state & Chrome confirm checks, automated feature tests).
- [ ] Develop hall and seat management.
- [ ] Develop showtime management.
- [ ] Develop seat selection.
- [ ] Develop ticket booking.
- [ ] Develop booking history.
- [x] Develop admin dashboard (base dashboard view completed December 24, 2026; management CRUD features pending).

### Finalization

- [ ] Test the complete application.
- [ ] Fix bugs.
- [ ] Prepare project documentation.
- [ ] Prepare final presentation.

## Development Notes

Update this file whenever a major task is completed.

Always record:

- What was completed.
- What is currently being developed.
- What needs to be done next.

Do not mark a task completed unless it has been tested or confirmed.
