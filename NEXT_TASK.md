# CineBook — Next Task

## Current Stage

Hall Management Verification Complete (December 29, 2026) — Hall Management CRUD (including hall-level seat type selection, seat-type-change protection when seats exist, deletion protection when seats or showtimes exist, restored `test_hall_cannot_be_deleted_when_seats_exist()`, **9 Hall tests / 100 assertions**, and **13 total tests / 105 assertions / 0 failures**) is complete and verified. **Seat Management** is implemented and reviewed (**READY WITH MINOR ISSUES — still in progress**, pending the short finish-up checklist below). **Showtime Management** is the next major stage after Seat Management.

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

**Finish Seat Management (In Progress)** — followed by **Showtime Management** as the next major stage.

### Agreed Cinema Seating & Seat Generation Rules (Legend Cinema Model)

Hall-level seat-type rules are **implemented** (December 29, 2026); seat generation is **in progress**.

- Each cinema hall has **exactly one** seat type (`Standard`, `VIP`, or `Premium`), selected when creating or editing the hall.
- Current base prices: `Standard` `$3`, `VIP` `$6`, `Premium` `$9`. The `$1` weekend surcharge remains a future booking-calculation rule.
- Intended capacity hierarchy (business guideline, **not** hardcoded validation; **no fixed seat counts**): `Standard` > `VIP` > `Premium`. The admin determines actual capacity.
- **Seat Generation Rules (to finish implementing):**
  1. Admin selects an existing hall.
  2. Admin enters the number of rows.
  3. Admin enters the number of seats per row.
  4. Seat labels are generated automatically: `A1`, `A2`, `A3`, `B1`, `B2`, `B3`, etc.
  5. Every generated seat inherits `seat_type_id` from its selected hall.
  6. Every generated seat starts with `active` status.
  7. An admin can generate seats only if the selected hall currently has zero seats.
  8. Admin cannot individually change a seat's type or price.
  9. Admin can edit seat status between Active and Inactive.
  10. Seats with booking history must be protected from deletion.

### Verified Current State of Seat Management (December 29, 2026)

- **Code Review Assessment:** **READY WITH MINOR ISSUES** (read-only review completed; Seat Management stays **in progress** until the remaining items below are completed).
- **`halls` table:** includes `id`, `cinema_id`, `seat_type_id` (required FK → `seat_types.id`, no cascade deletion), `name`, `screening_format`, timestamps.
- **`Hall` model:** `cinema()`, `seatType()`, `seats()`, `showtimes()`.
- **`SeatType` model:** `seats()`, `halls()`.
- **`seats` table** (`2026_12_18_084932_create_seats_table.php` + `2026_12_29_042309_add_status_to_seats_table.php`): `id`, `hall_id`, `seat_type_id`, `seat_row`, `seat_number`, `status` (default `'active'`), timestamps, `UNIQUE (hall_id, seat_row, seat_number)`.
- **`Seat` model:** `hall()`, `seatType()`, `bookingSeats()`; `#[Fillable]` includes `hall_id`, `seat_type_id`, `seat_row`, `seat_number`, and `status`.
- **Routes (`routes/web.php`):** `Route::resource('/admin/seats', SeatController::class)->except(['show']);` is registered inside `['auth', 'role:admin,super_admin']` (verified via `php artisan route:list --name=seats -v`).
- **`SeatController`** (`app/Http/Controllers/Admin/SeatController.php`): all 6 methods implemented (`index`, `create`, `store`, `edit`, `update`, `destroy`) — no `$seatTypes = SeatType::all()`. Index runs **4 SQL queries total (no N+1)**.
- **Blade views under `resources/views/admin/seats/`:** all 3 implemented with Tailwind CSS 4:
  - `index.blade.php` — hall selector cards, visual cinema seat map (curved `SCREEN`, armchair SVG seats, left/right row labels, legend), Selected Seat Inspector (1-click Active/Inactive toggle, edit link, booking-history delete guard), List View toggle with status filters, role-aware Back to Dashboard link.
  - `create.blade.php` — hall preselection via `?hall_id=`, inherited seat type/price display, and Live Layout Preview.
  - `edit.blade.php` — seat label badge, read-only inherited seat info, `Seat Status` select, Back/Cancel links returning to the hall map.
- **Dashboards:** `resources/views/admin/dashboard.blade.php` links to `route('seats.index')`; `resources/views/super_admin/dashboard.blade.php` is **not yet linked** (still a static placeholder card).
- **Checks passed:** `php -l`, `route:list --name=seats -v`, `view:cache`, `npm run build` (86 ms), `php artisan test` (**13 tests, 105 assertions** — no Seat tests yet), and in-memory SQLite HTTP kernel checks (auth, validation, `3 × 5` & `26 × 1` generation, tamper resistance, duplicate prevention, free delete, booking-history protection).
- **Not yet tested live:** Chrome interactive UI checks (clicking seats, inspector toggle, confirm dialog, List View filters, Live Preview, mobile view) and live MySQL verification.

**Why this comes next:** Showtimes require `movie_id` and `hall_id`, and customer seat selection/booking requires individual seats in each hall linked to `seat_types` (`Standard`, `VIP`, `Premium`). Completing Seat Management prepares the database and UI needed before Showtime Management.

## Tasks to Do Next

When resuming development, finish these Seat Management items (from the December 29, 2026 review):

1. Link the **Seat Management** card on `resources/views/super_admin/dashboard.blade.php` to `route('seats.index')` (and update its subtitle to `"Generate, edit, and manage cinema hall seats."`).
2. Harden `SeatController::store()` concurrency: move `Hall::whereKey($validated['hall_id'])->lockForUpdate()->firstOrFail()` and the `exists()` check inside `DB::transaction()` (and similarly consider locking in `HallController::update()` when checking seats before changing `seat_type_id`).
3. Add a generous technical safety `max` on `seats_per_row` (not tied to `Standard`/`VIP`/`Premium`) and optionally chunk `Seat::insert()`.
4. Add `tests/Feature/SeatManagementTest.php` covering authorization (guest/customer/inactive admin/admin/super_admin), empty states, generation & `A..Z` labels, `seat_type_id` inheritance & default `active` status, duplicate prevention, validation, status updates & tamper resistance, booking-history deletion protection, and dashboard links.
5. Run live Chrome visual/interactive checks and real MySQL checks (and decide if row order should stay `A` closest to `SCREEN` or flip to highest row like `H` closest to `SCREEN`).
6. Update `README.md`, `DEVELOPMENT_PROGRESS.md`, and `NEXT_TASK.md` to mark Seat Management complete, then move to the next major stage: **Showtime Management** → **Seat Selection & Booking (Demo Payment)** → **Booking History & Receipts** → **Admin Account Management** (Super Admin).
7. Later polish / optional follow-ups (kept separate so they don't block core progress): minor Movie/Cinema/Hall/Seat UI/wording/blank-line cleanup, `routes/web.php` comment update, live empty-state checks, and dedicated automated feature tests for Movies & Cinemas.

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
