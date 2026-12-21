# CineBook — Next Task

## Current Stage

Database Seeders – Completed (all 3 seeders syntax-checked, run, and verified in Tinker).

## Current Situation

- All 9 CineBook migration files ran via `php artisan migrate` (`11` total migrations `Ran`) and were verified in MySQL Workbench.
- All 9 Eloquent models exist, passed `php -l`, and all 18 relationships (9 `HasMany` / `BelongsTo` pairs) returned their expected relationship objects in Laravel Tinker with no errors. *(Actual retrieval of related database records across all tables has not yet been tested.)*
- **Database Seeders are completed and verified:**
  - `database/seeders/SeatTypeSeeder.php`: seeded `Standard` (`$3.00`), `VIP` (`$6.00`), and `Premium` (`$9.00`) using `SeatType::updateOrCreate()`.
  - `database/seeders/SuperAdminSeeder.php`: seeded initial Super Admin (`Super Admin`, `superadmin@gmail.com`, role `super_admin`, status `active`) using `User::updateOrCreate()`, with `role` and `status` assigned directly (kept out of `fillable`) and password hashed via the `User` model's `hashed` cast. *(Plaintext password intentionally omitted from docs.)*
  - `database/seeders/DatabaseSeeder.php`: registered `SeatTypeSeeder` and `SuperAdminSeeder`, and removed temporary Test User factory creation.
  - All 3 seeders passed `php -l` with no syntax errors.
  - `php artisan db:seed` completed successfully; records verified via Laravel Tinker and password hashing verified via `Hash::check(...)` returning `true`.
- Authentication and feature modules have not started yet.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Complete **relationship record retrieval testing** (where records exist / as data is created), then move on to **Authentication**.

## Tasks to Do Next

1. Test actual retrieval of related database records in Laravel Tinker (currently only `seat_types` and the Super Admin `users` row are seeded; related tables like `cinemas`, `halls`, `seats`, `movies`, `showtimes`, `bookings`, and `booking_seats` are still empty until created/seeded).
2. Develop **Authentication** (shared login page, customer registration, logout, and role-based redirects for `customer`, `admin`, and `super_admin`).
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
