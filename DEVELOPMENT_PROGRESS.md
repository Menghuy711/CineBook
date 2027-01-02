# CineBook — Development Progress

## Project Status

**Project:** CineBook — Movie Ticket Booking System

**Overall Status:** **Admin Booking Management COMPLETED & VERIFIED** (January 2, 2027) — Showtime Management, `Admin/SeatController.php` expired-pending check (`86cde61`), Customer Showtime Browsing (`/showtimes`), `Asia/Phnom_Penh` timezone, `bookings.expires_at`, Seat Selection UI/JS, `Customer\BookingController::store()`, **Demo Payment Page**, **reservation expiration handling** (`9084940`), **Demo Payment Success & Failure**, **Digital Ticket & QR Code Generation**, **Digital Ticket Scan Dialogs and My Tickets Upcoming/History** (automated + live Chrome QA passed), **Controller Folder Reorganization**, and **Admin Booking Management** (List, Details, **Ticket Collection** column, **Cancel Booking** with transaction/`lockForUpdate()`, collected-ticket guard, seat release, QA layout fixes, and 11 feature tests) are complete and verified. Latest automated tests: **`php artisan test`: 123 passed, 691 assertions, 0 failures**. **Next Stage: Super Admin Account Management** (followed by **Final UI Redesign**).

**Development Approach:** Build and verify all **backend** logic first using simple functional UI for testing; full frontend/UI design will be done after all backend features are complete.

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

### Hall Management Progress (December 28, 2026)

| Field | Requirement | Database type |
|---|---|---|
| `cinema_id` | Required (`exists:cinemas,id`) | `BIGINT UNSIGNED` (FK → `cinemas.id`) |
| `name` | Required | `VARCHAR(255)` |
| `screening_format` | Required (`2D`, `3D`, `4DX`, `ScreenX`, `IMAX`) | `VARCHAR(255)` |

**Hall Management Backend**
- [x] Hall database migration (`2026_12_18_084700_create_halls_table.php`) with required `cinema_id` foreign key and no `cascadeOnDelete`.
- [x] Related constraints confirmed: `seats` (`hall_id` FK without `cascadeOnDelete`, composite unique `['hall_id', 'seat_row', 'seat_number']`) and `showtimes` (`hall_id` FK without `cascadeOnDelete`).
- [x] Hall model (`app/Models/Hall.php`) with `#[Fillable(['cinema_id', 'name', 'screening_format'])]` and relationships (`cinema()` `BelongsTo`, `seats()` `HasMany`, `showtimes()` `HasMany`).
- [x] `app/Http/Controllers/Admin/HallController.php` with full CRUD methods (`index`, `create`, `store`, `edit`, `update`, `destroy`), eager-loading `cinema` in `index()`, and validation rules restricting `screening_format` to `2D,3D,4DX,ScreenX,IMAX`.
- [x] Deletion protection for halls with existing seats (`This hall cannot be deleted because it has existing seats.`) and existing showtimes (`This hall cannot be deleted because it has existing showtimes.`).
- [x] **Security fix applied during final review (`routes/web.php`):** `Route::resource('/admin/halls', HallController::class)->except(['show'])` was initially registered outside the `['auth', 'role:admin,super_admin']` middleware group; moved inside the group so all 6 routes now enforce `web`, `auth`, and `role:admin,super_admin`.

**Hall Management Frontend**
- [x] Hall list page (`resources/views/admin/halls/index.blade.php`) with Tailwind CSS 4, dismissible success/error notifications, cinema name display, screening format badge, Edit/Delete actions with JS `confirm()`, and empty state.
- [x] Create Hall form (`resources/views/admin/halls/create.blade.php`) with Tailwind CSS 4, cinema dropdown (`Name - City`), screening format dropdown (`2D`, `3D`, `4DX`, `ScreenX`, `IMAX`), `old()` input preservation, and `@error` messages.
- [x] Edit Hall form (`resources/views/admin/halls/edit.blade.php`) with Tailwind CSS 4, `@method('PUT')`, prefilled `old('field', $hall->field)` values, and `@error` messages.
- [x] Admin Dashboard Hall Management card (`resources/views/admin/dashboard.blade.php`) linked to `route('halls.index')`.
- [x] No Bootstrap code or unnecessary features introduced.

**Testing Results & Checks (December 28, 2026)**
- [x] `php -l` passed on `HallController.php`, `Hall.php`, `Cinema.php`, `routes/web.php`, and `tests/Feature/HallManagementTest.php`.
- [x] `php artisan route:list --name=halls -v` passed (all 6 routes registered with `web`, `auth`, and `role:admin,super_admin` after fix).
- [x] `php artisan view:cache` passed (`Blade templates cached successfully.`).
- [x] Automated feature tests added in `tests/Feature/HallManagementTest.php` (runs on SQLite in-memory `:memory:`; does **not** touch MySQL or existing user data).
- [x] `php artisan test` passed (**12 tests passed, 85 assertions**):
  - Guest redirected to `/login` on all 6 Hall routes — **PASS**.
  - Customer receives HTTP `403` on all 6 Hall routes — **PASS**.
  - Inactive Admin receives HTTP `403` — **PASS**.
  - Super Admin can access Hall Management (including empty state UI `"No cinema halls yet"`) — **PASS**.
  - Create, Read, Update, Delete Hall — **PASS**.
  - Validation rejects missing/invalid fields, invalid `cinema_id`, oversized `name`, and unsupported `screening_format`; allows all 5 supported formats (`2D`, `3D`, `4DX`, `ScreenX`, `IMAX`) — **PASS**.
  - Deletion protection when seats exist — **PASS** (verified in SQLite in-memory feature test).
  - Deletion protection when showtimes exist — **PASS** (verified in SQLite in-memory feature test).

**Limitations / Remaining Minor Items (Not Blockers)**
- [ ] Live browser/MySQL verification of Hall Management (visual layout, native Chrome `confirm()` dialog click, and MySQL-backed seat/showtime deletion protection) was not executed during this automated review to avoid modifying existing MySQL data.
- [ ] `resources/views/super_admin/dashboard.blade.php` still has a static **Hall Management** `<div>` (not linked to `route('halls.index')`), same as Movie and Cinema cards.
- [ ] **Back to Dashboard** in `resources/views/admin/halls/index.blade.php` links only to `route('admin.dashboard')`, which returns HTTP `403` for `super_admin` under Option A.
- [ ] Minor polish: singular/plural wording (`"1 Halls"` / `"Showing 1 cinema halls"`), leading blank lines on line 1 of `create.blade.php` and `edit.blade.php`, extra blank line in `Cinema::halls()`, missing trailing newline in `index.blade.php`, and optional shared validation helper / `FormRequest` for `store()` and `update()`.

### Navigation & Super Admin Dashboard Improvements (December 28, 2026)

- [x] **Role-aware "Back to Dashboard" links** updated across all three completed management index pages (verified in the actual Blade files):
  - `resources/views/admin/movies/index.blade.php`
  - `resources/views/admin/cinemas/index.blade.php`
  - `resources/views/admin/halls/index.blade.php`
  - Each link checks `auth()->user()->role === 'super_admin' ? route('super_admin.dashboard') : route('admin.dashboard')`, keeping **Option A** intact so Super Admin returns to `super_admin.dashboard` and Admin returns to `admin.dashboard`.
- [x] **Super Admin Dashboard UI & Navigation** updated in `resources/views/super_admin/dashboard.blade.php` (verified in the actual Blade file):
  - Styled with Tailwind CSS 4 cards matching `resources/views/admin/dashboard.blade.php` (`rounded-xl` cards, indigo icon boxes, hover lift/shadow/border transitions, and arrow labels).
  - Completed management sections are linked: **Movie Management** (`route('movies.index')`), **Cinema Management** (`route('cinemas.index')`), and **Hall Management** (`route('halls.index')`).
  - Upcoming sections (**Seat Management**, **Showtime Management**, **Booking Management**, and **Admin Account Management**) remain unlinked styled placeholder cards (`<div>`).
  - `POST` Logout form with `@csrf` preserved.
- [x] **Verification:** All four Blade files inspected directly in this documentation review; navigation behavior confirmed by the developer. *(No application code was modified and no automated test suite or live browser test was re-run in this documentation-only update.)*
- *Note:* Earlier optional follow-up notes mentioning static Super Admin dashboard cards and `admin.dashboard`-only Back to Dashboard links in Movies, Cinemas, and Halls are now resolved by these changes.

### Hall-Level Seat Type Implementation & Verification (December 29, 2026)

- [x] **Hall-level seat-type business rules implemented:**
  - Each hall has **exactly one** seat type (`Standard`, `VIP`, or `Premium`), selected when creating or editing the hall.
  - Every seat in a hall inherits the hall's assigned seat type; admin cannot assign a different seat type to an individual seat.
  - All seats in the same hall share the same base ticket price (`Standard`: `$3`, `VIP`: `$6`, `Premium`: `$9`; the flat `$1` weekend surcharge remains a future booking-calculation rule).
  - Intended capacity hierarchy (guideline, not hardcoded validation and no fixed seat counts): `Standard` > `VIP` > `Premium`.
- [x] **Database migration created and executed:** `database/migrations/2026_12_29_050044_add_seat_type_id_to_halls_table.php` adds `halls.seat_type_id` as a required foreign key referencing `seat_types.id` with no cascade deletion (`no action / no action`).
- [x] **Models updated & verified:**
  - `app/Models/Hall.php`: added `seat_type_id` to `#[Fillable]` and added `seatType(): BelongsTo`; existing `cinema()`, `seats()`, and `showtimes()` relationships remain intact.
  - `app/Models/SeatType.php`: added `halls(): HasMany`; existing `seats(): HasMany` relationship and `base_price` `decimal:2` cast remain intact.
  - `app/Models/Seat.php`: existing fields and relationships (`hall()`, `seatType()`, `bookingSeats()`) remain intact; `#[Fillable]` includes `hall_id`, `seat_type_id`, `seat_row`, `seat_number`, and `status`.
- [x] **Hall Management controller & Blade views updated:**
  - `app/Http/Controllers/Admin/HallController.php`: `index()` eager-loads `cinema` and `seatType`; `create()` and `edit()` load seat types ordered by `base_price` (`Standard — $3.00`, `VIP — $6.00`, `Premium — $9.00`); `store()` and `update()` validate `seat_type_id` (`['required', 'exists:seat_types,id']`); `update()` prevents changing a hall's seat type when `$hall->seats()->exists()`; existing deletion protection for halls containing seats or showtimes remains intact.
  - `resources/views/admin/halls/create.blade.php`: Seat Type dropdown added.
  - `resources/views/admin/halls/edit.blade.php`: Seat Type dropdown added with the current value selected (`old('seat_type_id', $hall->seat_type_id)`).
  - `resources/views/admin/halls/index.blade.php`: displays the assigned seat type name and formatted base price.
- [x] **Testing and verification passed (December 29, 2026):**
  - PHP syntax checks (`php -l`) passed on migration, `Hall.php`, `SeatType.php`, and `HallController.php`.
  - Blade view cache (`php artisan view:cache`) passed.
  - Hall Management browser verification passed for Create and Edit pages, including seat type dropdown ordering (`Standard — $3.00`, `VIP — $6.00`, `Premium — $9.00`).
  - `HallManagementTest` passed: **8 tests, 96 assertions**.
  - Full test suite (`php artisan test`) passed: **12 tests, 101 assertions**.
- *Note on test coverage:* In `tests/Feature/HallManagementTest.php`, the previous `test_hall_cannot_be_deleted_when_seats_exist` method was replaced by `test_hall_seat_type_cannot_be_changed_when_seats_exist` (the `// ----- PREVENT DELETION WHEN SEATS EXIST -----` comment remains above it). `HallController::destroy()` still retains the seat-deletion check in code, so restoring a dedicated test for seat-deletion protection is a minor optional follow-up. *(Resolved later on December 29, 2026 — see final verification update below.)*

### Hall Management Final Verification Update (December 29, 2026)

- [x] **Hall Management is complete and verified:**
  - Hall-level seat type selection is implemented.
  - A hall's seat type cannot be changed when seats already exist.
  - A hall cannot be deleted when it has existing seats.
  - A hall cannot be deleted when it has existing showtimes.
- [x] **Restored missing automated test:** `test_hall_cannot_be_deleted_when_seats_exist()` restored in `tests/Feature/HallManagementTest.php`.
- [x] **Latest automated test results (December 29, 2026):**
  - `HallManagementTest.php`: **9 tests passed, 100 assertions**.
  - Complete test suite: **13 tests passed, 105 assertions, 0 failures**.

### Seat Management Complete & Verified (December 29, 2026)

- **Status:** **COMPLETED** — All implemented features, manual QA testing, Bug #1–#11 fixes, automated tests, and live Chrome checks verified.
- [x] `seats.status` migration added and run (`database/migrations/2026_12_29_042309_add_status_to_seats_table.php`, default `'active'`); `Seat` model includes `status` in `#[Fillable]`.
- [x] Resource routes registered inside the protected `['auth', 'role:admin,super_admin']` middleware group in `routes/web.php`: `Route::resource('/admin/seats', SeatController::class)->except(['show']);` (group comment updated to include Seat Management).
- [x] `app/Http/Controllers/Admin/SeatController.php` completed with all 6 methods:
  - `index()` — Loads halls with `cinema`, `seatType`, and `withCount` (`seats_count`, `active_seats_count`, `inactive_seats_count`); selects hall from `?hall_id=` (defaulting to the first hall with seats); loads that hall's seats with `withExists('bookingSeats')`, grouped by `seat_row` and sorted numerically by `seat_number`; reads allow-listed `view` (`map`/`list`) and `status_filter` (`all`/`active`/`inactive`).
  - `create()` — Loads only halls with zero seats (`whereDoesntHave('seats')`) and supports optional `?hall_id=` preselection.
  - `store()` — Validates `hall_id`, `rows` (`1–26`), and `seats_per_row` (`1–100`); locks hall inside `DB::transaction()` with `lockForUpdate()`; blocks halls that already have seats; generates `A1`, `A2`, ..., `B1`, etc. with server-derived `seat_type_id` from `$hall->seat_type_id` and hardcoded `status = 'active'`.
  - `edit()` / `update()` — Allows updating `status` only (`in:active,inactive`), locks seat inside `DB::transaction()` with `lockForUpdate()`, blocks deactivating seats with upcoming `pending`/`confirmed` bookings for scheduled future showtimes (`ValidationException` on `status`), and redirects safely via `indexRedirectParams()`.
  - `destroy()` — Blocks deletion when `$seat->bookingSeats()->exists()` and redirects safely via `indexRedirectParams()` with success/error flash messages.
- [x] **Hall concurrency guard (local working tree, excluded from Seat Management commit):** `HallController::update()` also locks the hall inside `DB::transaction()` with `lockForUpdate()` when checking seats before allowing `seat_type_id` changes (kept unstaged per commit scope).
- [x] **Dashboards:** Both `resources/views/admin/dashboard.blade.php` and `resources/views/super_admin/dashboard.blade.php` link **Seat Management** to `route('seats.index')` with matching subtitle `"Generate, edit, and manage cinema hall seats."`; role-aware **Back to Dashboard** preserves Option A.
- [x] **Seat Management Tailwind CSS 4 Blade views (`resources/views/admin/seats/`):**
  - `index.blade.php` — Dark gradient hero header, dismissible `session('success')` / `session('error')` / `$errors` validation alerts, 3 stat cards, hall selector cards, column-aligned **visual cinema seat map** (curved `SCREEN`, armchair SVG seats, left/right row letters, legend, responsive mobile spacing), **Selected Seat Inspector** (1-click Active/Inactive toggle, edit link, booking-history delete guard), and **List View** with `All`/`Active`/`Inactive` filter pills, URL/filter state sync, and filtered footer count.
  - `create.blade.php` — Hall preselection via `?hall_id=`, inherited seat type/price display, `max="100"` HTML validation on `seats_per_row`, disabled `Generate Seats` button when no empty halls exist, and client-side **Live Layout Preview** (capped at 25 seats/row in preview).
  - `edit.blade.php` — Seat label badge, visually muted disabled inherited fields (`bg-slate-100`, `cursor-not-allowed`), `Seat Status` select, and Back/Cancel links returning to the hall map.
- [x] **QA Bug Fixes Completed (Bugs #1–#11, December 29, 2026):**
  - **Bug #1:** Added dismissible `@if ($errors->any())` validation alert (`id="validation-error-alert"`) with deduplicated messages on `admin/seats/index.blade.php` so upcoming-booking deactivation errors are visible.
  - **Bug #2:** Added `max="100"` HTML attribute on `#seats_per_row` in `admin/seats/create.blade.php` to match backend `max:100`.
  - **Bug #3:** Aligned seat map rows by column number (`1..$maxSeatNumber`) with `h-10 w-10 shrink-0` spacers for missing seats so Row `A` (`A2–A5`) aligns with Rows `B` and `C` (`1–5`).
  - **Bug #4:** Disabled the List View `Delete` button (`type="button"`, `disabled`, tooltip, no `DELETE` form) when `$seat->booking_seats_exists` is true, reusing `withExists('bookingSeats')` with zero extra queries.
  - **Bug #5:** Preserved validated `view` (`map`/`list`) and `status_filter` (`all`/`active`/`inactive`) via `SeatController::indexRedirectParams()`, hidden form inputs, server-rendered initial tab/filter, and `history.replaceState` URL sync (safe allow-list; never redirects to arbitrary URLs).
  - **Bug #6:** Tightened mobile (`< 640px`) padding/gaps in `admin/seats/index.blade.php` (`p-4 sm:p-6`, `p-4 sm:p-8`, `gap-1.5 sm:gap-3`, `w-4 sm:w-6`, `gap-1 sm:gap-2`) so both left and right row labels fit cleanly at `390×844` while keeping `40px × 40px` seat buttons and original `sm:` desktop spacing.
  - **Bug #7:** Disabled `Generate Seats` submit button (`disabled`, muted slate styling, `aria-describedby="no-empty-halls-help"`) when `$halls->isEmpty()`.
  - **Bug #8:** Updated List View workspace footer (`#workspace-footer-count`) to show filtered counts (e.g., `Showing Hall 01 - Standard · 0 of 14 seats (inactive)`) in both Blade and JS with zero extra queries.
  - **Bug #9:** Fixed single-row Inspector range label to render `A (1)` instead of `A–A (1)` while preserving `A–C (3)` for multiple rows.
  - **Bug #10:** Darkened Inspector `Mark as Inactive` button from `bg-amber-600` (`#e17100`, **`3.19:1`** vs white — failed AA) to `bg-amber-700 hover:bg-amber-800` (`#bb4d00`, **`5.05:1`** vs white — passes WCAG AA; hover `#973c00` = `7.13:1`).
  - **Bug #11:** Standardized seat-type/price separator to em dash (`—`, e.g., `Standard — $3.00`) across Seat Management views; strengthened disabled input styling on `admin/seats/edit.blade.php`; matched Super Admin Dashboard Seat Management subtitle to Admin Dashboard; updated `routes/web.php` group comment to include Seat Management; fixed singular/plural Hall count wording in `admin/halls/index.blade.php` (`1 Hall`, `Showing 1 cinema hall`).
- [x] **Final Verification Results (December 29, 2026):**
  - `php -l` passed on `routes/web.php`, `tests/Feature/SeatManagementTest.php`, and `app/Http/Controllers/Admin/SeatController.php`.
  - `npm run build` passed (`59 ms`, `app-DjTUbyg8.css`).
  - `php artisan view:cache` passed (`Blade templates cached successfully.`).
  - `php artisan test` passed: **36 passed, 208 assertions, 0 failures** (`280 ms`, covering auth, Hall Management, and comprehensive Seat Management tests in `tests/Feature/SeatManagementTest.php`).
  - Live Chrome checks passed with `0` console errors: Admin & Super Admin navigation (Option A), seat generation & inheritance & cleanup (`QA Temp Hall` `#7`, temp seats `#1217`–`#1222`), duplicate-prevention UI/GET, `Seat A2` (`#1203`) status toggling + baseline restoration, List View filters & footer counts, URL/reload state persistence, mobile (`390×844`) / tablet (`768×1024`) / desktop (`1280×800`) layout alignment, disabled Edit fields, disabled empty-hall `Generate Seats` button, burnt-amber button contrast, and singular Hall wording. Original MySQL baseline preserved (`Hall 01 - Standard` `#6`, 14 `Active` seats `#1203`–`#1216`).
- **Live Browser Checks Not Performed (verified via automated SQLite tests instead, to avoid modifying MySQL data):**
  - Visual Chrome check of a **booked** seat's disabled `Delete` button (`Hall 01` has 0 bookings).
  - Live Chrome trigger of the upcoming-booking deactivation validation banner on `/admin/seats` (no bookings in MySQL).
  - Live Chrome write submission of List View status toggle and seat deletion after Bug #5 (no unapproved DB writes during Bug #5 check).
  - Live Chrome visual check of a single-row hall (`A (1)`) or a separate all-complete-rows hall (Rows `B` and `C` are complete).
  - Raw tampered duplicate `POST /admin/seats` bypass from browser DevTools.
- **Agreed Seat Generation Rules (preserved):**
  1. Admin selects an existing hall.
  2. Admin enters the number of rows.
  3. Admin enters the number of seats per row.
  4. Seat labels are generated automatically (`A1`, `A2`, `A3`, `B1`, `B2`, `B3`, etc.).
  5. Every generated seat inherits `seat_type_id` from its selected hall.
  6. Every generated seat starts with `active` status.
  7. An admin can generate seats only if the selected hall currently has zero seats.
  8. Admin cannot individually change a seat's type or price.
  9. Admin can edit seat status between Active and Inactive.
  10. Seats with booking history must be protected from deletion.
  *(No fixed seat capacities for `Standard`, `VIP`, or `Premium` halls — the admin determines actual capacity.)*

### Showtime Scheduling Rule Decision Confirmed (December 30, 2026)

- [x] **Confirmed scheduling rule (decision only — implementation is not yet complete):**
  - CineBook will use a **fixed 15-minute cleaning interval** between movies scheduled in the same cinema hall.
  - Next available screening time: `Movie end time + 15 minutes` (example: Movie A starts at `10:00 AM`, duration `120` minutes, ends at `12:00 PM` → Movie B cannot start at `12:10 PM`, can start at `12:15 PM`, and can also start at `12:30 PM`).
  - Future Showtime Management validation must: calculate end time from start time and duration, add the fixed 15-minute cleaning interval, prevent scheduling conflicts in the same hall on the same date, allow simultaneous showtimes in different halls, ignore cancelled showtimes, apply the same rule on both create and update, and respect the cleaning interval between consecutive movies.
  - The 15-minute interval is fixed for the first version (no admin setting or configuration page).
  - **Status:** Historical decision entry (at the time of this decision, code had not been started yet; **superseded** — Showtime Management is now implemented and verified below).

### Showtime Management Complete & Verified (December 30, 2026)

- **Status:** **COMPLETED & VERIFIED** — Core functionality, all six UI improvements, automated tests, and final live visual browser QA are complete.
- **Implemented functionality:**
  - [x] Admin and Super Admin can view showtimes (`route('showtimes.index')`, protected by `['auth', 'role:admin,super_admin']`).
  - [x] Create, edit, and delete showtimes (`ShowtimeController`: `index`, `create`, `store`, `edit`, `update`, `destroy`) with Tailwind CSS 4 Blade views under `resources/views/admin/showtimes/`.
  - [x] Movie and hall selection (`movies` ordered by title with duration; `halls` eager-loaded with `cinema` and screening format).
  - [x] Cinema and hall information displayed on the Showtime List page (plus movie duration, date, start time, calculated end time, `+1 day` indicator for midnight rollover, status badge, and role-aware **Back to Dashboard** link).
  - [x] Showtime statuses: `scheduled` (forced on create; form tampering ignored) and `cancelled`.
  - [x] **Fixed 15-minute cleaning interval** between movies scheduled in the same cinema hall (`Movie end time + 15 minutes`; no admin configuration setting in v1).
  - [x] Same-hall scheduling conflict prevention inside `DB::transaction()` with `lockForUpdate()` (ascending hall ID lock ordering on `update()`).
  - [x] Different halls can have simultaneous / overlapping showtimes.
  - [x] Cancelled showtimes do not block new schedules.
  - [x] Midnight scheduling conflict detection across dates in **both directions** using cross-database `whereDate()` filters (`subDay()` to `addDay()`) compatible with both MySQL and SQLite.
  - [x] Strict `show_date` validation (`date_format:Y-m-d`) in both `store()` and `update()` so crafted invalid dates like `2027-01-10 14:30` return validation errors (preserving `old()` values) instead of HTTP `500`.
  - [x] Booked showtimes cannot be rescheduled (`movie_id`, `hall_id`, `show_date`, and `start_time` locked when bookings exist).
  - [x] Booked showtimes are **cancelled** instead of permanently deleted, preserving booking history; unbooked showtimes are permanently deleted.
  - [x] Removed N+1 booking queries on the Showtime List page using `->withExists('bookings')` and `$showtime->bookings_exists`.
  - [x] Clear action states & messages: **Delete** (no bookings), **Cancel** (booked & still `scheduled`), non-interactive **Cancelled** label (already cancelled with bookings), matching confirmation dialogs, and distinct success/error flash messages.
  - [x] Super Admin Dashboard (`resources/views/super_admin/dashboard.blade.php`) includes a linked **Showtime Management** card pointing to `route('showtimes.index')` (matching the existing Admin Dashboard link).
- **Six UI improvements completed (December 30, 2026):**
  1. [x] Mobile and tablet horizontal scrolling hint on `resources/views/admin/showtimes/index.blade.php` (`lg:hidden`, hidden on desktop).
  2. [x] Improved Movie and Hall `<select>` dropdown arrow spacing on `create.blade.php` and `edit.blade.php` (`appearance-none pr-10` with custom right-padded chevron SVG).
  3. [x] Correct singular/plural Showtime wording using `Str::plural()` (`0 Showtimes`, `1 Showtime`, `2 Showtimes`, `Showing 1 showtime`).
  4. [x] Informational warnings for booked (`Existing Bookings Found` via `$showtime->loadExists('bookings')`) and cancelled (`Showtime Cancelled`) showtimes on `edit.blade.php`.
  5. [x] Accessible, dismissible validation error notification on `index.blade.php` (`id="validation-error-alert"`, `role="alert"`, `aria-live="assertive"`, keyboard-accessible `type="button"` dismiss button).
  6. [x] Distinct Showtime Management dashboard icon (`🕒`) on `resources/views/admin/dashboard.blade.php` (keeping `🎬` for Movie Management; Super Admin Dashboard already uses `🕒`).
- **Verification results (automated SQLite vs. live MySQL clearly separated):**
  - **Automated test suite (SQLite `:memory:`):**
    - Showtime feature tests (`tests/Feature/ShowtimeManagementTest.php`): **17 passed, 152 assertions, 0 failed, 0 skipped**, covering guest/customer/inactive-admin access control, Admin & Super Admin access and dashboard link, valid create, status-tampering protection, overlap rejection, 15-minute interval enforcement & exact boundary, simultaneous different-hall showtimes, cancelled non-blocking, bidirectional midnight conflicts, strict `Y-m-d` date validation, update conflict & self-exclusion, booked-showtime reschedule protection, unbooked delete vs. booked cancel preserving history, already-cancelled re-cancel error, no N+1 booking queries (`1` query touching `bookings` via `withExists` subquery; `0` standalone `bookings` queries), singular/plural wording, horizontal scroll hint, dismissible validation alert, booked/cancelled edit warnings, custom select classes, and Admin Dashboard `🕒` / `🎬` icons.
    - Full test suite (`php artisan test`): **53 passed, 360 assertions, 0 failures, 0 skipped**.
  - **Build, syntax & route checks:**
    - PHP syntax checks (`php -l`) passed on `ShowtimeController.php`, `Showtime.php`, `Movie.php`, `Hall.php`, `routes/web.php`, and `ShowtimeManagementTest.php`.
    - Route verification (`php artisan route:list --name=showtimes -v`) passed — all 6 routes protected by `web`, `auth`, `role:admin,super_admin`.
    - Blade view cache (`php artisan view:cache`) passed.
    - Frontend build (`npm run build`) passed (`app-DkrkYQdk.css`; optional `fontaine` warning only).
  - **Live MySQL browser verification (Chrome):**
    - Functional QA verified Create, 15-minute interval conflicts, exact midnight boundary (`#13`, `#14`), reverse midnight detection with `whereDate()` on real MySQL, simultaneous different halls (`#15`, `#16`), same-hall conflict rejection, Edit self-exclusion (`#14`), Delete confirmation Cancel/OK with distinct `"Showtime deleted successfully!"` message, and dashboard round-trip navigation.
    - Final visual UI QA verified (`0` console errors, `0` unexpected HTTP `4xx`/`5xx` responses):
      - Admin dashboard icon (`🕒` vs `🎬`) and navigation — **PASS**.
      - Desktop (`1440×900`) horizontal scroll hint hidden — **PASS**.
      - Tablet (`768×1024`) horizontal scroll hint visible — **PASS**.
      - Mobile (`390×844`) horizontal scroll hint visible — **PASS**.
      - Create/edit select dropdown arrow spacing (`1440×900`, plus Create at `390×844`) — **PASS**.
      - Normal unbooked edit page warning behavior (`#4`, no warnings shown) — **PASS**.
      - Plural wording for two showtimes (`2 Showtimes` / `Showing 2 showtimes`) — **PASS**.
    - **Database safety confirmed:** All temporary test records (`#7`–`#12` in initial QA and `#13`–`#16` in post-fix QA) were safely removed. Original **Showtimes #4 and #5** remain untouched (`Total: 2`, `Scheduled: 2`, `Cancelled: 0`), existing bookings and booking-seat records were untouched, and no destructive database operations were performed.
    - *Verified through automated SQLite tests only (not manually in live Chrome):* singular wording for zero and one showtime, validation alert dismissal, booked-showtime edit warning, cancelled-showtime edit warning, longest dropdown option on mobile, cancelling/editing showtimes with existing bookings, cancelled showtimes not blocking new schedules, Super Admin live dashboard click, live post-fix Edit conflict check, and crafted non-UI `show_date` requests.
- **Other optional / out-of-scope follow-ups (not blockers):**
  - Editing a movie's `duration` in `MovieController::update()` does not yet re-check existing showtime conflicts.
  - The `±1 day` lookup window assumes movies are shorter than 24 hours (`1440` minutes).
  - No past-date or cinema operating-hours enforcement is implemented yet.

### Booking Reservation & Expiration Design Approved (December 30, 2026)

- **Status:** **APPROVED DESIGN DECISION (DECEMBER 30, 2026)** — Partially implemented on December 31, 2026 (see *Seat Selection & Booking Foundation Progress* below). Demo payment, countdown, and expiration processing are **not yet implemented**.
- [x] **Approved booking and payment status mapping** (`failed` is a **payment status**, not a booking status):

  | Situation | `booking_status` | `payment_status` | Seat availability |
  |---|---|---|---|
  | Customer creates a temporary reservation | `pending` | `pending` | Held for 10 minutes (only while `expires_at` has not passed) |
  | Demo payment succeeds | `confirmed` | `paid` | Held (confirmed booking) |
  | 10-minute reservation expires without payment | `expired` | `pending` | Released |
  | Demo payment fails | `cancelled` | `failed` | Released |

- [x] **Approved temporary seat reservation rules:**
  - Creating a temporary reservation (`booking_status = pending`, `payment_status = pending`) reserves selected seats for **10 minutes**, stored in `bookings.expires_at` (migration `2026_12_31_063931_add_expires_at_to_bookings_table.php` added and run on December 31, 2026).
  - Laravel backend expiration checks are authoritative; the browser countdown/clock must never be trusted as the source of truth or allow extending a reservation.
  - Only unexpired `pending` bookings and `confirmed` bookings block seat availability; `expired` reservations (`booking_status = expired`, `payment_status = pending`) and `cancelled` bookings (including failed demo payments where `booking_status = cancelled` and `payment_status = failed`) release their seats.
  - Database transactions and row locking must prevent double booking.
  - Ticket prices must be calculated on the server using the seat's assigned seat type and any applicable weekend surcharge.
  - Historical `bookings` and `booking_seats` records must be preserved when a booking expires or is cancelled (never deleted).
- [x] **Approved countdown & expiration UX:**
  - Show a 10-minute countdown on the booking/payment page; stop the countdown and set `booking_status = confirmed` / `payment_status = paid` when demo payment succeeds before expiration.
  - On failed demo payment: set `booking_status = cancelled` and `payment_status = failed`, release seats, and preserve history.
  - On expiration: update `booking_status` to `expired` (`payment_status` remains `pending`), release seats, display the approved expiration dialog message (*"Your 10-minute reservation has expired because payment was not completed in time. Your selected seats have been released and are now available for other customers."*), show a **Back to Seat Selection** button, auto-redirect to the same showtime's seat-selection page after **5 seconds**, and allow immediate return via the button.
- [ ] **Implementation in progress (updated December 31, 2026):** `expires_at` migration, `Booking` model update, `BookingController` (`selectSeats()` / `store()`), Customer Showtime Browsing, Seat Selection UI/JS, and `Asia/Phnom_Penh` timezone are implemented locally (uncommitted). Demo payment, countdown, expiration handling, receipts, and automated booking tests are still pending.

### Seat Selection & Booking Foundation Progress (December 31, 2026)

**Status:** **In Progress (Backend-first foundation — uncommitted in working tree)**

#### Completed & Tested
- [x] **Timezone Configuration (`config/app.php`):**
  - Changed `'timezone'` from `'UTC'` to `'Asia/Phnom_Penh'` (UTC+7).
  - Ran `php artisan config:clear` (`Configuration cache cleared successfully.`).
  - Verified in Tinker: `config('app.timezone')` → `'Asia/Phnom_Penh'`, `now()->format('Y-m-d H:i:s T')` → `2026-12-31 15:01:15 +07` (`+07:00`).
  - Reloaded `http://127.0.0.1:8000/showtimes` in Chrome: HTTP `200`, zero errors.
- [x] **Booking `expires_at` Database & Model Foundation:**
  - Migration `database/migrations/2026_12_31_063931_add_expires_at_to_bookings_table.php` adds nullable `timestamp('expires_at')->nullable()->after('payment_method')` (confirmed **Ran** in batch `[6]`; verified via MySQL `DESCRIBE bookings`).
  - `app/Models/Booking.php`: added `'expires_at'` to `#[Fillable]` and cast `'expires_at' => 'datetime'`; preserved `total_amount` (`decimal:2`), `user()`, `showtime()`, and `bookingSeats()`.
- [x] **Customer Showtime Browsing (`/showtimes`):**
  - Created `app/Http/Controllers/Customer/ShowtimeController.php` (aliased as `CustomerShowtimeController` in `routes/web.php` to avoid conflicting with `Admin\ShowtimeController`).
  - Added `GET /showtimes` (`customer.showtimes.index`) inside `['auth', 'role:customer']`.
  - Created `resources/views/layouts/app.blade.php` and `resources/views/customer/showtimes/index.blade.php` (displays movie title, genre, cinema name, hall name, formatted date, formatted start time, and `Select Seats` link).
  - Connected the **Browse Showtimes** button on `resources/views/customer/dashboard.blade.php`.
  - Verified in Chrome: Dashboard → `/showtimes` (HTTP `200`), past showtimes `#4` and `#5` (`2026-12-30`) excluded, upcoming showtime `#17` (`01 Jan 2027`, `02:00 PM`) displayed with `Select Seats` → `/showtimes/17/seats`, zero console or `4xx`/`5xx` errors.
- [x] **Customer Seat Selection Page & JavaScript:**
  - Routes `GET /showtimes/{showtime}/seats` (`bookings.seats`) and `POST /showtimes/{showtime}/bookings` (`bookings.store`) registered inside `['auth', 'role:customer']`.
  - Created `resources/views/customer/bookings/seats.blade.php` (simple test UI: showtime summary, `@csrf`, seat map, legend, booking summary, disabled `Continue to Payment` button when zero seats selected).
  - Updated `resources/js/app.js` (seat click toggle, selected count, selected seat list, dynamic total price, `selected_seats[]` hidden inputs, zero-seat submit guard, safe early return on other pages).
  - Verified in Chrome (read-only — no form submitted): initial state, selecting `A2`/`A3` (`2`, `A2 (Standard), A3 (Standard)`, `$6.00`, button enabled), deselecting `A2` while hovered (distinct lighter gray hover vs blue selected `A3`), full reset on deselecting `A3`, mobile layout (`390×844`), zero console or `4xx`/`5xx` errors.
- [x] **Checks Passed (December 31, 2026):**
  - `php -l` passed on `Booking.php`, `BookingController.php`, `Customer/ShowtimeController.php`, `2026_12_31_063931_add_expires_at_to_bookings_table.php`, `routes/web.php`, and `config/app.php`.
  - `php artisan route:list` confirmed all 45 routes and `role:customer` / `role:admin` / `role:super_admin` protections.
  - `php artisan view:cache` passed.
  - `php artisan test` passed: **53 passed, 360 assertions, 0 failures** (existing auth, Hall, Seat, and Showtime tests).
  - `npm run build` passed (`68 ms`; optional `fontaine` warning only).

#### Bugs Discovered & Fixed (December 31, 2026)
1. **Weekend surcharge missing in Seat Selection UI** (`BookingController.php`, `seats.blade.php`): `selectSeats()` now passes `$isWeekend = $showtime->show_date->isWeekend()` and `seats.blade.php` adds `+$1.00` to `data-seat-price` (and shows price in tooltip) so weekend browser totals match server-side pricing.
2. **Reservation success banner missing** (`seats.blade.php`): added `@if (session('success'))` alert to match `BookingController::store()`'s redirect message.
3. **Showtime cancellation race condition** (`BookingController.php`): `store()` now re-reads and locks `$lockedShowtime` (`lockForUpdate()`) inside `DB::transaction()` before locking seats (`showtimes` → `seats` order, matching `Admin\ShowtimeController::update()`), re-checking `status === 'scheduled'` and `isFuture()`.
4. **Raw 24-hour time format** (`seats.blade.php`): formatted `start_time` with `Carbon::parse(...)->format('h:i A')` (`02:00 PM` instead of `14:00:00`).
5. **Misaligned seat row when a seat is missing** (`seats.blade.php`): aligned columns `1..$maxSeatNumber` with an empty `h-10 w-10 shrink-0` spacer so Row `A` (`A2–A5`) aligns over `B2–B5`/`C2–C5` instead of shifting left. *(Verified in Chrome.)*
6. **Hover color clash on deselected seats** (`seats.blade.php`, `resources/js/app.js`): available seats now use `bg-gray-700 hover:bg-gray-600` and selected seats use `bg-blue-500 hover:bg-blue-400`. *(Verified in Chrome while hovered.)*
7. **Generic page title** (`seats.blade.php`): added `@section('title', 'Select Seats | CineBook')`. *(Verified in Chrome.)*

#### Implemented But Not Fully Tested
- [ ] **`BookingController::store()` (temporary reservation creation):** Code inspection and `php -l` confirm server-side validation (`selected_seats` array/min:1/distinct/exists, hall ownership, `active` status), `DB::transaction()` with `lockForUpdate()` (`showtimes` → `seats`), duplicate check blocking only `confirmed` and unexpired `pending` (`expires_at > now()`), `+$1.00` weekend surcharge calculation, `booking_seats.ticket_price` snapshot, `booking_status = pending`, `payment_status = pending`, `payment_method = demo`, and `expires_at = now()->addMinutes(10)`. **Not yet tested via live POST submission or automated feature tests.** *(Note: SQLite ignores `lockForUpdate()`, so true concurrency locking can only be tested on MySQL InnoDB.)*
- [ ] **Weekend price display in `seats.blade.php`:** Verified by code inspection only (no Saturday/Sunday showtime currently exists in MySQL).
- [ ] **Booked & inactive seat rendering on `/showtimes/{showtime}/seats`:** Verified by code inspection only (Showtime `#17` currently has 14 active, unbooked seats).
- [ ] **Cancelled-showtime exclusion & empty-state message on `/showtimes`:** Verified by code inspection only (`0` cancelled showtimes and `1` future showtime exist in MySQL).
- [ ] **Horizontal scroll for halls with `> 5` seats per row:** Not exercised (`Hall 01` has 5 columns).

#### Not Yet Implemented
- [x] **Fix `Admin/SeatController.php` line 170:** Completed and pushed on January 1, 2027 (`86cde61`) — `pending` bookings now block seat deactivation only when `expires_at` is not null and `expires_at > now()`; `SeatManagementTest.php` updated (**26 passed, 114 assertions**).
- [x] **Automated feature tests (`tests/Feature/BookingTest.php`):** Completed on January 1, 2027 (untracked locally; **23 passed, 69 assertions, 0 failures** — see *BookingTest Completion & Verification* below).
- [x] **Demo Payment page & reservation expiration flow:** Completed locally on January 1, 2027 (see *Demo Payment Page & Expiration Flow Completed* below). `BookingController::store()` now redirects to `bookings.payment`, and the countdown, expiration endpoint, and expiration UI/redirect are implemented.
- [ ] **Pay Now (Demo)** → `booking_status = confirmed`, `payment_status = paid` (only if unexpired on server, inside a transaction with row locking).
- [ ] **Simulate Payment Failure** → `booking_status = cancelled`, `payment_status = failed` (release seats, preserve history).
- [ ] **Digital Ticket (with QR code), My Tickets, QR Scan Simulation, and customer booking history.** *(Approved January 1, 2027 — not yet implemented.)*
- [ ] **Admin booking management & cancellation.**
- [ ] **Admin account management (Super Admin).**
- [ ] **Final frontend/UI redesign** (deferred until all backend features are complete).

#### Files Created or Modified (December 31, 2026 — Uncommitted)
- Modified: `app/Models/Booking.php`, `config/app.php`, `resources/js/app.js`, `resources/views/customer/dashboard.blade.php`, `routes/web.php`
- Created: `app/Http/Controllers/BookingController.php`, `app/Http/Controllers/Customer/ShowtimeController.php`, `database/migrations/2026_12_31_063931_add_expires_at_to_bookings_table.php`, `resources/views/customer/bookings/seats.blade.php`, `resources/views/customer/showtimes/index.blade.php`, `resources/views/layouts/app.blade.php`

### BookingTest Completion & Verification (January 1, 2027)

- **Status:** **COMPLETED & VERIFIED** (committed & pushed in `f159a61`).
- [x] **Prior milestone pushed (`86cde61`):** Fixed the expired-pending booking check in `app/Http/Controllers/Admin/SeatController.php` and updated `tests/Feature/SeatManagementTest.php` (**26 tests passed, 114 assertions**; suite before `BookingTest`: **56 tests passed, 371 assertions**).
- [x] **Automated `BookingTest` (`tests/Feature/BookingTest.php`, committed in `f159a61`):**
  - `php artisan test --filter=BookingTest`: **23 tests, 23 passed, 69 assertions, 0 failed** (209 ms recorded run; 271 ms re-check).
  - `php artisan test` (complete suite): **79 tests, 79 passed, 440 assertions, 0 failed** (561 ms recorded run; 611 ms re-check).
- [x] **Two test-only fixes applied in `tests/Feature/BookingTest.php`:**
  1. **Weekday pricing determinism** — `test_successful_booking_creates_pending_booking_and_seat_price_snapshot()` now passes `Carbon::now()->next(Carbon::MONDAY)->toDateString()` to `createShowtime()` so the test does not accidentally run on a weekend date (e.g., Sunday, 2027-01-03 when run on Friday, 2027-01-01) and trigger the `+$1.00` weekend surcharge.
  2. **Whole-second timestamp precision** — `test_new_booking_expires_after_ten_minutes()` now applies `->startOfSecond()` to both bounds in `$booking->expires_at->between(...)` to match Laravel's `datetime` cast / database whole-second `TIMESTAMP` precision (microseconds are truncated when saved).
- [x] **Scope confirmation:** No application controllers, models, or migrations were changed during these two `BookingTest` fixes. *(Separate `app/Http/Controllers/BookingController.php` `auth()->id()` → `Auth::id()` IDE-warning cleanup with `use Illuminate\Support\Facades\Auth;` was committed alongside the tests in `f159a61`.)*

### Demo Payment Decision Confirmed (January 1, 2027)

- **Status:** **COMPLETED & VERIFIED** — The Demo Payment Page, reservation expiration flow, **Pay Now (Demo)**, and **Simulate Payment Failure** are all implemented and tested (see *Demo Payment Success & Failure Completed* below). Only the **Digital Ticket & QR Code** page remains to be implemented.
- [x] **Confirmed payment approach: Option 2 — Demo Payment**
  - Uses a static ABA KHQR image for visual demonstration only (`storage/app/public/payment/aba-khqr.JPG`, displayed via `asset('storage/payment/aba-khqr.JPG')`; replaceable manually with the same filename and path).
  - Payment page displays: booking reference, movie title and poster, cinema and hall info, showtime date and time, selected seats, total amount, static ABA KHQR image, 10-minute reservation countdown, demo instructions, and the required disclaimer (*"This is a demonstration payment system. The ABA KHQR is displayed for reference only. CineBook does not verify actual bank transfers. No real payment is processed."*).
  - Two planned demo actions: **Pay Now (Demo)** (`confirmed` / `paid`, only if unexpired on server, stops countdown, redirects to the Digital Ticket page) and **Simulate Payment Failure** (`cancelled` / `failed`, releases seats, preserves history).
  - Expiration remains backend-authoritative (`expired` / `pending`, releases seats, preserves history, exact expiration message, 5-second auto-redirect, immediate return button).
  - Out of scope: no ABA Bank API integration, no real payment verification or money transactions, no payment screenshot upload, no manual Admin payment approval, no extra Admin payment-management features, and no PDF ticket/receipt generation.

### Digital Ticket & QR Scan Simulation Decision Confirmed (January 1, 2027)

- **Status:** **DECISION ONLY — NOT YET IMPLEMENTED.** All features below remain planned and unchecked.
- [ ] **Demo Payment Success & Failure actions** (`Pay Now (Demo)` → `confirmed` / `paid` and redirect to Digital Ticket; `Simulate Payment Failure` → `cancelled` / `failed`).
- [ ] **Digital Ticket page & unique QR code generation:** Displays movie info, cinema, hall, showtime, selected seats, booking reference, payment status (demo payment notice), and a unique QR code.
- [ ] **My Tickets page:** Lists customer's issued Digital Tickets and collection status.
- [ ] **QR Scan Simulation:** Two buttons below the Digital Ticket:
  - **Successful Scan** — verifies the ticket and marks it as **collected**.
  - **Failed Scan** — displays an error message while leaving the ticket **valid and uncollected**.
- [ ] **Ticket Collection Validation & Testing:** Prevent a ticket from being collected more than once.
- **Scope limitations:** No physical e-ticket machine integration, no physical QR scanner integration, no printer integration, and no real payment gateway. QR scanning is simulated through website buttons only.

### Demo Payment Page & Expiration Flow Completed (January 1, 2027)

- **Status:** **IMPLEMENTED & TESTED** (committed & pushed in `9084940`).

#### Payment Page Implementation
- [x] Customer payment page implemented using Blade and Tailwind CSS 4 (`resources/views/customer/bookings/payment.blade.php`).
- [x] Displays booking reference and booking details.
- [x] Displays movie poster and movie title.
- [x] Displays a fallback `🎬` placeholder when a movie has no poster.
- [x] Displays cinema, hall, show date, and start time.
- [x] Displays selected seats, seat types, individual ticket prices, and total amount.
- [x] Displays the static ABA KHQR image (`asset('storage/payment/aba-khqr.JPG')`) for demonstration purposes (sized cleanly with `w-44`).
- [x] Includes demo payment instructions and the required demo disclaimer.
- [x] Includes a reservation countdown in `MM:SS` format.
- [x] Uses Laravel's expiration endpoint (`bookings.expire`) to verify reservation expiration; `BookingController::store()` redirects to `bookings.payment`, and both `showPayment()` and `expire()` use `DB::transaction()` with `lockForUpdate()` and ownership checks.
- [x] Handles expiration responses, invalid JSON, network errors, limited retries (max 3 attempts), and session-related HTTP errors (`401`, `403`, `409`, `419`, `5xx`).
- [x] Shows an expiration message and redirects customers to seat selection after confirmed expiration (5-second auto-redirect plus immediate **Back to Seat Selection** link).

#### Testing Results
- **Automated tests previously reported** *(not re-run during this documentation task)*:
  - `php artisan test --filter=BookingTest`: **34 passed, 105 assertions**.
  - `php artisan test`: **90 passed, 476 assertions**.
  - `php artisan view:cache`: **successful**.
- **Latest browser visual testing** (`/bookings/9/payment`, temporary pending booking `CB-LJ3NOGVXXX`):
  - Desktop testing passed.
  - Mobile testing passed at `390×844`.
  - Movie poster loaded successfully (HTTP `200`).
  - ABA KHQR image loaded successfully (HTTP `200`).
  - Booking details displayed correctly.
  - Countdown displayed and decreased correctly.
  - No horizontal overflow or overlapping elements.
  - No browser console errors or warnings.
  - No failed network requests.
  - No payment-page runtime errors found in Laravel logs.

#### Testing Limitations
- The fallback `🎬` poster has **not** yet been tested live.
- The actual expiration flow has **not** yet been tested live.
- The browser visual test intentionally did **not** wait for expiration.
- **Note:** **Pay Now (Demo)** and **Simulate Payment Failure** were subsequently completed and verified (see *Demo Payment Success & Failure Completed* below).

### Digital Ticket / QR Prep & Dependency Updates (January 1, 2027)

- **Status:** **PREP ONLY (Committed in `554450c`) — Feature Not Yet Implemented.** *(Note: Demo Payment Success & Failure work started in the same session has since been completed and verified; see section below.)*

#### 1. Demo Payment Success & Failure (Superseded — Now Completed)
- All items from this initial WIP checkpoint (`session('success')` on `customer/dashboard.blade.php`, `session('error')` on `customer/bookings/seats.blade.php`, disabling buttons on expiration/submit, `BookingTest.php` tests, and live Chrome testing) were completed and verified — see **Demo Payment Success & Failure Completed** below.

#### 2. Digital Ticket / QR Database & Package Prep (Prep Only — Feature Not Implemented)
- **Migration (`database/migrations/2027_01_01_160630_add_ticket_fields_to_bookings_table.php`, untracked):** Adds nullable unique `qr_token` (`string`) and nullable `collected_at` (`timestamp`) to `bookings`. *(MySQL `php artisan migrate:status` could **not** be verified inside the sandbox — `127.0.0.1:3306` returned `Operation not permitted`.)*
- **Model (`app/Models/Booking.php`):** Added `'qr_token'` and `'collected_at'` to `#[Fillable]` and `'collected_at' => 'datetime'` to `casts()`.
- **QR Package (`composer.json`, `composer.lock`):** Installed **`defectivecode/qrcode` `^5.0` (`5.0.0`)**.
- **Composer dependency / security updates (`composer.lock`):** Updated **22** existing packages: `egulias/email-validator` (`4.0.5 → 4.0.7`), `guzzlehttp/guzzle` (`8.7.0 → 8.9.1`), `guzzlehttp/promises` (`3.2.0 → 3.3.0`), `guzzlehttp/psr7` (`3.6.1 → 3.8.0`), `league/commonmark` (`2.10.12 → 2.13.2`), `nesbot/carbon` (`3.15.2 → 3.17.0`), `nette/utils` (`v4.1.6 → v4.1.7`), and 15 `symfony/*` packages (`v8.2.0`/`v8.2.1 → v8.2.3`).
- **Not yet implemented:** Digital Ticket view/route, QR code generation logic, **My Tickets** page, and **QR Scan Simulation** buttons/routes.

#### 3. Current Automated Test Suite Verification (January 1, 2027)
- `php artisan test`: **90 passed, 476 assertions, 0 failed** (`621 ms`, SQLite `:memory:`). *(Covers existing suites up to `showPayment()`/`expire()`; does **not** yet cover `bookings.pay`, `bookings.fail`, or QR ticket functionality.)*

### Demo Payment Success & Failure Completed (January 1, 2027)

- **Status:** **COMPLETED & VERIFIED** (committed & pushed).
- **Implemented functionality:**
  - [x] Demo payment page with static ABA KHQR image (`asset('storage/payment/aba-khqr.JPG')`), movie poster + `🎬` fallback, countdown, and disclaimer.
  - [x] **Pay Now (Demo Success)** (`POST /bookings/{booking}/pay`, `bookings.pay`) → updates `booking_status = confirmed`, `payment_status = paid`.
  - [x] **Simulate Payment Failure** (`POST /bookings/{booking}/fail`, `bookings.fail`) → updates `booking_status = cancelled`, `payment_status = failed`, releases seats.
  - [x] Expired reservation handling → updates `booking_status = expired`, `payment_status = pending`, releases seats.
  - [x] `bookings` and `booking_seats` history always preserved.
  - [x] Payment ownership protection (`403`), guest access protection (`302` → `/login`), duplicate payment protection (`404`), and already-processed booking protection (`404`).
  - [x] Payment button disabling on expiration and form submit, expiration countdown behavior, customer dashboard success notification, and seat selection error notification.
- **Scope confirmation:** Demo payment simulation only — **no** real payment gateway, **no** real bank integration, **no** actual money transactions, **no** digital receipt, and **no** Digital Ticket or QR generation in this stage.
- **Eight newly added automated test methods (`tests/Feature/BookingTest.php`):**
  1. `test_customer_cannot_fail_an_expired_booking()` (also verifies released seat can be rebooked)
  2. `test_customer_cannot_pay_another_customers_booking()`
  3. `test_customer_cannot_fail_another_customers_booking()`
  4. `test_guest_cannot_pay_for_a_booking()`
  5. `test_guest_cannot_fail_a_booking()`
  6. `test_duplicate_payment_request_cannot_process_booking_twice()`
  7. `test_confirmed_booking_cannot_be_paid_again()`
  8. `test_cancelled_booking_cannot_be_paid_again()`
  *(Alongside the 3 core demo payment tests added right before: `test_customer_can_complete_successful_demo_payment()`, `test_customer_can_simulate_failed_demo_payment()`, and `test_customer_cannot_pay_for_an_expired_booking()`.)*
- **Final automated test results:**
  - `php artisan test tests/Feature/BookingTest.php`: **`45` passed, `169` assertions, `0` failures**.
  - `php artisan test`: **`101` passed, `540` assertions, `0` failures**.
- **Tailwind production build:** `npm run build` completed successfully (`public/build/assets/app-BGw_K-R4.css`).
- **Live Chrome verification passed for:**
  - Successful demo payment (booking `#14`, `CB-QMGUXJ6ZIE`, seat `A1` stayed unavailable).
  - Failed demo payment (booking `#15`, `CB-DKG4OWXYHR`, seat `A2` released and clickable again).
  - Expired booking redirect blocking (`#9`) and processed booking `404` URL protection (`#14`, `#15`).
  - Green **Pay Now (Demo Success)** button styling and red **Simulate Payment Failure** button styling (temporary booking `#16`, `CB-JJICAU2AL8`, released via **Simulate Payment Failure**).
  - Browser console with `0` errors and `0` warnings during the verified flows.
  *(Minor UX notes observed: redirecting an expired booking to a past/cancelled showtime lands on raw `404`; empty halls show no message under `SCREEN`.)*

### Digital Ticket & QR Code Generation Completed (January 2, 2027)

- **Status:** **COMPLETED & MANUALLY VERIFIED.** *(QR scan validation and ticket collection are **not** completed yet.)*

#### Digital Ticket
- [x] Added the customer Digital Ticket route: `bookings.ticket`.
- [x] Implemented `BookingController::showTicket()` with booking ownership verification.
- [x] Restricted Digital Ticket access to `confirmed` and `paid` bookings only.
- [x] Loaded the required movie, cinema, hall, showtime, and seat information.
- [x] Created `resources/views/customer/bookings/ticket.blade.php`.
- [x] Displayed booking reference, movie information, cinema, hall, show date, showtime, selected seats, payment status, and total amount.
- [x] Included the Demo Payment disclaimer.
- [x] Redirected customers to their Digital Ticket after successful demo payment.

#### QR Code Generation
- [x] Used the installed `defectivecode/qrcode` package (`5.0.0`).
- [x] Generated a unique UUID QR token when demo payment succeeds.
- [x] Saved the token in `bookings.qr_token`.
- [x] Generated an SVG QR code from the saved token and displayed it on the Digital Ticket page.

#### Manual Verification Results
- [x] PHP syntax check passed: `php -l app/Http/Controllers/BookingController.php`.
- [x] Blade compilation passed: `php artisan view:cache`.
- [x] Completed a new demo booking manually; verified `booking_status = confirmed`, `payment_status = paid`, and that the QR token was saved in MySQL.
- [x] Confirmed the QR code appeared on the Digital Ticket page.
- [x] Scanned the QR code using an iPhone camera and confirmed the scanned text exactly matched the QR token stored in MySQL. *(Specific test booking ID/reference/token omitted from public documentation.)*

### My Tickets Page Completed (January 2, 2027)

- **Status:** **COMPLETED & VERIFIED.** *(QR Scan Simulation and Ticket Collection Validation and Testing are **not** completed yet.)*
- [x] Added `GET /my-tickets` (`bookings.my-tickets`) inside `['auth', 'role:customer']` middleware (`web`, `auth`, `role:customer`).
- [x] Implemented `BookingController::myTickets()` (filters by `Auth::id()`, `confirmed`, `paid`, and `whereNotNull('qr_token')`, eager-loads `showtime.movie`, `showtime.hall.cinema`, `bookingSeats.seat`, ordered `latest()`).
- [x] Created `resources/views/customer/bookings/index.blade.php` using Tailwind CSS 4 (displays movie poster with `No Poster` fallback, title, booking reference, cinema, hall, formatted show date/time, selected seats, total amount, payment & collection status badges, **View Digital Ticket** link, and **No Tickets Yet** empty state).
- [x] Added **My Tickets** button to `resources/views/customer/dashboard.blade.php`.
- [x] Fixed 2 stale redirect assertions in `tests/Feature/BookingTest.php` (`test_customer_can_complete_successful_demo_payment` and `test_duplicate_payment_request_cannot_process_booking_twice`) to expect `route('bookings.ticket', $booking)`.
- [x] Verification passed: `php -l BookingController.php`, `route:list --name=bookings.my-tickets -v`, `route:list --name=bookings.ticket -v`, `php artisan view:cache`, **`php artisan test`: 101 passed, 540 assertions, 0 failures** (`789 ms`), plus manual Customer A / Customer B verification.
- *Optional non-blocking polish saved for later:* display `session('success')` and format `start_time` as `h:i A` on `ticket.blade.php`, add `@section('title')` & **Back to Dashboard** link on `index.blade.php`, add **My Tickets** link on `ticket.blade.php`, and add automated feature tests for `/my-tickets` and `/bookings/{booking}/ticket`.

### Digital Ticket Scan Dialogs and My Tickets Upcoming/History Completed (January 2, 2027)

- **Status:** **COMPLETED & VERIFIED** (automated tests + live Chrome browser QA passed).
- **Completed Capabilities:**
  - **Failed Scan dialog with X and Try Again actions:** Centered native HTML `<dialog>` modal styled with Tailwind CSS 4 (`resources/views/customer/bookings/ticket.blade.php`) showing **"QR Scan Failed"** / *"Your ticket is still valid. It has not been collected. Please try again."* over a dark overlay. Never modifies `collected_at`. Closing returns to the same Digital Ticket page with `Not Collected`, visible QR code, and both scan buttons still available.
  - **Successful Scan dialog with X and Done actions:** Centered native HTML `<dialog>` modal showing **"Ticket Collected Successfully!"** / *"Your ticket has been collected successfully."* with **X** (closes without undoing collection) and **Done** (redirects to `route('bookings.my-tickets')`). Scan buttons are hidden once collected.
  - **Successful collection updates `collected_at`:** `BookingController::scanSuccess()` saves `collected_at = now()` inside `DB::transaction()` before flashing `session('scan_dialog') = 'success'`.
  - **Done redirects to My Tickets:** Verified live redirecting directly to `http://127.0.0.1:8000/my-tickets`.
  - **Collected tickets move from Upcoming to History:** **Upcoming** displays only uncollected tickets (`collected_at IS NULL`); **History** displays collected tickets (`collected_at IS NOT NULL`) with collection timestamps (newest collected first).
  - **Empty states for Upcoming and History:** **"No Upcoming Tickets"** and **"No Ticket History"** implemented in `resources/views/customer/bookings/index.blade.php`.
  - **Collection status persists after refreshing:** Verified live reloading both a newly collected ticket (`#20`) and a previously collected ticket (`#18`).
  - **Responsive desktop and mobile layouts:** Cleanly laid out at both `1440×900` and `390×844` with centered modals, balanced tabs, stacked mobile cards, and no visible horizontal overflow.
  - **Ownership and ticket-status security checks:** All 4 ticket routes enforce `web`, `auth`, and `role:customer`; ownership (`403`) and `confirmed`/`paid`/non-empty `qr_token` (`404`) are verified before and inside the transaction.
  - **Duplicate collection protection:** `DB::transaction()`, `lockForUpdate()`, and an atomic conditional `update()` (`where('user_id', Auth::id())`, `confirmed`, `paid`, `whereNotNull('qr_token')`, `whereNull('collected_at')`) prevent duplicate or concurrent collection. Already-collected scan attempts return `session('error') = 'This ticket has already been collected.'` instead of flashing a scan dialog.
  - **Flash isolation & polish:** `pay()` keeps its `session('success')` banner (post-payment redirect never triggers the collection dialog); added `@section('title')` on both pages, formatted `start_time` as `h:i A`, added **My Tickets** link on `ticket.blade.php`, and **Browse Showtimes** / **Back to Dashboard** links on `index.blade.php`.
- **Automated Test & Verification Results:**
  - Full PHPUnit suite (`php artisan test`): **`112` tests passed, `625` assertions, `0` failures** (`849 ms`).
  - `BookingTest.php` (`php artisan test tests/Feature/BookingTest.php`): **`56` tests passed, `254` assertions, `0` failures** (`514 ms`).
  - PHP syntax check (`php -l app/Http/Controllers/BookingController.php`): passed.
  - Laravel view cache (`php artisan view:cache`): passed.
  - Frontend build (`npm run build`): passed (`92 ms`, `public/build/assets/app-BwGVtsJE.css`).
  - Ticket routes and middleware verified (`bookings.ticket`, `bookings.ticket.scan-success`, `bookings.ticket.scan-fail`, and `bookings.my-tickets` all enforce `web`, `auth`, `role:customer`).
- **Live Browser Testing Results (Google Chrome via Chrome DevTools, `http://127.0.0.1:8000`):**
  - Failed Scan dialog: **PASS** (Booking `#20`, `CB-5Q9UNFW1F8`).
  - Successful Scan dialog: **PASS** (Bookings `#20` and `#19`, `CB-84Z6QRJEPX`).
  - X close behavior: **PASS** (closed Failed Scan dialog on `#20` keeping `Not Collected`; closed Successful Scan dialog on `#20` keeping `Collected` and hiding scan buttons).
  - Try Again behavior: **PASS** (closed Failed Scan dialog on `#20`, stayed on page, QR visible, both scan buttons available).
  - Done redirect: **PASS** (clicked **Done** on `#19` → redirected to `/my-tickets`).
  - Upcoming/History filtering: **PASS** (tickets moved from **Upcoming** to **History**; History displays all 4 collected tickets with `Collected` badges and timestamps).
  - Upcoming empty state: **PASS** (**"No Upcoming Tickets"** displayed after both `#20` and `#19` were collected).
  - Refresh persistence: **PASS** (`#20` and `#18` stayed `Collected` with scan buttons hidden; `#20` stayed `Not Collected` with no reopened modal after Failed Scan reload).
  - Responsive layouts at `1440×900` and `390×844`: **PASS** (centered modals, usable buttons, stacked cards, zero visual horizontal overflow).
  - Zero console errors, zero console warnings, and zero failed network requests *(only `/login` showed Chrome's informational `autocomplete="current-password"` suggestion)*.
- **Browser-Testing Limitations:**
  - Cross-customer access and duplicate POST replay were covered by PHPUnit, not separately repeated in browser testing.
  - Real phone touch testing is still recommended (at `390×844` `dpr=2`, tab switching worked without reload, while synthetic touch emulation did not trigger the click).
  - The History empty state (**"No Ticket History"**) was covered by PHPUnit, not observed live because four collected tickets existed.
  - Programmatic `scrollWidth > innerWidth` check was not executed in browser (`evaluate_script` is denied by policy); horizontal overflow was inspected visually via screenshots.
  - Optional minor UX note: Chrome auto-focuses the first focusable element inside `<dialog>` (the **X** close button) on open; adding `autofocus` to **Try Again** / **Done** is an optional future polish item.
- **Files Created or Modified:**
  - Modified: `app/Http/Controllers/BookingController.php`, `routes/web.php` *(prior uncommitted QR scan routes preserved)*, `resources/views/customer/bookings/ticket.blade.php`, `resources/views/customer/bookings/index.blade.php`, `tests/Feature/BookingTest.php`, and docs (`DEVELOPMENT_PROGRESS.md`, `NEXT_TASK.md`, `PROJECT_CONTEXT.md`, `README.md`, `SYSTEM_REQUIREMENTS.md`). *(No new migrations or JS packages added.)*

### Controller Folder Reorganization & Route Aliasing Completed (January 2, 2027)

- **Status:** **COMPLETED & VERIFIED.**
- Moved customer booking controller from `app/Http/Controllers/BookingController.php` to `app/Http/Controllers/Customer/BookingController.php` (`namespace App\Http\Controllers\Customer;` + `use App\Http\Controllers\Controller;`), matching `Customer/ShowtimeController.php` and separating cleanly from `Admin/BookingController.php`.
- Kept `AuthController.php` and base `Controller.php` at the root of `app/Http/Controllers/` (no unnecessary `Auth/` folder; `SuperAdmin/` folder deferred until Super Admin Account Management starts).
- Added consistent aliases in `routes/web.php`: `AdminShowtimeController`, `CustomerShowtimeController`, `AdminBookingController`, and `CustomerBookingController`.
- **Verification:** `php -l` passed on `Customer/BookingController.php` and `routes/web.php`; `route:list` confirmed all booking/showtime routes map to their intended controllers; `php artisan test`: **`112` passed, `625` assertions, `0` failures**.

### Admin Booking Management — Complete & Verified (January 2, 2027)

- **Status:** **COMPLETED & VERIFIED** (automated tests + live Chrome QA passed).
- **Controller (`app/Http/Controllers/Admin/BookingController.php`):**
  - `index()` — Eager-loads `user`, `showtime.movie`, `showtime.hall.cinema`, and `bookingSeats.seat`; orders `latest()` with `paginate(10)`.
  - `show(Booking $booking)` — Eager-loads the same relationships and renders `admin.bookings.show`.
  - `cancel(Booking $booking)` — Runs inside `DB::transaction()` with `lockForUpdate()`, allows only `pending`/`confirmed` (strict `in_array(..., true)`), blocks `collected_at !== null`, updates **only** `booking_status => 'cancelled'`, preserves `payment_status`, `bookings`, and `booking_seats` history, and releases seats automatically because seat-availability queries only count `confirmed` and unexpired `pending` bookings.
- **Routes (`routes/web.php`):** Added inside `['auth', 'role:admin,super_admin']`:
  - `GET /admin/bookings` (`admin.bookings.index`)
  - `GET /admin/bookings/{booking}` (`admin.bookings.show`)
  - `POST /admin/bookings/{booking}/cancel` (`admin.bookings.cancel`)
- **Views (Tailwind CSS 4):**
  - `resources/views/admin/bookings/index.blade.php` — Role-aware **Back to Dashboard** link (Option A), total bookings & status cards, `max-w-[96rem]` responsive 10-column table (including **Ticket Collection**: `Collected` vs `Not Collected`), all 10 columns fitting cleanly at `1440×900` with zero clipping, mobile/tablet scroll hint (`lg:hidden`), singular/plural badge wording (`Str::plural('Booking', ...)`), single clean pagination footer line, and **No bookings yet** empty state.
  - `resources/views/admin/bookings/show.blade.php` — Booking reference header, `session('success')` / `session('error')` banners, booking & payment status cards, customer info, movie & showtime info, ticket info, additional info (consistent `Not Collected` casing, collection date, expiration timestamp), **Cancel Booking** button with JS `confirm()` dialog (shown only for uncollected `pending`/`confirmed` bookings with strict `in_array(..., true)`), and **← Back to Bookings** links.
- **Dashboards:** Linked **Booking Management** cards on both `resources/views/admin/dashboard.blade.php` and `resources/views/super_admin/dashboard.blade.php` to `route('admin.bookings.index')`.
- **Automated Tests (`tests/Feature/AdminBookingManagementTest.php` — 11 tests):**
  - Guest, customer, and inactive-admin access control on all 3 routes (`index`, `show`, `cancel`).
  - Empty state (`No bookings yet`), Admin & Super Admin list + collection status + role-aware dashboard links + singular/plural badge wording (`1 Booking` vs `0 Bookings`).
  - All 6 **Cancel Booking** visibility combinations (`pending`/`confirmed` × `collected`/`uncollected`, `cancelled`, `expired`).
  - Admin cancelling `confirmed` booking (preserves `payment_status = paid`, `bookings`, and `booking_seats`; verifies released seat can be rebooked).
  - Super Admin cancelling `pending` booking (preserves `payment_status = pending`).
  - Blocking cancellation of `collected`, already `cancelled`, and `expired` bookings.
- **Verification Results:**
  - `php -l` passed on `Admin/BookingController.php`, `Customer/BookingController.php`, `routes/web.php`, and `AdminBookingManagementTest.php`.
  - `php artisan route:list --name=admin.bookings -v` confirmed all 3 routes enforce `web`, `auth`, `role:admin,super_admin`.
  - `php artisan view:cache` passed; `npm run build` passed (`98 ms`, `public/build/assets/app-BhoubjWM.css`).
  - `php artisan test`: **`123` passed, `691` assertions, `0` failures** (`885 ms`).
  - Live Chrome QA (`0` console errors/warnings, `0` failed requests on Admin pages): Customer `403` Forbidden, Admin `/admin/bookings` list & pagination (`19` rows across 2 pages), Booking Details (`#20`, `#14`, `#8`, `#16`, `#12`, `#9`), Cancel Booking button visibility & confirm-dialog dismiss safety check on `#14` (no cancellation submitted), fixed zero-clipping desktop `1440×900` table & mobile `390×844` scroll hint, and consistent `Not Collected` casing on `#14`.
  - *Limitations (not run live to avoid modifying real bookings):* actual cancellation execution and the 3 DB-absent combinations (`Pending/Cancelled/Expired + Collected`) were verified via PHPUnit instead; Super Admin middleware verified via `route:list` and PHPUnit.

### Super Admin Account Management Preparation & Planning Confirmed (January 2, 2027)

- **Status:** **PLANNING CONFIRMED & STRUCTURE PREPARED — IMPLEMENTATION NOT STARTED.**
- **Empty placeholder files prepared:**
  - Controllers: `app/Http/Controllers/SuperAdmin/AdminController.php`, `app/Http/Controllers/SuperAdmin/CustomerController.php`
  - Admin views: `resources/views/super_admin/admins/index.blade.php`, `create.blade.php`, `show.blade.php`, `edit.blade.php`
  - Customer views: `resources/views/super_admin/customers/index.blade.php`, `show.blade.php`
- **Confirmed scope (two separate management sections):**
  - **Admin Account Management:** create, view list, search, view details, edit, deactivate, and reactivate Admin accounts.
  - **Customer Account Management:** view list, search, view details, deactivate, and reactivate Customer accounts.
- **Confirmed security & database rules:**
  - Restricted strictly to `super_admin` (`['auth', 'role:super_admin']`); `admin` and `customer` users denied (`403`).
  - Never permanently delete accounts; preserve all `bookings`, `booking_seats`, and digital ticket records.
  - Deactivated accounts cannot log in, and deactivation clears the user's active `sessions` rows for immediate logout.
  - Admin and Customer accounts can be reactivated by Super Admin; prevent Super Admin self-deactivation and enforce role checks on all routes.
  - Keep `role` and `status` excluded from `User::$fillable`; no new migrations needed (`users` already has `id`, `name`, `email`, `password`, `role`, `status`, timestamps, and `User::bookings()` exists).
- **Dashboard note:** `resources/views/super_admin/dashboard.blade.php` will be updated during implementation to display two separate linked cards (**Admin Account Management** and **Customer Account Management**).
- **Pre-implementation audit completed:** Verified `SESSION_DRIVER=database` in local `.env` (supports immediate `sessions` table clearing on deactivation), confirmed no new migrations are needed, confirmed `User::$fillable` protects `role`/`status`, and verified **`php artisan test`: `123` passed, `691` assertions, `0` failures** (`1077 ms`).
- **Implementation status:** Routes, controller logic, Blade markup, dashboard links, and automated tests are **not yet implemented**.

## Current Stage

**Admin Booking Management — COMPLETED & VERIFIED; Super Admin Account Management — PLANNING CONFIRMED / NOT STARTED** (January 2, 2027):
- **Completed & Verified:** Authentication, Role Middleware & Dashboards, Movie Management CRUD, Cinema Management CRUD, Hall Management CRUD (including hall-level seat types), Role-Aware Navigation & Super Admin Dashboard, Seat Management, Showtime Management, **Timezone (`Asia/Phnom_Penh`)**, **Customer Showtime Browsing (`/showtimes`)**, **`bookings.expires_at`**, **Customer Seat Selection UI/JS**, **Demo Payment Page & Reservation Expiration Flow** (`9084940`), **Demo Payment Success & Failure**, **Digital Ticket & QR Code Generation**, **Digital Ticket Scan Dialogs and My Tickets Upcoming/History**, **Controller Folder Reorganization**, and **Admin Booking Management** (`php artisan test`: **`123` passed, `691` assertions, `0` failures**; live Chrome QA passed).
- **Not Yet Completed:** Super Admin Account Management, Final UI Redesign, and remaining optional browser checks/polish.
- **Next Stage:** **Super Admin Account Management** → Final UI Redesign.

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
- [x] Develop hall management (completed December 28, 2026; hall-level seat types and final verification completed December 29, 2026 — `halls.seat_type_id` migration, `Hall::seatType()`/`SeatType::halls()`, `HallController` validation, seat-type-change protection when seats exist, deletion protection when seats or showtimes exist, `base_price`-ordered dropdown, index seat type/price display, browser Create/Edit checks, restored `test_hall_cannot_be_deleted_when_seats_exist()`, **9 Hall tests / 100 assertions**, **13 total tests / 105 assertions / 0 failures**; earlier pre-restoration run: 8 Hall tests / 96 assertions, 12 total tests / 101 assertions).
- [x] Update role-aware navigation & Super Admin Dashboard (completed December 28, 2026 — role-aware "Back to Dashboard" links in Movie, Cinema, and Hall Management index views; Super Admin Dashboard updated to match Admin Dashboard style and link to Movies, Cinemas, and Halls; verified in Blade files and confirmed by the developer).
- [x] Develop seat management (completed and verified December 29, 2026 — all 6 `SeatController` methods, `lockForUpdate()` concurrency guards, upcoming-booking deactivation guard, visual seat map / inspector / list view / live preview, Super Admin & Admin dashboard links, Bugs #1–#11 fixed, **36 total tests / 208 assertions / 0 failures**, and live Chrome verification).
- [x] Develop showtime management (completed and verified December 30, 2026 — `ShowtimeController` CRUD, fixed 15-minute cleaning interval, same-hall conflict prevention, bidirectional midnight detection via `whereDate()`, strict `Y-m-d` validation, simultaneous different-hall support, cancelled non-blocking, booked reschedule protection & cancel-instead-of-delete preserving history, `withExists('bookings')` N+1 fix, Super Admin dashboard link, all 6 UI improvements, **17 Showtime tests / 152 assertions**, **53 total tests / 360 assertions / 0 failures / 0 skipped**, and live MySQL browser QA).
- [ ] Develop seat selection *(foundation & automated tests completed January 1, 2027 — `BookingTest` 23 passed / 69 assertions; weekend/booked/inactive seat rendering not yet verified live in Chrome)*.
- [x] Develop ticket booking *(Demo Payment Success & Failure completed & verified January 1, 2027 — `BookingTest.php`: **`45` passed / `169` assertions**; full suite: **`101` passed / `540` assertions**; live Chrome & `npm run build` passed; no real payment integration)*.
- [x] Develop Digital Ticket and QR Code Generation (completed and manually verified January 2, 2027 — `bookings.ticket`, `BookingController::showTicket()`, `ticket.blade.php`, UUID `qr_token`, SVG QR code via `defectivecode/qrcode` `5.0.0`, verified in MySQL and scanned via iPhone camera).
- [x] Develop My Tickets Page (completed and verified January 2, 2027 — `bookings.my-tickets`, `BookingController::myTickets()`, `customer/bookings/index.blade.php`, dashboard link, 2 stale `BookingTest.php` redirect assertions fixed, manual Customer A / Customer B tests passed).
- [x] Develop Digital Ticket Scan Dialogs and My Tickets Upcoming/History (completed & verified January 2, 2027 — centered `<dialog>` modals for Successful Scan / Failed Scan, `lockForUpdate()` + atomic `whereNull('collected_at')` duplicate-collection protection, **Upcoming** / **History** tabs on My Tickets using `collected_at`, **`112` total tests / `625` assertions / `0` failures**, and live Chrome browser QA passed at `1440×900` & `390×844` with `0` console errors/warnings and `0` failed network requests).
- [x] Reorganize booking controller into `Customer/BookingController.php` and standardize `routes/web.php` aliases (`AdminShowtimeController`, `CustomerShowtimeController`, `AdminBookingController`, `CustomerBookingController`) (completed & verified January 2, 2027).
- [x] Develop Admin Booking Management (completed & verified January 2, 2027 — `admin.bookings.index`, `admin.bookings.show`, `admin.bookings.cancel`, `lockForUpdate()` cancellation preserving payment/seat history, **Ticket Collection** column, QA layout fixes, 11 tests in `tests/Feature/AdminBookingManagementTest.php`, **`123` total tests / `691` assertions / `0` failures**, and live Chrome QA passed).
- [ ] Develop Super Admin Account Management *(planning confirmed & empty folder/file structure prepared January 2, 2027 — **Admin Account Management** + **Customer Account Management**; implementation not started)*.
- [x] Develop admin dashboard (base dashboard view completed December 24, 2026; Movie, Cinema, Hall, Seat, Showtime, and Booking Management cards linked).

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
