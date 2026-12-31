# CineBook — Next Task

## Current Stage

**Showtime Management Complete & Verified** (December 30, 2026) — Authentication, Role Middleware & Dashboards, Movie Management CRUD, Cinema Management CRUD, Hall Management CRUD (including hall-level seat types), Role-Aware Navigation & Super Admin Dashboard, Seat Management, and **Showtime Management** (including all 6 UI improvements; final QA **PASS**; **17 Showtime tests / 152 assertions**, **53 total tests / 360 assertions / 0 failures / 0 skipped**, and live MySQL browser QA passing) are all completed. **Next Major Stage: Seat Selection & Booking** (do not start coding until confirmed by the developer).

## Current Situation

- Database migrations (9 tables), all 9 Eloquent models, all 18 relationships, and 3 seeders (`SeatTypeSeeder`, `SuperAdminSeeder`, `DatabaseSeeder`) are completed.
- Frontend styling uses **Tailwind CSS 4** (no Bootstrap); `npm run build` passed on December 25, 2026 (only the optional `fontaine` warning appeared).
- **Authentication, Hardening, Middleware, and Dashboards are completed:**
  - `AuthController.php`, `RoleMiddleware.php` (updated to accept multiple roles via `string ...$roles`), `routes/web.php`, `login.blade.php`, `register.blade.php`, and all 3 dashboard views.
  - Option A route protection remains enforced (`super_admin` cannot access `/admin/dashboard`).
- **Movie Management progress (December 25, 2026):**
  - Reviewed `2026_12_18_083701_create_movies_table.php` and `app/Models/Movie.php` (fields, `$fillable`, `release_date` date cast, `showtimes()` `HasMany`). No changes needed.
  - Added `Route::resource('/admin/movies', MovieController::class)->except(['show'])` protected by `['auth', 'role:admin,super_admin']` (route names have no `admin.` prefix, e.g., `movies.index`, `movies.create`, `movies.store`, `movies.edit`).
  - Linked the **Movie Management** card on `resources/views/admin/dashboard.blade.php` to `route('movies.index')`.
  - Implemented `index()`, `create()`, and `store()` in `app/Http/Controllers/Admin/MovieController.php` with validation and optional poster upload (`jpg`, `jpeg`, `png`, `webp`, max 2 MB, saved to `storage/app/public/posters`).
  - Ran `php artisan storage:link` so posters are served via `public/storage`.
  - Created `resources/views/admin/movies/index.blade.php`, `create.blade.php`, and `edit.blade.php`.
  - Manually tested adding a movie (**Interstellar**, `Sci-Fi`, `169` min, with poster uploaded and displayed).
  - Updated the success notification in `index.blade.php` (moved outside and above the Statistics grid, styled with Tailwind CSS 4, dismiss button, `role="status"`, `aria-live="polite"`) and confirmed it works in the browser.
  - **Movie Management CRUD completed & verified (December 27, 2026):**
    - Implemented `edit()` and `update()` in `app/Http/Controllers/Admin/MovieController.php` and `resources/views/admin/movies/edit.blade.php` with prefilled `old()` values, validation, current poster preview, optional poster replacement, and old-poster deletion after DB update.
    - Implemented `destroy()` in `app/Http/Controllers/Admin/MovieController.php` (blocks deletion if `$movie->showtimes()->exists()`, deletes DB row first, then deletes poster from `public` disk) and updated `resources/views/admin/movies/index.blade.php` with the Delete form (`@csrf`, `@method('DELETE')`, JS `confirm()` dialog) and dismissible error notification banner. Pushed to `origin/main` in commit `2dde410`.
    - Verified all four CRUD operations (**PASS**): Create, Read, Update (with and without poster replacement), Delete (Cancel & OK confirmation in Chrome, plus blocked deletion with existing showtimes), invalid `.txt` and `> 2 MB` PNG validation, and success/error notifications.
    - All temporary test records and files were cleaned up; existing database counts (`users`: 4, `movies`: 3 `[2, 4, 5]`, other tables: 0) and poster files (`3`) were preserved, with `0` bytes added to `storage/logs/laravel.log`.
  - **Testing limitations & remaining minor items:**
    - Empty-state UI (`No movies yet`) has **not** been tested yet (skipped to preserve existing movie records).
    - Browser MCP `upload_file` could not be automated due to workspace-root restrictions; multipart uploads were verified via Laravel's HTTP kernel, and resulting posters were visually verified in Chrome.
    - Minor UI improvements remain: movie list table spacing/overflow on longer titles (`index.blade.php`) and the `Current Poster` accessibility observation (`No label associated with a form field` in `edit.blade.php`).
  - `php artisan test` previously passed (**4 tests passed, 5 assertions**), covering default example tests and 2 auth tests — Movie Management does not have dedicated automated feature tests yet.
- **Known follow-up items (optional polish / later cleanup):**
  - *(Resolved December 28, 2026:)* `resources/views/super_admin/dashboard.blade.php` now matches the Admin Dashboard card style and links to `movies.index`, `cinemas.index`, and `halls.index`; `Back to Dashboard` in Movie, Cinema, and Hall Management now routes by role (`super_admin.dashboard` for Super Admin, `admin.dashboard` for Admin).
  - Optional polish: tighten `accept="image/*"` on the poster input in `create.blade.php` to match backend `jpg,jpeg,png,webp` validation and mention allowed formats / 2 MB limit (already done in `edit.blade.php`); fix singular/plural `"1 Movies"` / `"Showing 1 movies"` text; fix movie list spacing/overflow and the `Current Poster` label observation; add automated feature tests for Movie Management.

- **Cinema Management CRUD completed & verified (December 28, 2026):**
  - Migrations completed: `2026_12_18_084014_create_cinemas_table.php`, `2026_12_28_050130_add_operating_hours_and_google_map_link_to_cinemas_table.php`, and `2026_12_28_050931_increase_google_map_link_column_length_in_cinemas_table.php`.
  - Fields: `name` (required, `VARCHAR(255)`), `address` (required, `VARCHAR(255)`), `city` (required, `VARCHAR(255)`), `phone` (optional, `VARCHAR(255)`), `opening_time` (required, `TIME`, 24-hour `H:i`), `closing_time` (required, `TIME`, 24-hour `H:i`), and `google_map_link` (required, `VARCHAR(2048)`, `url:http,https`, max 2,048 characters).
  - `app/Models/Cinema.php` updated with all 7 `#[Fillable]` fields; `halls()` `HasMany` relationship preserved.
  - `app/Http/Controllers/Admin/CinemaController.php` completed with full CRUD, validation, and deletion protection (cannot delete a cinema with existing halls).
  - `routes/web.php` registers `Route::resource('/admin/cinemas', CinemaController::class)->except(['show'])` inside `['auth', 'role:admin,super_admin']`.
  - Blade views completed (`resources/views/admin/cinemas/index.blade.php`, `create.blade.php`, `edit.blade.php`) with Tailwind CSS 4, AM/PM operating hours display, secure Google Maps links (`target="_blank" rel="noopener noreferrer"`), delete confirmation dialog, and dismissible success/error alerts.
  - Verification passed: Create, Read, Update, Delete, required field & URL validation, role authorization (guest `302`, customer `403`), hall deletion protection, temporary data cleanup (`Legend Cinema` `#4` preserved; `halls`: `0`), `route:list --name=cinemas`, `php -l`, `view:cache`, and `php artisan test` (**4 tests, 5 assertions**). Final review: **PASS WITH MINOR ISSUES** (no blocking bugs).
  - Optional non-blocking improvements: minor leading blank lines, Super Admin navigation links / role-aware Back to Dashboard link, optional stricter Google Maps domain or opening/closing time checks, singular/plural wording polish, live empty-state UI check, interactive Chrome confirm dialog click check, and dedicated automated Cinema feature tests.

- **Hall Management CRUD completed & verified (December 28, 2026):**
  - Migration confirmed: `2026_12_18_084700_create_halls_table.php` (`cinema_id` FK without `cascadeOnDelete`, `name`, `screening_format`); related `seats` and `showtimes` FKs also omit `cascadeOnDelete`, and `seats` enforces `UNIQUE (hall_id, seat_row, seat_number)`.
  - `app/Models/Hall.php` (`cinema()`, `seats()`, `showtimes()`) and `app/Models/Cinema.php` (`halls()`) verified.
  - `app/Http/Controllers/Admin/HallController.php` completed with full CRUD, eager-loading `cinema`, validation restricting `screening_format` to `2D,3D,4DX,ScreenX,IMAX`, and deletion protection when seats or showtimes exist.
  - **Security fix applied during review:** Moved `Route::resource('/admin/halls', HallController::class)->except(['show'])` inside `Route::middleware(['auth', 'role:admin,super_admin'])->group(...)` in `routes/web.php` so all 6 routes require authentication and `admin`/`super_admin` role.
  - Blade views completed (`resources/views/admin/halls/index.blade.php`, `create.blade.php`, `edit.blade.php`) with Tailwind CSS 4, cinema dropdown, `old()` input preservation, validation errors, delete confirmation dialog, and dismissible success/error alerts. Admin Dashboard card linked to `route('halls.index')`.
  - Verification passed: `php -l`, `php artisan route:list --name=halls -v` (all 6 routes protected by `web`, `auth`, `role:admin,super_admin`), `php artisan view:cache`, and `php artisan test` (**12 tests passed, 85 assertions**, including new SQLite in-memory `tests/Feature/HallManagementTest.php` covering CRUD, validation, access control, empty state, and seat/showtime deletion protection).
  - Limitations & minor non-blocking follow-ups: live browser/MySQL visual verification and native Chrome `confirm()` dialog click were not executed in the automated review (no MySQL data modified); minor wording (`"1 Halls"`) and blank-line cleanup. *(Super Admin dashboard link and role-aware Back to Dashboard link were completed later on December 28, 2026 — see below.)*

- **Navigation & Super Admin Dashboard improvements completed (December 28, 2026):**
  - **Role-aware "Back to Dashboard" links** verified in `resources/views/admin/movies/index.blade.php`, `resources/views/admin/cinemas/index.blade.php`, and `resources/views/admin/halls/index.blade.php` (`super_admin` → `super_admin.dashboard`, `admin` → `admin.dashboard`), preserving Option A.
  - **Super Admin Dashboard** (`resources/views/super_admin/dashboard.blade.php`) updated with Tailwind CSS 4 card styling matching the Admin Dashboard and linked to **Movie Management** (`route('movies.index')`), **Cinema Management** (`route('cinemas.index')`), and **Hall Management** (`route('halls.index')`); upcoming sections remain styled unlinked cards (`<div>`), and `POST` + `@csrf` Logout is preserved.
  - Verified directly in the Blade files; navigation behavior confirmed by the developer.

- **Hall-Level Seat Types implemented & verified (December 29, 2026):**
  - Migration `2026_12_29_050044_add_seat_type_id_to_halls_table.php` executed: adds required `halls.seat_type_id` FK referencing `seat_types.id` with no cascade deletion.
  - `app/Models/Hall.php`: added `seat_type_id` to `#[Fillable]` and added `seatType(): BelongsTo`; existing `cinema()`, `seats()`, and `showtimes()` relationships remain intact.
  - `app/Models/SeatType.php`: added `halls(): HasMany`; existing `seats()` relationship and `base_price` `decimal:2` cast remain intact.
  - `app/Models/Seat.php`: existing fields/relationships remain intact; `#[Fillable]` includes `hall_id`, `seat_type_id`, `seat_row`, `seat_number`, and `status`.
  - `app/Http/Controllers/Admin/HallController.php`: `index()` eager-loads `cinema` and `seatType`; `create()` and `edit()` load seat types ordered by `base_price` (`Standard — $3.00`, `VIP — $6.00`, `Premium — $9.00`); `store()` and `update()` validate `seat_type_id`; `update()` prevents changing a hall's seat type if the hall already contains seats; existing deletion protection for seats/showtimes remains intact.
  - Blade views updated: `resources/views/admin/halls/create.blade.php` (Seat Type dropdown), `edit.blade.php` (Seat Type dropdown with current value selected), and `index.blade.php` (displays seat type name and base price).
  - Verification passed: PHP syntax checks (`php -l`), `php artisan view:cache`, browser verification of Create and Edit pages and dropdown ordering, `HallManagementTest` (**8 tests, 96 assertions**), and full test suite (**12 tests, 101 assertions**). *(Minor note: `test_hall_cannot_be_deleted_when_seats_exist` was replaced by `test_hall_seat_type_cannot_be_changed_when_seats_exist` in `HallManagementTest.php`; `HallController::destroy()` still retains seat-deletion protection. Resolved later on December 29, 2026 — see below.)*

- **Hall Management final verification confirmed (December 29, 2026):**
  - Hall Management is complete, including hall-level seat type selection.
  - A hall's seat type cannot be changed when seats already exist.
  - A hall cannot be deleted when it has existing seats or existing showtimes.
  - Restored the missing automated test `test_hall_cannot_be_deleted_when_seats_exist()` in `tests/Feature/HallManagementTest.php`.
  - Latest automated test results: `HallManagementTest.php` passes **9 tests with 100 assertions**; complete test suite passes **13 tests with 105 assertions and 0 failures**.

## Next Main Goal

**Start Seat Selection & Booking** (using the agreed demo payment flow) — followed by **Booking History & Receipts** → **Admin Account Management** (Super Admin).

### Completed: Seat Management (December 29, 2026)

- All 6 `SeatController` methods (`index`, `create`, `store`, `edit`, `update`, `destroy`) inside `['auth', 'role:admin,super_admin']`, with `lockForUpdate()` concurrency guards in `SeatController::store()`/`update()` (`HallController::update()` locking exists locally as an unstaged change outside this commit).
- Seat generation (`1–26` rows `A–Z`, `1–100` seats/row), hall `seat_type_id` inheritance, default `active` status, duplicate-generation prevention, upcoming-booking deactivation guard, booking-history deletion protection.
- Both Admin and Super Admin dashboards link to `route('seats.index')` with matching subtitle (`"Generate, edit, and manage cinema hall seats."`).
- All QA fixes **Bugs #1–#11** completed (validation error alert on `index.blade.php`, `max="100"` HTML validation, column-aligned seat map rows, disabled List View `Delete` button for booked seats, safe allow-listed `view`/`status_filter` state preservation, mobile `390×844` row-label spacing, disabled empty-hall `Generate Seats` button, filtered List View footer count, single-row `A (1)` label, `amber-700` button contrast `5.05:1` passing WCAG AA, and consistent em-dash `—` price separator / disabled Edit field styling / routes comment / Hall singular-plural wording).
- Verification passed: `php -l`, `npm run build` (`app-DjTUbyg8.css`), `php artisan view:cache`, `php artisan test` (**36 passed, 208 assertions, 0 failures**), and live Chrome verification across mobile (`390×844`), tablet (`768×1024`), and desktop (`1280×800`).
- Live Chrome checks not performed (verified via automated SQLite tests instead): booked-seat disabled `Delete` button visual check, upcoming-booking error banner live trigger, List View live status-toggle/delete write submissions after Bug #5, single-row hall visual check, and raw tampered duplicate POST bypass.

### Completed: Showtime Management (December 30, 2026)

- All 6 `ShowtimeController` methods (`index`, `create`, `store`, `edit`, `update`, `destroy`) inside `['auth', 'role:admin,super_admin']`, with Tailwind CSS 4 Blade views (`resources/views/admin/showtimes/index`, `create`, `edit`) and linked **Showtime Management** cards on both `admin/dashboard.blade.php` and `super_admin/dashboard.blade.php`.
- Fixed 15-minute cleaning interval (`Movie end time + 15 minutes`), same-hall conflict prevention inside `DB::transaction()` with `lockForUpdate()`, simultaneous different-hall support, cancelled showtimes ignored, cross-database `whereDate()` bidirectional midnight conflict detection, and strict `date_format:Y-m-d` validation.
- Booked showtimes cannot be rescheduled and are **cancelled** instead of permanently deleted (preserving booking history); unbooked showtimes are permanently deleted; `withExists('bookings')` removes N+1 booking queries on the Showtime List page.
- **Final QA passed (December 30, 2026)** — all 6 UI improvements completed (mobile/tablet scroll hint, custom `<select>` arrow spacing, singular/plural wording, booked/cancelled edit warnings, dismissible `role="alert"` validation box, and distinct `🕒` Admin Dashboard icon).
- Verification passed: `tests/Feature/ShowtimeManagementTest.php` (**17 passed, 152 assertions, 0 failed, 0 skipped** on SQLite `:memory:`), full suite (**53 passed, 360 assertions, 0 failures, 0 skipped**), `php -l`, `route:list --name=showtimes -v`, `view:cache`, `npm run build` (`app-DkrkYQdk.css`), and live MySQL Chrome QA (CRUD, 15-min interval, simultaneous halls, bidirectional midnight detection via `whereDate()`, Edit self-exclusion, Delete Cancel/OK, responsive `1440×900` / `768×1024` / `390×844` scroll hint & select arrows, dashboard `🕒` icon, `2 Showtimes` plural wording, normal `#4` edit warnings absent, `0` console / `4xx` / `5xx` errors; `#4` and `#5` preserved). Automated-only checks (not run manually in live Chrome): `0`/`1` singular wording, validation alert dismissal, booked/cancelled edit warnings, longest dropdown option on mobile, booked cancel flow, cancelled non-blocking, Super Admin live dashboard click, live post-fix Edit conflict, and crafted non-UI `Y-m-d` requests.

**Why Seat Selection & Booking comes next:** Movies, Cinemas, Halls (with hall-level seat types), Seats, and Showtimes are all complete. Customers can now browse scheduled screenings and choose available seats to book tickets.

## Tasks to Do Next

### First Task for Seat Selection & Booking (Do Not Start Coding Yet)
1. **Booking foundation & approved 10-minute reservation design (read-only inspection completed; implementation not started):**
   - Existing foundation reviewed: `database/migrations/*_create_bookings_table.php` and `*_create_booking_seats_table.php` (`booking_reference`, `total_amount`, `booking_status`, `payment_status`, `payment_method`, `ticket_price`, and `UNIQUE (booking_id, seat_id)`), plus `app/Models/Booking.php`, `app/Models/BookingSeat.php`, `Showtime::bookings()`, `Seat::bookingSeats()`, and `User::bookings()`.
   - Confirm how existing requirements and the **approved 10-minute temporary seat reservation** (December 30, 2026) will be implemented (no extra features):
     - **Schema update needed during implementation:** Add a nullable/required `expires_at` timestamp column to `bookings` (not yet migrated) and support the `expired` booking status.
     - **Approved booking and payment status mapping** (`failed` is a **payment status**, not a booking status):

       | Situation | `booking_status` | `payment_status` | Seat availability |
       |---|---|---|---|
       | Customer creates a temporary reservation | `pending` | `pending` | Held for 10 minutes (only while `expires_at` has not passed) |
       | Demo payment succeeds | `confirmed` | `paid` | Held (confirmed booking) |
       | 10-minute reservation expires without payment | `expired` | `pending` | Released |
       | Demo payment fails | `cancelled` | `failed` | Released |

     - **Seat availability & browsing:** Customers browse movies, view cinema branches & scheduled showtimes, and view available seats for a chosen showtime (only `active` seats belonging to the showtime's hall; only `confirmed` bookings and **unexpired** `pending` bookings block seats; `expired` and `cancelled` bookings — including failed demo payments where `booking_status = cancelled` and `payment_status = failed` — release seats).
     - **Temporary reservation & concurrency:** When a customer creates a temporary reservation (`booking_status = pending`, `payment_status = pending`), reserve the selected seats for **10 minutes** by storing the server-calculated `expires_at` timestamp inside `DB::transaction()` with database row locking to prevent two customers from reserving the same seat.
     - **Server-side pricing:** Select multiple available seats; calculate ticket prices and totals on the server from the seat's assigned seat type (`Standard` `$3`, `VIP` `$6`, `Premium` `$9`, plus flat `$1` Saturday/Sunday surcharge) and save actual prices in `booking_seats.ticket_price`.
     - **Authoritative backend expiration:** Check expiration in Laravel on every relevant action/request — never trust the browser countdown or client clock as the source of truth (so changing the browser clock cannot extend a reservation). Also update existing active-booking checks (such as `Admin/SeatController.php`'s `whereIn('booking_status', ['pending', 'confirmed'])` check) so expired `pending` bookings do not falsely block seat deactivation.
     - **Countdown & demo payment experience:** Display a 10-minute countdown on the booking/payment page.
       - **Pay Now (Demo)** before expiration → `booking_status = confirmed`, `payment_status = paid`, keep seats, stop countdown, generate digital receipt.
       - **Simulate Payment Failure** → `booking_status = cancelled`, `payment_status = failed`, release seats (leaving them available), keep booking history.
       - **Reservation expired before payment** → update `booking_status` to `expired` (`payment_status` remains `pending`), release seats, preserve `bookings` and `booking_seats` history (do not delete records), display an expiration dialog with the exact message: *"Your 10-minute reservation has expired because payment was not completed in time. Your selected seats have been released and are now available for other customers."*, show a **Back to Seat Selection** button, auto-redirect to the same showtime's seat-selection page after **5 seconds**, and let customers click the button to return immediately.
2. **Wait for developer approval**, then implement Seat Selection & Booking step by step (migration for `expires_at`, routes, controllers, Tailwind CSS 4 Blade views, countdown/expiration dialog JS, automated tests including expiration & race-condition rules, and verification).
3. **Later major stages:** **Booking History & Digital Receipts** (and Admin booking view/cancellation) → **Admin Account Management** (Super Admin).
4. **Optional follow-ups (separate from core stages):** minor blank-line/wording cleanup, empty-state/visual browser checks for Movies & Cinemas, dedicated automated feature tests for Movies & Cinemas, optional contrast review of `bg-emerald-600` (`3.67:1` vs white on `Mark as Active`), optional preview-JS cap message when `seats_per_row > 100`, and optional Showtime logic enhancements (movie-duration conflict re-check, `> 24h` window, past-date/operating-hours rules).

## Instructions for AI Assistants

- Read PROJECT_CONTEXT.md first.
- Read DEVELOPMENT_RULES.md.
- Read DEVELOPMENT_PROGRESS.md.
- Read this NEXT_TASK.md.
- Explain the next task in simple language.
- Guide the developer one step at a time.
- Do not start coding yet.
- Wait for the developer's confirmation before moving to the next major task.

## Important

The developer is a beginner.

Be patient, explain everything clearly, and avoid unnecessary complexity.

The goal is to complete CineBook within 1–2 months.
