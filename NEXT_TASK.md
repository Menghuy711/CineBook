# CineBook — Next Task

## Current Stage

Authentication — In Progress (Registration, Login, Duplicate Email, Password Confirmation & Logout tests complete).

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
- **Still NOT completed / untested:**
  - Invalid registration input testing.
  - Login with incorrect credentials testing.
  - Login rejection for inactive accounts.
  - Role-based redirects for `customer`, `admin`, and `super_admin`.
  - Dashboard implementation.
  - Authentication middleware and route protection.
  - Final authentication security review.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Continue **Authentication testing**, starting with **invalid registration input testing**, then complete the remaining auth tests, role-based redirects, dashboards, route protection, and security review.

## Tasks to Do Next

1. Test **invalid registration inputs** (for example: empty/invalid fields or password shorter than 8 characters).
2. Test login with incorrect credentials (wrong email or wrong password).
3. Test login rejection for an `inactive` account.
4. Implement role-based redirects (`customer`, `admin`, `super_admin`), dashboards, and authentication middleware / route protection.
5. Perform a final authentication security review, then update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md` and commit/push after testing.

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
