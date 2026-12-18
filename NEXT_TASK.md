# CineBook — Next Task

## Current Stage

Eloquent Models — `User.php` reviewed; 8 models remaining.

## Current Situation

- All 9 CineBook migration files (`users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`) ran via `php artisan migrate` without errors (`11` total migrations `Ran`), and all 9 tables were verified in MySQL Workbench.
- Reviewed `app/Models/User.php` and confirmed it is correct as-is (`Authenticatable`, `HasFactory`, `Notifiable`, `#[Fillable(['name', 'email', 'password'])]`, `#[Hidden(['password', 'remember_token'])]`, `hashed` cast; `role` and `status` intentionally excluded from fillable).
- Confirmed `app/Models/` currently contains only `User.php`.
- Remaining 8 Eloquent models, model relationships, seeders, and authentication have not been created yet.
- `DEVELOPMENT_PROGRESS.md` has been updated.

## Next Main Goal

Create the remaining 8 Eloquent models one step at a time (keeping `User.php` unchanged unless a problem is discovered), then add model relationships, database seeders, and authentication.

## Tasks to Do Next

1. Create the remaining 8 Eloquent models one step at a time:
   - `Movie`
   - `Cinema`
   - `Hall`
   - `SeatType`
   - `Seat`
   - `Showtime`
   - `Booking`
   - `BookingSeat`
2. Implement Eloquent model relationships across all 9 models.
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
