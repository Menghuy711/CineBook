# CineBook — Next Task

## Current Stage

Database Migrations — All 9 written (ready to run `php artisan migrate`).

## Current Situation

- All 9 CineBook migration files are written and checked (none migrated yet):
  1. `users` (added `role` default `customer`, `status` default `active`; kept out of `User.php` `fillable`)
  2. `movies` (required `title`, `description`, `genre`, `duration`, `release_date`; nullable `poster`)
  3. `cinemas` (required `name`, `address`, `city`; nullable `phone` as text)
  4. `seat_types` (unique `name`, `base_price` `decimal(8, 2)`; prices `$3/$6/$9` will be seeded later)
  5. `halls` (`cinema_id` FK, required `name` and `screening_format` as text)
  6. `seats` (`hall_id` and `seat_type_id` FKs, `seat_row` text, `seat_number` int, unique `(hall_id, seat_row, seat_number)`)
  7. `showtimes` (`movie_id` and `hall_id` FKs, `show_date`, `start_time`, `status` default `scheduled`)
  8. `bookings` (unique `booking_reference`, `user_id` and `showtime_id` FKs, `total_amount`, `booking_status` default `pending`, `payment_status` default `pending`, `payment_method` default `demo`)
  9. `booking_seats` (`booking_id` and `seat_id` FKs, `ticket_price`, `UNIQUE (booking_id, seat_id)`)
- All foreign keys are required (`NOT NULL`) with no `cascadeOnDelete`.

## Next Main Goal

Run `php artisan migrate` to create all tables in the `cinebook` MySQL database, verify them, and then move on to models/seeders/authentication.

## Tasks to Do Next

1. Run `php artisan migrate` and `php artisan migrate:status` to verify all migrations ran cleanly.
2. Verify all 9 CineBook tables in MySQL / MySQL Workbench.
3. Update `DEVELOPMENT_PROGRESS.md` and `NEXT_TASK.md`, then commit and push.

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
