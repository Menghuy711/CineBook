# CineBook — Next Task

## Current Stage

Database Migrations — Ready to start coding `users` migration.

## Current Situation

- GitHub repository is up to date, including `docs/CineBook_ERD.drawio` and `docs/CineBook_ERD.drawio.png`.
- All 7 documentation files (`README.md`, `PROJECT_CONTEXT.md`, `DEVELOPMENT_RULES.md`, `SYSTEM_REQUIREMENTS.md`, `AI_WORKFLOW.md`, `DEVELOPMENT_PROGRESS.md`, `NEXT_TASK.md`) are ready.
- Laravel 13.47.0 is installed and connected to the empty `cinebook` MySQL 8.0.46 database.
- Verified `php artisan migrate:status` returned `ERROR Migration table not found.` (no migrations have run yet).
- Confirmed status values: `users.status` (`active` / `inactive`) and `showtimes.status` (`scheduled` / `cancelled`).
- Approved **Option A**: edit `database/migrations/0001_01_01_000000_create_users_table.php` to add `role` (default `customer`) and `status` (default `active`).
- Approved keeping `role` and `status` out of `User.php`'s `fillable` list for security.
- Approved migration order: `users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`.

## Next Main Goal

Implement the `users` migration first, then create the remaining 8 CineBook migrations in order, one step at a time.

## Tasks to Do Next

1. Review the exact code for `database/migrations/0001_01_01_000000_create_users_table.php` (adding `role` and `status`) and apply it after approval.
2. Create the remaining 8 migrations in safe foreign-key order (`movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`).
3. Run `php artisan migrate` and verify all tables in MySQL.
4. Update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md`, then commit and push.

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
