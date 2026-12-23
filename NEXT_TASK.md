# CineBook — Next Task

## Current Stage

Authentication — In Progress (Core auth tests & role-based redirects complete; dashboard views & middleware next).

## Current Situation

- Database migrations (9 tables), all 9 Eloquent models, all 18 relationships (tested with real records and cleaned up), and 3 seeders (`SeatTypeSeeder`, `SuperAdminSeeder`, `DatabaseSeeder`) are completed.
- **Core Authentication & Role-Based Redirects are implemented locally** (all passed `php -l`):
  - `app/Http/Controllers/AuthController.php`: `showLogin()`, `showRegister()`, `login()` (`active` status required, session regenerate, role-based redirects for `customer`, `admin`, `super_admin`, logs out invalid role, generic error message), `logout()` (invalidate session, regenerate CSRF token), and `register()` (unique email, min 8-char confirmed password, `User::create()`, auto-login, session regenerate).
  - `routes/web.php`: `GET /login`, `POST /login`, `GET /register`, `POST /register`, `POST /logout`, plus dashboard routes `GET /customer/dashboard`, `GET /admin/dashboard`, `GET /super-admin/dashboard`.
  - Blade views: `resources/views/auth/login.blade.php` and `resources/views/auth/register.blade.php`.
  - Logout `POST` form with `@csrf` protection added to `resources/views/welcome.blade.php`.
  - Empty dashboard placeholder files created: `resources/views/customer/dashboard.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/super_admin/dashboard.blade.php`.
- **Completed authentication tests:**
  - Registration, login, duplicate email (`"The email has already been taken."`), password confirmation, logout, invalid registration inputs (6 cases), wrong email/password, and inactive account rejection.
  - Role-based login redirects tested via `AuthController::login()` (with `DB::rollBack()`):
    - `customer` → `/customer/dashboard` (PASS)
    - `admin` → `/admin/dashboard` (PASS)
    - `super_admin` → `/super-admin/dashboard` (PASS)
    - Invalid role logged out and redirected to `/login` (PASS)
    - Wrong password still rejected (PASS)
- **Still NOT completed:**
  - Basic dashboard view content for `customer`, `admin`, and `super_admin` (currently empty files).
  - Authentication middleware and role-based route protection.
  - Final authentication security review (and `README.md` update after role-based auth is complete).
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Add basic placeholder content to the 3 dashboard views, then implement **authentication middleware and role-based route protection**, followed by a final authentication security review.

## Tasks to Do Next

1. Add simple placeholder content (title, logged-in user info, and Logout `POST` form with `@csrf`) to the 3 empty dashboard views (`customer/dashboard.blade.php`, `admin/dashboard.blade.php`, `super_admin/dashboard.blade.php`).
2. Add authentication middleware (`auth`) and role-based middleware so users can only access their own dashboard.
3. Test route protection (guests redirected to `/login`, wrong role blocked).
4. Perform a final authentication security review, update `README.md`, `DEVELOPMENT_PROGRESS.md`, and `NEXT_TASK.md`, then commit and push.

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
