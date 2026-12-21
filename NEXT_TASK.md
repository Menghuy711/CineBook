# CineBook — Next Task

## Current Stage

Eloquent Models — All 18 relationships written (Tinker testing & seeders next).

## Current Situation

- All 9 CineBook migration files ran via `php artisan migrate` (`11` total migrations `Ran`) and were verified in MySQL Workbench.
- All 9 Eloquent models exist and passed `php -l` with no syntax errors (`User.php` keeps `role` and `status` out of fillable).
- **All 18 Eloquent relationships (9 pairs) are implemented and syntax-checked:**
  - `Cinema::halls()` ↔ `Hall::cinema()`
  - `SeatType::seats()` ↔ `Seat::seatType()`
  - `Hall::seats()` ↔ `Seat::hall()`
  - `Movie::showtimes()` ↔ `Showtime::movie()`
  - `Hall::showtimes()` ↔ `Showtime::hall()`
  - `User::bookings()` ↔ `Booking::user()`
  - `Showtime::bookings()` ↔ `Booking::showtime()`
  - `Booking::bookingSeats()` ↔ `BookingSeat::booking()`
  - `Seat::bookingSeats()` ↔ `BookingSeat::seat()`
- Relationships have **not** been tested in Laravel Tinker yet.
- Seeders and authentication are not done yet.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Test the Eloquent relationships using Laravel Tinker, then create database seeders, then proceed to authentication.

## Tasks to Do Next

1. Test the model relationships using Laravel Tinker.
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
