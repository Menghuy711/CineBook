# CineBook — Next Task

## Current Stage

Database Migrations — 6 of 9 written (`showtimes` is next).

## Current Situation

- 6 of the 9 migration files are written and checked (none migrated yet — `php artisan migrate` will run once after all 9 are ready):
  1. `users` (added `role` default `customer`, `status` default `active`; kept out of `User.php` `fillable`)
  2. `movies` (required `title`, `description`, `genre`, `duration`, `release_date`; nullable `poster`)
  3. `cinemas` (required `name`, `address`, `city`; nullable `phone` as text)
  4. `seat_types` (unique `name`, `base_price` `decimal(8, 2)`; prices `$3/$6/$9` will be seeded later)
  5. `halls` (`cinema_id` FK, required `name` and `screening_format` as text)
  6. `seats` (`hall_id` and `seat_type_id` FKs, `seat_row` text, `seat_number` int, unique `(hall_id, seat_row, seat_number)`)
- All foreign keys are required (`NOT NULL`) with no `cascadeOnDelete`.

## Next Main Goal

Confirm the `showtimes` columns, write the remaining 3 migrations (`showtimes`, `bookings`, `booking_seats`), and run `php artisan migrate` once.

## Tasks to Do Next

1. Confirm the proposed `showtimes` columns: `movie_id` FK, `hall_id` FK, `show_date` (date), `start_time` (time), `status` (default `scheduled`), no cascade delete (overlapping showtimes checked later in Laravel validation).
2. Create `showtimes` migration.
3. Create `bookings` migration.
4. Create `booking_seats` migration.
5. Run `php artisan migrate` once and verify all 9 tables in MySQL Workbench.
6. Update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md`, then commit and push.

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
