# CineBook — Next Task

## Current Stage

Authentication — Ready to Start (Database, Models, Relationships & Seeders Completed).

## Current Situation

- All 9 CineBook migration files ran via `php artisan migrate` (`11` total migrations `Ran`) and were verified in MySQL Workbench.
- All 9 Eloquent models exist, passed `php -l`, and all 18 relationships (both sides of all 9 `HasMany` / `BelongsTo` pairs) were tested successfully in Laravel Tinker with actual database records.
- Temporary test records were deleted after testing; final Tinker verification confirmed:
  - `cinemas`: 0, `halls`: 0, `seats`: 0, `movies`: 0, `showtimes`: 0, `bookings`: 0, `booking_seats`: 0
  - `seat_types`: 3 (original seeded records preserved)
  - Super Admin (`superadmin@gmail.com`, role `super_admin`): `exists()` returned `true` (preserved)
- **Database Seeders are completed and verified:**
  - `database/seeders/SeatTypeSeeder.php`: seeded `Standard` (`$3.00`), `VIP` (`$6.00`), and `Premium` (`$9.00`) using `SeatType::updateOrCreate()`.
  - `database/seeders/SuperAdminSeeder.php`: seeded initial Super Admin (`Super Admin`, `superadmin@gmail.com`, role `super_admin`, status `active`) using `User::updateOrCreate()`, with `role` and `status` assigned directly (kept out of `fillable`) and password hashed via the `User` model's `hashed` cast. *(Plaintext password intentionally omitted from docs.)*
  - `database/seeders/DatabaseSeeder.php`: registered `SeatTypeSeeder` and `SuperAdminSeeder`, and removed temporary Test User factory creation.
  - All 3 seeders passed `php -l` with no syntax errors; `php artisan db:seed` completed successfully and password hashing was verified via `Hash::check(...)` returning `true`.
- Authentication and feature modules have not started yet.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` and `README.md` have been updated.

## Next Main Goal

Develop **Authentication** (shared login page, customer registration, logout, and role-based redirects for `customer`, `admin`, and `super_admin`), one step at a time.

## Tasks to Do Next

1. Review the existing Laravel authentication setup and plan the implementation (one shared login page, customer registration, logout, and role-based redirects for `customer`, `admin`, and `super_admin`).
2. Implement Authentication step by step (keeping `role` and `status` out of `User.php`'s `fillable` list) and test each part.
3. Continue with the remaining approved features: movie management, cinema management, hall and seat management, showtime management, seat selection, ticket booking, booking history, and admin dashboard.
4. Update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md`, then commit and push after testing.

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
