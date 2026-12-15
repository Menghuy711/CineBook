# CineBook — Next Task

## Current Stage

Environment Setup Complete — Preparing Laravel for Database Migrations.

## Current Situation

- GitHub repository is up to date, including `docs/CineBook_ERD.drawio` and `docs/CineBook_ERD.drawio.png`.
- All 7 documentation files (`README.md`, `PROJECT_CONTEXT.md`, `DEVELOPMENT_RULES.md`, `SYSTEM_REQUIREMENTS.md`, `AI_WORKFLOW.md`, `DEVELOPMENT_PROGRESS.md`, `NEXT_TASK.md`) are ready.
- Entity Relationship Diagram (`CineBook_ERD.drawio`) is finalized and approved.
- **Laravel 13.47.0** is installed in `CineBook` (without its AI toolkit).
- **MySQL 8.0.46** is running, database `cinebook` is created and verified empty (`SHOW TABLES;` -> Empty set).
- `.env` is configured locally for MySQL (and ignored by `.gitignore`, never pushed to GitHub), and `php artisan db:show` confirmed the connection.

## Next Main Goal

Review the approved database design and prepare Laravel to create the 9-table migrations (one step at a time).

## Tasks to Do Next

1. Review `SYSTEM_REQUIREMENTS.md` and `docs/CineBook_ERD.drawio` together before creating migrations.
2. Confirm the exact `users.status` (`active` / `inactive`) and `showtimes.status` (`scheduled` / `cancelled`) values.
3. Plan and create the Laravel database migrations for the 9 approved tables, one step at a time.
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
