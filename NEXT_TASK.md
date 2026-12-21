# CineBook — Next Task

## Current Stage

Eloquent Models — Relationships next (8 models created; seeders and auth remaining).

## Current Situation

- All 9 CineBook migration files ran via `php artisan migrate` (`11` total migrations `Ran`) and were verified in MySQL Workbench.
- `app/Models/User.php` is reviewed and unchanged (`role` and `status` intentionally kept out of fillable).
- All 8 remaining Eloquent models (`Movie`, `Cinema`, `Hall`, `SeatType`, `Seat`, `Showtime`, `Booking`, `BookingSeat`) have been created with `#[Fillable]` fields, and `casts()` are added to `Movie`, `SeatType`, `Showtime`, `Booking`, and `BookingSeat`.
- All 9 model files passed `php -l` with no syntax errors.
- Eloquent model relationships, seeders, and authentication are not done yet.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, and GitHub.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Add Eloquent model relationships across all 9 models, then create database seeders, then proceed to authentication.

## Tasks to Do Next

1. Implement Eloquent model relationships across all 9 models (`User`, `Movie`, `Cinema`, `Hall`, `SeatType`, `Seat`, `Showtime`, `Booking`, `BookingSeat`).
2. Create database seeders (`seat_types` starting prices `$3 / $6 / $9` and the initial Super Admin account) and verify in MySQL.
3. Proceed to authentication (shared login page and role-based redirects for `customer`, `admin`, and `super_admin`).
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
