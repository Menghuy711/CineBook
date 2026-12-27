# CineBook — Next Task

## Current Stage

Movie Management CRUD Complete & Verified (December 27, 2026) — **Create, Read, Update, and Delete Movie** are implemented, tested, and pushed (`2dde410`). Next: **Cinema Management** (first step of Cinema & Hall Management).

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
  - `resources/views/super_admin/dashboard.blade.php` still has a static **Movie Management** `<div>` (not linked to `route('movies.index')`).
  - `resources/views/admin/movies/index.blade.php` links **Back to Dashboard** only to `route('admin.dashboard')`, which returns HTTP `403` for `super_admin` under Option A.
  - Optional polish: tighten `accept="image/*"` on the poster input in `create.blade.php` to match backend `jpg,jpeg,png,webp` validation and mention allowed formats / 2 MB limit (already done in `edit.blade.php`); fix singular/plural `"1 Movies"` / `"Showing 1 movies"` text; fix movie list spacing/overflow and the `Current Poster` label observation; add automated feature tests for Movie Management.

## Next Main Goal

**Develop Cinema Management (CRUD)** — the first part of priority #6 (**Cinema and Hall Management**) in `PROJECT_CONTEXT.md` and `README.md`.

**Why Cinema Management comes next:** In the database schema, `halls` requires a valid `cinema_id` foreign key referencing `cinemas`, and `showtimes` requires both `movie_id` and `hall_id`. Building Cinema Management right after Movie Management sets up the required parent records before Hall & Seat Management and Showtime Management.

## Tasks to Do Next

1. Review the `cinemas` migration (`name`, `address`, `city`, `phone`), `app/Models/Cinema.php`, and the `halls()` relationship (no schema changes expected).
2. Add resource routes for Cinema Management under `['auth', 'role:admin,super_admin']` and link **Cinema Management** on the Admin Dashboard (and Super Admin Dashboard when wiring navigation).
3. Create `app/Http/Controllers/Admin/CinemaController.php` with `index()`, `create()`, `store()`, `edit()`, `update()`, and `destroy()` (blocking deletion when `$cinema->halls()->exists()`).
4. Build Tailwind CSS 4 Blade views under `resources/views/admin/cinemas/` (`index`, `create`, `edit`) with validation errors and success/error notifications.
5. Test Cinema Management CRUD thoroughly (create, read, update, delete without halls, blocked delete with existing halls).
6. After Cinema Management, continue in project order: **Hall & Seat Management** → **Showtime Management** → **Seat Selection & Booking (Demo Payment)** → **Booking History & Receipts** → **Admin Account Management** (Super Admin).
7. Later polish / optional follow-ups (kept separate so they don't block core progress): Super Admin Movie Management & role-aware Back to Dashboard links, minor Movie Management UI/accessibility improvements, empty-state UI check, and automated feature tests.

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
