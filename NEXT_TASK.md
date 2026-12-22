# CineBook — Next Task

## Current Stage

Authentication — In Progress (Core login/register/logout implemented; edge-case testing next).

## Current Situation

- Database migrations (9 tables), all 9 Eloquent models, all 18 relationships (tested with real records and cleaned up), and 3 seeders (`SeatTypeSeeder`, `SuperAdminSeeder`, `DatabaseSeeder`) are completed.
- **Core Authentication is implemented locally** (all passed `php -l`):
  - `app/Http/Controllers/AuthController.php`: `showLogin()`, `showRegister()`, `login()` (`active` status required, session regenerate, generic error message), `logout()` (invalidate session, regenerate CSRF token), and `register()` (unique email, min 8-char confirmed password, `User::create()`, auto-login, session regenerate).
  - `routes/web.php`: `GET /login`, `POST /login`, `GET /register`, `POST /register`, `POST /logout`.
  - Blade views: `resources/views/auth/login.blade.php` and `resources/views/auth/register.blade.php`.
- **Happy-path testing completed:**
  - Registration page displays, creates a `customer` with `active` status and hashed password in MySQL, and redirects to `/`.
  - Login with the registered customer account succeeds and redirects to `/`.
- **Still NOT completed / untested:**
  - Duplicate email registration testing.
  - Password confirmation failure testing.
  - Invalid registration input testing.
  - Login with incorrect credentials testing.
  - Login rejection for inactive accounts.
  - Logout testing.
  - Role-based redirects for `customer`, `admin`, and `super_admin`.
  - Dashboard implementation.
  - Authentication middleware and route protection.
  - Final authentication security review.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Continue **Authentication testing**, starting with **duplicate email registration**, then complete the remaining auth tests, role-based redirects, dashboards, route protection, and security review.

## Tasks to Do Next

1. Test **duplicate email registration** (confirm Laravel rejects an already-registered email and shows an error message).
2. Test password confirmation failure and invalid registration inputs.
3. Test login with incorrect credentials and login rejection for an `inactive` account.
4. Test logout (confirm session invalidation and CSRF token regeneration).
5. Implement role-based redirects (`customer`, `admin`, `super_admin`), dashboards, and authentication middleware / route protection.
6. Perform a final authentication security review, then update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md` and commit/push after testing.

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
