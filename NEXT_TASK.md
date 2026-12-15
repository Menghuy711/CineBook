# CineBook — Next Task

## Current Stage

Environment Setup — Laravel, PHP, Composer, and MySQL.

## Current Situation

- GitHub repository is up to date, including `docs/CineBook_ERD.drawio` and `docs/CineBook_ERD.drawio.png`.
- All 7 documentation files (`README.md`, `PROJECT_CONTEXT.md`, `DEVELOPMENT_RULES.md`, `SYSTEM_REQUIREMENTS.md`, `AI_WORKFLOW.md`, `DEVELOPMENT_PROGRESS.md`, `NEXT_TASK.md`) are ready.
- Entity Relationship Diagram (`CineBook_ERD.drawio`) is finalized and approved.
- Environment check is complete: PHP 8.5.10, Composer 2.10.3, and MySQL 8.0.46 (running) are all installed.
- Laravel is not installed yet.

## Next Main Goal

Confirm Laravel 13 and the safe install plan, then install Laravel without overwriting existing documentation files.

## Tasks to Do Next

1. Decide yes or no on using **Laravel 13** (without its built-in AI toolkit) and the **safe install plan** (install in a temporary folder, copy into `CineBook` without overwriting `.md` files, delete temp folder after confirming).
2. Confirm the exact `users.status` and `showtimes.status` values in `SYSTEM_REQUIREMENTS.md`.
3. Install Laravel after developer approval and test that it runs.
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
