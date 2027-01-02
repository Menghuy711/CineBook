# CineBook 🎬

**CineBook — Movie Ticket Booking System**

## 1. Project Introduction

CineBook is a web-based movie ticket booking system developed as a full-stack final course project.

It allows customers to browse movies, view cinema branches and showtimes, select available seats, book movie tickets with a simulated (demo) payment flow, view Digital Tickets (with unique QR code) in **My Tickets**, and simulate QR scan collection. Cinema administrators manage movies, cinemas, halls, seats, showtimes, and bookings through an admin dashboard, while the Super Admin manages both Admin accounts and Customer accounts.

## 2. Project Purpose

The main purpose of CineBook is to make movie ticket booking easier and more convenient through a simple, reliable web application built within a 1–2 month timeline.

To keep the project focused and achievable, CineBook does not include AI chatbots, AI recommendations, real online payment gateways, real-time seat updates, or email/SMS notifications.

## 3. Technologies Used

- **Backend:** Laravel 13.47.0 (PHP 8.5.10)
- **Database:** MySQL 8.0.46
- **Frontend:** HTML, CSS, JavaScript, Tailwind CSS 4
- **Package Manager:** Composer 2.10.3
- **Version Control:** Git and GitHub

## 4. User Roles

All three roles share one `users` table and one login page. After login, Laravel checks the user's `role` and redirects them to the appropriate dashboard:

- **Customer (`customer`):** Registers an account, browses movies, selects seats, books tickets via demo payment, and views their own booking history and Digital Tickets (with unique QR code and simulated scan collection).
- **Admin (`admin`):** Created by the Super Admin. Manages movies, cinema branches, halls, seats, seat categories/prices, showtimes, and bookings.
- **Super Admin (`super_admin`):** Created manually by the developer. Has all Admin management features through the Super Admin Dashboard (and does not access `/admin/dashboard` directly — Option A) and manages two separate account sections: **Admin Account Management** (create, view, search, view details, edit, deactivate, and reactivate) and **Customer Account Management** (view, search, view details, deactivate, and reactivate). Accounts are never permanently deleted.

## 5. Main System Features

### Customer
- Register and log in.
- Browse and search movies by title.
- View movie details, cinema branches, and showtimes.
- Select multiple available seats.
- Temporarily reserve selected seats for 10 minutes while completing checkout *(implemented & tested — `expires_at`, `store()`, `showPayment()`, `expire()`, and countdown JS complete)*.
- Book movie tickets and complete simulated (demo) payment *(completed & verified January 1, 2027)*.
- View Digital Tickets (with unique QR code), browse **My Tickets** split into **Upcoming** (`collected_at IS NULL`) and **History** (`collected_at IS NOT NULL`) tabs, and use simulated QR scan collection dialogs *(completed & verified January 2, 2027)*.

### Admin
- Log in to the Admin dashboard.
- Manage movies (Create, Read, Update, Delete).
- Manage cinema branches.
- Manage halls and seats (screening formats: 2D, 3D, 4DX, ScreenX, IMAX). Each hall has exactly one seat type (`Standard`, `VIP`, or `Premium`) selected when creating or editing the hall, and all seats inside a hall inherit that hall's seat type and share the same base ticket price. Hall capacity is set by the admin via rows and seats per row (no fixed seat counts). Seats are generated only for halls with zero seats, start with `active` status, can be toggled between Active and Inactive, cannot have individual type/price overrides, and are protected from deletion if they have booking history.
- Manage seat categories and base prices (`Standard`: `$3`, `VIP`: `$6`, `Premium`: `$9`; `+$1` weekend surcharge applies during future booking calculations).
- Manage showtimes.
- View and manage bookings (including cancelling confirmed bookings when necessary).

### Super Admin
- Super Admin dashboard (includes all Admin permissions).
- **Admin Account Management:** Create, view, search, view details, edit, deactivate, and reactivate Admin accounts *(planned — structure prepared, implementation not started)*.
- **Customer Account Management:** View, search, view details, deactivate, and reactivate Customer accounts *(planned — structure prepared, implementation not started)*.
- Deactivating any account clears its active session records, blocks login, and preserves all booking, booking-seat, and digital ticket history (accounts are never permanently deleted).

## 6. Current Development Progress

**Current Stage:** Admin Booking Management COMPLETED & VERIFIED (January 2, 2027) — Showtime Management, `Admin/SeatController.php` expired-pending booking check (`86cde61`), Customer Showtime Browsing (`/showtimes`), `Asia/Phnom_Penh` timezone, `expires_at`, Seat Selection UI/JS, Demo Payment Page & reservation expiration handling (`9084940`), **Demo Payment Success & Failure**, **Digital Ticket & QR Code Generation**, **Digital Ticket Scan Dialogs and My Tickets Upcoming/History**, **Controller Folder Reorganization**, and **Admin Booking Management** (List, Details, **Ticket Collection** column, **Cancel Booking** with `lockForUpdate()`, collected-ticket guard, seat release, QA layout fixes, and 11 feature tests) are all complete and verified (**`123` tests passed, `691` assertions, `0` failures**; live Chrome QA passed). **Next Stage:** **Super Admin Account Management** *(followed by final UI redesign).*

### Completed
- Project planning, requirements, and system rules (`PROJECT_CONTEXT.md`, `DEVELOPMENT_RULES.md`, `SYSTEM_REQUIREMENTS.md`).
- Finalized Entity Relationship Diagram (`docs/CineBook_ERD.drawio`).
- Laravel 13.47.0 configured and connected to MySQL 8.0.46 (`cinebook` database).
- All 9 CineBook database tables created and verified in MySQL Workbench (`users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`).
- All 9 Eloquent models created (`User` reviewed and kept safe; `Movie`, `Cinema`, `Hall`, `SeatType`, `Seat`, `Showtime`, `Booking`, and `BookingSeat` created with fillable fields and casts).
- All 18 Eloquent model relationships (both sides of all 9 pairs) implemented, syntax-checked, and tested in Laravel Tinker with actual database records; temporary test records were cleaned up afterward.
- Database seeders completed and verified (`SeatTypeSeeder` for `$3 / $6 / $9` base prices, `SuperAdminSeeder` for the initial Super Admin account, and `DatabaseSeeder`).
- Authentication completed and hardened (`AuthController`, `routes/web.php`, login/register views): password validation and hashing, inactive-account rejection, login rate limiting (max 5 failed attempts per email/IP, 60s decay, cleared on success), session regeneration after login, `guest` middleware on login/register, `auth` middleware on logout, invalid-role session invalidation, secure logout (`POST`, `@csrf`, session invalidation, token regeneration), and direct role-based redirects for `customer`, `admin`, and `super_admin`.
- Frontend styling configured with **Tailwind CSS 4** (`npm install` and `npm run build` completed successfully; the optional `fontaine` warning is not a build failure).
- All three dashboard views completed with **Tailwind CSS 4** (`resources/views/customer/dashboard.blade.php`, `resources/views/admin/dashboard.blade.php`, and `resources/views/super_admin/dashboard.blade.php`), each displaying the logged-in user's name and a `POST` Logout form with `@csrf`.
- Role-based middleware and route protection completed (`app/Http/Middleware/RoleMiddleware.php`, `'role'` alias registered in `bootstrap/app.php`, and `auth` + `role:...` applied to all dashboard routes): unauthorized or inactive users receive HTTP `403`, and **Option A** is intentionally enforced (Super Admin cannot access `/admin/dashboard`).
- Welcome page (`resources/views/welcome.blade.php`) Dashboard link fixed to route by the authenticated user's role with restored Tailwind CSS classes and `POST` + `@csrf` Logout form preserved; Customer, Admin, and Super Admin Dashboard links manually tested successfully.
- Automated and manual testing verified: `tests/Feature/AuthenticationTest.php` passes, full automated suite passes (**4 tests passed, 5 assertions** on SQLite in-memory `:memory:`), and manual role-based access tests passed.
- **Movie Management CRUD completed and verified** (December 27, 2026): `MovieController` (`index`, `create`, `store`, `edit`, `update`, `destroy`), Tailwind CSS 4 Blade views under `resources/views/admin/movies/`, resource routes protected by `['auth', 'role:admin,super_admin']`, poster upload/replacement/deletion via `public` storage (`php artisan storage:link`), invalid/oversized poster validation, native JS delete confirmation (Cancel & OK), deletion protection for movies with existing showtimes, and dismissible success/error notifications. All 4 CRUD operations verified (**PASS**) with temporary test data cleaned up and existing database/poster files preserved.
- **Cinema Management CRUD completed and verified** (December 28, 2026): Full `CinemaController` CRUD (`index`, `create`, `store`, `edit`, `update`, `destroy`), `Cinema` model with 7 fillable fields (`halls()` `HasMany` preserved), role-protected resource routes (`['auth', 'role:admin,super_admin']`), Tailwind CSS 4 Blade views (`index`, `create`, `edit`), AM/PM operating hours display, secure Google Maps links (`target="_blank" rel="noopener noreferrer"`), validation (`H:i` 24-hour times, `url:http,https`, `max:2048`), hall deletion protection, delete confirmation dialog, and success/error notifications. All checks and CRUD tests passed (**PASS WITH MINOR ISSUES**, no blocking bugs), temporary test data was cleaned up, and existing records were preserved.
- **Hall Management CRUD completed and verified** (December 28, 2026; hall-level seat types and final verification completed December 29, 2026): Migration `2026_12_29_050044_add_seat_type_id_to_halls_table.php` (`halls.seat_type_id` required FK to `seat_types.id`, no cascade deletion), `Hall` (`seat_type_id` fillable, `cinema()`, `seatType()`, `seats()`, `showtimes()`) and `SeatType` (`seats()`, `halls()`) relationships, full `HallController` CRUD eager-loading `cinema` and `seatType`, seat types ordered by `base_price` (`Standard — $3.00`, `VIP — $6.00`, `Premium — $9.00`), role-protected resource routes (`['auth', 'role:admin,super_admin']`), Tailwind CSS 4 Blade views (`index` displays seat type and base price; `create`/`edit` include Seat Type dropdown with current value selected), screening format validation (`2D`, `3D`, `4DX`, `ScreenX`, `IMAX`), protection against changing a hall's seat type when seats exist, deletion protection for seats/showtimes, browser verification of Create/Edit pages and dropdown ordering, PHP syntax checks, Blade view cache, restored `test_hall_cannot_be_deleted_when_seats_exist()`, and latest automated tests (`tests/Feature/HallManagementTest.php`: **9 tests passed, 100 assertions**; full test suite: **13 tests passed, 105 assertions, 0 failures**).
- **Navigation & Super Admin Dashboard improvements** (December 28, 2026): Role-aware **Back to Dashboard** links added to Movie, Cinema, and Hall Management index views (`super_admin` → `super_admin.dashboard`, `admin` → `admin.dashboard`, preserving Option A), and `resources/views/super_admin/dashboard.blade.php` updated to match the Admin Dashboard Tailwind CSS 4 card style with working links to Movie, Cinema, Hall, and Seat Management (upcoming sections remain unlinked placeholder cards).
- **Seat Management completed and verified** (December 29, 2026): `seats.status` migration, all 6 `SeatController` methods with `lockForUpdate()` concurrency guards and upcoming-booking deactivation protection, role-protected resource routes (`['auth', 'role:admin,super_admin']`), Tailwind CSS 4 Blade views (column-aligned visual cinema seat map, Selected Seat Inspector, List View with status filters & URL/state preservation, Live Layout Preview, disabled empty-hall button, muted disabled Edit fields), Admin & Super Admin dashboard links, QA Bugs #1–#11 fixed (including WCAG AA `amber-700` contrast `5.05:1` and mobile `390×844` layout), live Chrome verification, and automated test suite (**36 passed, 208 assertions, 0 failures**).
- **Showtime Management completed and verified** (December 30, 2026): Full `ShowtimeController` CRUD (`index`, `create`, `store`, `edit`, `update`, `destroy`), role-protected resource routes (`['auth', 'role:admin,super_admin']`), linked cards on both Admin (`🕒`) and Super Admin (`🕒`) dashboards, Tailwind CSS 4 Blade views under `resources/views/admin/showtimes/`, fixed 15-minute cleaning interval (`Movie end time + 15 minutes`), same-hall conflict prevention with `DB::transaction()` and `lockForUpdate()`, simultaneous different-hall support, cancelled showtimes ignored, cross-database `whereDate()` bidirectional midnight conflict detection, strict `date_format:Y-m-d` validation, booked-showtime reschedule protection & cancel-instead-of-delete preserving history, `withExists('bookings')` N+1 fix, all 6 UI improvements (mobile/tablet scroll hint, custom select arrow spacing, singular/plural wording, booked/cancelled edit warnings, dismissible `role="alert"` validation alert, distinct `🕒` icon), automated tests (`tests/Feature/ShowtimeManagementTest.php`: **17 passed, 152 assertions**; full suite: **53 passed, 360 assertions, 0 failures, 0 skipped**), `view:cache`, `npm run build`, and live MySQL Chrome QA.

### Completed (December 31, 2026 – January 2, 2027)
- Timezone (`Asia/Phnom_Penh`), Customer Showtime Browsing (`/showtimes`), `bookings.expires_at` migration/model, Seat Selection UI/JS, `Admin/SeatController.php` expired-pending check (`86cde61`), `BookingTest` (`f159a61`), Demo Payment Page (`payment.blade.php` with movie poster + `🎬` fallback, static ABA KHQR image, countdown, disclaimer), and reservation expiration handling (`showPayment()`, `expire()`, error/retry JS; `9084940`; desktop & mobile browser visual test passed).
- **Demo Payment Success & Failure completed and verified** (January 1, 2027): `POST /bookings/{booking}/pay` (`bookings.pay`), `POST /bookings/{booking}/fail` (`bookings.fail`), ownership/guest/duplicate/expired protection, button disabling, flash notifications, live Chrome verification, and `npm run build` passed.
- **Digital Ticket & QR Code Generation completed and manually verified** (January 2, 2027): `bookings.ticket`, `BookingController::showTicket()`, ownership & `confirmed`/`paid` checks, `resources/views/customer/bookings/ticket.blade.php`, redirect after successful demo payment, unique UUID `qr_token`, SVG QR rendering via `defectivecode/qrcode` `5.0.0`, MySQL check, and iPhone camera QR scan match.
- **Digital Ticket Scan Dialogs and My Tickets Upcoming/History completed and verified** (January 2, 2027): `GET /my-tickets` (`bookings.my-tickets`) separates valid customer tickets into **Upcoming** (`collected_at IS NULL`) and **History** (`collected_at IS NOT NULL`) tabs in `resources/views/customer/bookings/index.blade.php` with empty states and responsive Tailwind CSS 4 ticket cards; `POST /bookings/{booking}/ticket/scan-success` and `scan-fail` display centered native `<dialog>` modals (with **X** / **Try Again** / **Done** actions), never mutate `collected_at` on failed scan, and prevent duplicate/concurrent collection via `DB::transaction()`, `lockForUpdate()`, and an atomic `whereNull('collected_at')` update (**`112` passed, `625` assertions, `0` failures**; live Chrome QA passed at `1440×900` & `390×844`).

- **Controller Reorganization & Admin Booking Management completed and verified** (January 2, 2027): moved customer booking controller to `app/Http/Controllers/Customer/BookingController.php`, added clear aliases in `routes/web.php`, completed `Admin\BookingController` (`index()`, `show()`, `cancel()` with `DB::transaction()` + `lockForUpdate()`, collected-ticket guard, preserving `payment_status` & `booking_seats` while releasing seats), built Tailwind CSS 4 views (`index.blade.php` widened to `max-w-[96rem]` with **Ticket Collection** column and zero clipping at `1440×900`; `show.blade.php` with **Cancel Booking** confirm dialog and consistent `Not Collected` casing), linked Admin & Super Admin dashboards, added `tests/Feature/AdminBookingManagementTest.php` (`11` tests), and verified **`123` passed, `691` assertions, `0` failures** plus live Chrome QA.

### Not Yet Completed
- **Super Admin Account Management** — folder/file structure prepared and requirements confirmed (January 2, 2027), **implementation not started**:
  - **Admin Account Management** (create, view, search, details, edit, deactivate, reactivate).
  - **Customer Account Management** (view, search, details, deactivate, reactivate).
- Final frontend/UI redesign (deferred until all backend features are complete).
- Minor non-blocking follow-ups: real phone touch check for My Tickets tabs, matching Admin Booking pagination button colors to the light theme, Movie & Cinema empty-state live checks, remaining Hall index/delete browser checks, minor styling/accessibility/pluralization polish, and dedicated automated feature tests for Movies and Cinemas.
- Expanded automated test coverage for remaining authentication/role scenarios and final end-to-end testing.

## 7. Upcoming Development Tasks

1. **Super Admin Account Management** (separate **Admin Account Management** and **Customer Account Management** sections with deactivation, reactivation, session clearing, and history preservation).
2. Final UI redesign, expanded automated tests, and final end-to-end testing.

## Developer

Individual Student — Final Course Project
