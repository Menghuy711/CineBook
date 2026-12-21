# CineBook — Next Task

## Current Stage

Eloquent Models – Completed (18 relationships implemented and Tinker-tested).

## Current Situation

- All 9 CineBook migration files ran via `php artisan migrate` (`11` total migrations `Ran`) and were verified in MySQL Workbench.
- All 9 Eloquent models exist and passed `php -l` with no syntax errors (`User.php` keeps `role` and `status` out of fillable).
- **All 18 Eloquent relationships (9 `HasMany` / `BelongsTo` pairs) are implemented, syntax-checked (`php -l`), and tested in Laravel Tinker:**
  1. `Cinema::halls()` ↔ `Hall::cinema()`
  2. `SeatType::seats()` ↔ `Seat::seatType()`
  3. `Hall::seats()` ↔ `Seat::hall()`
  4. `Movie::showtimes()` ↔ `Showtime::movie()`
  5. `Hall::showtimes()` ↔ `Showtime::hall()`
  6. `User::bookings()` ↔ `Booking::user()`
  7. `Showtime::bookings()` ↔ `Booking::showtime()`
  8. `Booking::bookingSeats()` ↔ `BookingSeat::booking()`
  9. `Seat::bookingSeats()` ↔ `BookingSeat::seat()`
- Tinker confirmed all 18 relationship methods return their expected relationship objects with no errors. *(Actual retrieval of related database records has not yet been tested.)*
- Database seeders and authentication have not started yet.
- Workflow note: The developer writes the application code themselves and uses Antigravity only for updating progress files, Git, GitHub, inspection, and error diagnosis.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Create **Database Seeders** for initial CineBook data. Authentication remains a later task.

## Tasks to Do Next

1. Create a seeder for seat types (`Standard`, `VIP`, `Premium`) with starting base prices of **$3**, **$6**, and **$9**.
2. Create a seeder for the initial **Super Admin** account.
3. Run and verify the seeded records in MySQL (and test retrieving related records once data exists).
4. Later task: develop authentication (shared login page and role-based redirects for `customer`, `admin`, and `super_admin`).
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
