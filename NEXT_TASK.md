# CineBook — Next Task

## Current Stage

Eloquent Models — Relationships (in progress).

## Current Situation

- All 9 CineBook migration files ran via `php artisan migrate` (`11` total migrations `Ran`) and were verified in MySQL Workbench.
- All 9 Eloquent models exist and passed `php -l` with no syntax errors (`User.php` unchanged; `role` and `status` kept out of fillable).
- **Completed relationships (5):**
  - `Cinema::halls()` (`HasMany`)
  - `Hall::cinema()` (`BelongsTo`)
  - `Hall::seats()` (`HasMany`)
  - `SeatType::seats()` (`HasMany`)
  - `Seat::seatType()` (`BelongsTo`)
- **Remaining relationships still to add:**
  - `Seat::hall()` (`BelongsTo`) and `Seat::bookingSeats()` (`HasMany`)
  - `Hall::showtimes()` (`HasMany`)
  - `Movie::showtimes()` (`HasMany`)
  - `Showtime::movie()` (`BelongsTo`), `Showtime::hall()` (`BelongsTo`), and `Showtime::bookings()` (`HasMany`)
  - `User::bookings()` (`HasMany`)
  - `Booking::user()` (`BelongsTo`), `Booking::showtime()` (`BelongsTo`), and `Booking::bookingSeats()` (`HasMany`)
  - `BookingSeat::booking()` (`BelongsTo`) and `BookingSeat::seat()` (`BelongsTo`)
- Seeders and authentication are not done yet.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Finish the remaining Eloquent model relationships across the models, then create database seeders, then proceed to authentication.

## Tasks to Do Next

1. Finish adding the remaining Eloquent relationships (starting with `Seat::hall()` and the remaining `Movie`, `Hall`, `Showtime`, `User`, `Booking`, and `BookingSeat` relationships).
2. Test relationships with `php -l` (and optionally Tinker).
3. Create database seeders (`seat_types` starting prices `$3 / $6 / $9` and the initial Super Admin account) and verify in MySQL.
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
