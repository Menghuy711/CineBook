# CineBook — Next Task

## Current Stage

Cinema Management — In Progress (December 28, 2026) — Migrations, `Cinema` model, `CinemaController`, and routes are completed. Next: implement the **Cinema Create form** (`resources/views/admin/cinemas/create.blade.php`).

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

- **Cinema Management backend foundation completed (December 28, 2026):**
  - Migrations completed: `2026_12_18_084014_create_cinemas_table.php`, `2026_12_28_050130_add_operating_hours_and_google_map_link_to_cinemas_table.php`, and `2026_12_28_050931_increase_google_map_link_column_length_in_cinemas_table.php`.
  - Fields: `name` (required, `VARCHAR(255)`), `address` (required, `VARCHAR(255)`), `city` (required, `VARCHAR(255)`), `phone` (optional, `VARCHAR(255)`), `opening_time` (required, `TIME`, 24-hour `H:i`), `closing_time` (required, `TIME`, 24-hour `H:i`), and `google_map_link` (required, `VARCHAR(2048)`, `url:http,https`, max 2,048 characters).
  - `app/Models/Cinema.php` updated with all 7 `#[Fillable]` fields; `halls()` `HasMany` relationship preserved.
  - `app/Http/Controllers/Admin/CinemaController.php` configured with CRUD methods, validation, and deletion protection (cannot delete a cinema with existing halls).
  - `routes/web.php` registers `Route::resource('/admin/cinemas', CinemaController::class)->except(['show'])` inside `['auth', 'role:admin,super_admin']`.
  - **Not yet completed:** Cinema Create form (`create.blade.php` empty), Cinema Edit form (`edit.blade.php` empty), Cinema Index page updates (`index.blade.php` needs operating hours and Google Maps link), and full Cinema CRUD testing.

## Next Main Goal

**Implement the Cinema Create form** (`resources/views/admin/cinemas/create.blade.php`).

**Why this comes next:** The database schema, model, controller, and routes for Cinema Management are already complete, and `create.blade.php` is currently empty. Building the Create form next lets you add cinema branches through the browser before finishing the Edit form, Index page updates, and full Cinema CRUD testing.

## Tasks to Do Next

1. Implement the Cinema Create form in `resources/views/admin/cinemas/create.blade.php` using Tailwind CSS 4 with `@csrf`, `old()`, and `@error(...)` for:
   - `name` (required text)
   - `address` (required text)
   - `city` (required text)
   - `phone` (optional text)
   - `opening_time` (required `type="time"`, 24-hour `H:i`)
   - `closing_time` (required `type="time"`, 24-hour `H:i`)
   - `google_map_link` (required `type="url"`, HTTP/HTTPS, max 2,048 characters)
2. Implement the Cinema Edit form in `resources/views/admin/cinemas/edit.blade.php` (`@csrf`, `@method('PUT')`, prefilled `old()`, formatting `opening_time` and `closing_time` as `H:i`).
3. Update `resources/views/admin/cinemas/index.blade.php` to display operating hours and the Google Maps link (`target="_blank" rel="noopener noreferrer"`) and update the empty-state `<td colspan>`.
4. Test full Cinema Management CRUD (create, read, update, delete without halls, blocked delete with existing halls, and validation for times and URLs).
5. After Cinema Management, continue in project order: **Hall & Seat Management** → **Showtime Management** → **Seat Selection & Booking (Demo Payment)** → **Booking History & Receipts** → **Admin Account Management** (Super Admin).
6. Later polish / optional follow-ups (kept separate so they don't block core progress): Super Admin navigation links (Movie Management & role-aware Back to Dashboard links), minor Movie Management UI/accessibility improvements, empty-state UI check, and automated feature tests.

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
