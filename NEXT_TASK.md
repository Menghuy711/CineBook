# CineBook — Next Task

## Current Stage

Movie Management — In Progress (as of December 25, 2026) — Add Movie is implemented and working; success notification has been updated (awaiting browser confirmation). Ready to continue with **Edit Movie**.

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
  - Created `resources/views/admin/movies/index.blade.php`, `create.blade.php`, and empty placeholder `edit.blade.php`.
  - Manually tested adding a movie (**Interstellar**, `Sci-Fi`, `169` min, with poster uploaded and displayed).
  - Updated the success notification in `index.blade.php` (moved outside and above the Statistics grid, styled with Tailwind CSS 4, dismiss button, `role="status"`, `aria-live="polite"`); **browser confirmation is still pending.**
  - `php artisan test` passes (**4 tests passed, 5 assertions**), covering default example tests and 2 auth tests — Movie Management does not have dedicated automated tests yet.
  - **Edit Movie** and **Delete Movie** have **not** been implemented yet (`edit.blade.php` is empty; `edit()`, `update()`, `destroy()` are not yet in `MovieController.php`).
- **Known follow-up items (found during review):**
  - `resources/views/super_admin/dashboard.blade.php` still has a static **Movie Management** `<div>` (not linked to `route('movies.index')`).
  - `resources/views/admin/movies/index.blade.php` links **Back to Dashboard** only to `route('admin.dashboard')`, which returns HTTP `403` for `super_admin` under Option A.
  - Optional polish: tighten `accept="image/*"` on the poster input to match backend `jpg,jpeg,png,webp` validation and mention allowed formats / 2 MB limit; fix singular/plural `"1 Movies"` / `"Showing 1 movies"` text; add automated tests for Movie Management.

## Next Main Goal

**Finish Movie Management — Edit Movie, Update Movie, and Delete Movie** (starting with **Edit Movie**).

## Tasks to Do Next

1. Confirm in the browser that the updated green success notification appears cleanly above the **Total Movies** and **Collection Status** cards after creating a movie (and closes when clicking `×`).
2. Implement `edit()` and `update()` in `app/Http/Controllers/Admin/MovieController.php`.
3. Build `resources/views/admin/movies/edit.blade.php` (pre-filled form with validation errors and `old()` support).
4. Add poster replacement and old-poster cleanup when updating a movie poster.
5. Test updating movie details and posters.
6. Implement Delete Movie (`destroy()`) with poster cleanup and confirmation.
7. Fix Super Admin navigation (link Movie Management on `super_admin/dashboard.blade.php` and make **Back to Dashboard** in `admin/movies/index.blade.php` route by role).
8. Test the complete Movie Management feature and add dedicated feature tests (plus optionally expand `tests/Feature/AuthenticationTest.php`).
9. After Movie Management is completed and tested, update `README.md`, `DEVELOPMENT_PROGRESS.md`, and `NEXT_TASK.md`.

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
