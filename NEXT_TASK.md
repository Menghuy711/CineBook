# CineBook — Next Task

## Current Stage

Movie Management — Edit Movie Testing (as of December 26, 2026) — **Edit Movie** is implemented and initial checks have passed, **but full manual testing is NOT finished yet.** Next: finish testing Edit Movie, then continue with **Delete Movie**.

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
  - **Edit Movie progress (December 26, 2026):**
    - Implemented `edit()` and `update()` in `app/Http/Controllers/Admin/MovieController.php`.
    - Built `resources/views/admin/movies/edit.blade.php` with a prefilled form using `old()`, `@error` validation messages, current poster display, optional poster replacement (`jpg`, `jpeg`, `png`, `webp`, max 2 MB), and `PUT` form submission.
    - Added logic to save a new poster and delete the old poster via `Storage::disk('public')->delete(...)` after a successful database update.
    - Confirmed `Movie` model casts `release_date` as a `date`, and `movies` resource routes include `edit` and `update`.
    - Initial checks passed: `php -l app/Http/Controllers/Admin/MovieController.php`, `php artisan view:cache`, `php artisan route:list --name=movies`, `"Movie updated successfully!"` notification displayed, and MySQL Workbench showed movie records and poster paths.
    - **Complete manual testing is NOT finished yet** (see Tasks to Do Next).
  - `php artisan test` passes (**4 tests passed, 5 assertions**), covering default example tests and 2 auth tests — Movie Management does not have dedicated automated tests yet.
  - **Delete Movie** has **not** been implemented yet (`destroy()` is not yet in `MovieController.php`).
- **Known follow-up items (found during review):**
  - `resources/views/super_admin/dashboard.blade.php` still has a static **Movie Management** `<div>` (not linked to `route('movies.index')`).
  - `resources/views/admin/movies/index.blade.php` links **Back to Dashboard** only to `route('admin.dashboard')`, which returns HTTP `403` for `super_admin` under Option A.
  - Optional polish: tighten `accept="image/*"` on the poster input in `create.blade.php` to match backend `jpg,jpeg,png,webp` validation and mention allowed formats / 2 MB limit (already done in `edit.blade.php`); fix singular/plural `"1 Movies"` / `"Showing 1 movies"` text; add automated tests for Movie Management.

## Next Main Goal

**Finish testing the Edit Movie feature**, starting with updating movie details without uploading a new poster. After all Edit Movie tests pass, continue with **Delete Movie** according to the existing project plan.

## Tasks to Do Next

1. Test editing movie details without replacing the poster.
2. Confirm the existing poster remains unchanged.
3. Test replacing a poster with a new valid image.
4. Confirm the new poster displays correctly.
5. Confirm the old poster file is deleted.
6. Test validation errors for invalid poster uploads.
7. Implement Delete Movie (`destroy()`) with poster cleanup and confirmation.
8. Fix Super Admin navigation (link Movie Management on `super_admin/dashboard.blade.php` and make **Back to Dashboard** in `admin/movies/index.blade.php` route by role).
9. Test the complete Movie Management feature and add dedicated feature tests (plus optionally expand `tests/Feature/AuthenticationTest.php`).
10. After Movie Management is completed and tested, update `README.md`, `DEVELOPMENT_PROGRESS.md`, and `NEXT_TASK.md`.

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
