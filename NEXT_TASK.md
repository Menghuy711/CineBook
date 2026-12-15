# CineBook — Next Task

## Current Stage

Environment Setup — Laravel, PHP, Composer, and MySQL.

## Current Situation

- GitHub repository has been created.
- README.md, PROJECT_CONTEXT.md, DEVELOPMENT_RULES.md, SYSTEM_REQUIREMENTS.md, and AI_WORKFLOW.md are ready.
- System requirements, 3 user roles (`customer`, `admin`, `super_admin`), essential features, and 9 database tables are documented in SYSTEM_REQUIREMENTS.md.
- Ticket pricing ($3/$6/$9 weekday, +$1 weekend), duplicate booking prevention (Laravel transactions, row locking, `UNIQUE (booking_id, seat_id)`), and cancellation rules are approved.
- Entity Relationship Diagram (`CineBook_ERD.drawio`) is finalized and approved (all 9 relationships passed review with Claude).
- DEVELOPMENT_PROGRESS.md has been updated.

## Next Main Goal

Set up the Laravel development environment on the developer's computer before writing application code.

## Tasks to Do Next

1. Check PHP version and installation.
2. Check Composer installation.
3. Check MySQL installation and service status.
4. Install and configure a new Laravel project.
5. Do not start coding features yet until environment setup is verified.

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
