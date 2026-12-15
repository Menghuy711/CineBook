# CineBook — Next Task

## Current Stage

Project planning — Database Design & ERD.

## Current Situation

- GitHub repository has been created.
- README.md, PROJECT_CONTEXT.md, DEVELOPMENT_RULES.md, and AI_WORKFLOW.md are ready.
- System requirements, 3 user roles (`customer`, `admin`, `super_admin`), essential features, and 9 database tables are documented in SYSTEM_REQUIREMENTS.md.
- Ticket pricing ($3/$6/$9 weekday, +$1 weekend), duplicate booking prevention (Laravel transactions, row locking, `UNIQUE (booking_id, seat_id)`), and cancellation rules are approved.
- First ERD draft (`CineBook_ERD.drawio`) was created in Draw.io.
- ERD relationships `CINEMAS -> HALLS -> SEATS` and `MOVIES -> SHOWTIMES` passed review.
- DEVELOPMENT_PROGRESS.md has been updated.

## Next Main Goal

Continue reviewing the remaining relationships in `CineBook_ERD.drawio` and finalize the ERD before starting Laravel setup.

## Tasks to Do Next

1. Review `HALLS -> SHOWTIMES` in `CineBook_ERD.drawio`.
2. Review the remaining foreign keys and relationships (`SEAT_TYPES -> SEATS`, `USERS -> BOOKINGS`, `SHOWTIMES -> BOOKINGS`, `BOOKINGS -> BOOKING_SEATS`, `SEATS -> BOOKING_SEATS`).
3. Finalize and approve the ERD before starting Laravel database migrations.
4. Update project documentation if any ERD changes are made, then move to Laravel environment setup.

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
