# CineBook — Next Task

## Current Stage

Models, Seeders & Authentication (Database Migrations Complete).

## Current Situation

- All 9 CineBook migration files (`users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`) were executed via `php artisan migrate` without errors.
- `php artisan migrate:status` confirmed all 11 migrations (9 CineBook + 3 default Laravel migration files, 11 total) have status `Ran`.
- MySQL Workbench confirmed all 9 CineBook tables exist in the `cinebook` database.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Prepare Eloquent models and seeders (seat types and Super Admin), followed by authentication according to the existing project plan.

## Tasks to Do Next

1. Review and prepare Eloquent models and relationships for the 9 CineBook tables (keeping `role` and `status` out of `User.php`'s `fillable` list).
2. Create database seeders (such as `seat_types` starting prices `$3 / $6 / $9` and the initial Super Admin account).
3. Run and verify the seeders in MySQL.
4. Proceed to authentication (shared login page and role-based redirects for `customer`, `admin`, and `super_admin`).
5. Update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md`, then commit and push after testing.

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
