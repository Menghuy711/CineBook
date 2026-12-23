# CineBook — Next Task

## Current Stage

Authentication — In Progress (All core auth tests passed; role-based redirects, dashboards & middleware next).

## Current Situation

- Database migrations (9 tables), all 9 Eloquent models, all 18 relationships (tested with real records and cleaned up), and 3 seeders (`SeatTypeSeeder`, `SuperAdminSeeder`, `DatabaseSeeder`) are completed.
- **Core Authentication is implemented locally** (all passed `php -l`):
  - `app/Http/Controllers/AuthController.php`: `showLogin()`, `showRegister()`, `login()` (`active` status required, session regenerate, generic error message), `logout()` (invalidate session, regenerate CSRF token), and `register()` (unique email, min 8-char confirmed password, `User::create()`, auto-login, session regenerate).
  - `routes/web.php`: `GET /login`, `POST /login`, `GET /register`, `POST /register`, `POST /logout`.
  - Blade views: `resources/views/auth/login.blade.php` and `resources/views/auth/register.blade.php`.
  - Logout `POST` form with `@csrf` protection added to `resources/views/welcome.blade.php`.
- **Completed authentication tests:**
  - Registration page displays, creates a `customer` with `active` status and hashed password in MySQL, and redirects to `/`.
  - Login with the registered customer account succeeds and redirects to `/`.
  - Duplicate email validation tested successfully (displays `"The email has already been taken."`).
  - Password confirmation test completed.
  - Logout tested successfully (redirects to `/` and navigation changes back to `Log in` and `Register`).
  - Invalid registration input tests passed via Laravel Validator (`AuthController::register()` rules): empty fields, invalid email format, short password (7 chars), password mismatch, name > 255 chars, duplicate email.
  - Incorrect login credentials & inactive account tests passed via `Auth::attempt` (temporary user rolled back via `DB::rollBack()`): wrong email rejected, wrong password rejected, inactive account rejected, active account allowed.
- **Still NOT completed:**
  - Role-based redirects for `customer`, `admin`, and `super_admin`.
  - Dashboard implementation.
  - Authentication middleware and route protection.
  - Final authentication security review.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Implement **role-based redirects** (`customer`, `admin`, `super_admin`), **dashboards**, and **authentication middleware / route protection**, then perform a final authentication security review.

## Tasks to Do Next

1. Plan and implement role-based redirects after login (`customer`, `admin`, `super_admin`).
2. Create basic dashboard views/routes for each role.
3. Add authentication and role-based middleware to protect routes.
4. Perform a final authentication security review, then update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md` and commit/push after testing.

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
