# CineBook — Next Task

## Current Stage

**Super Admin Account Management — PLANNING & PREPARATION COMPLETE / IMPLEMENTATION NOT STARTED** (January 2, 2027) — All prior features up through **Admin Booking Management** are complete and verified (**`123` passed, `691` assertions, `0` failures**; live Chrome QA passed). The empty folder/file structure for Super Admin Account Management is prepared, and requirements are confirmed for **both** Admin Account Management and Customer Account Management. **Implementation has not started yet.**

**Development Approach:** Build and verify all **backend** logic first with simple functional UI for testing. Frontend/UI redesign is deferred until all backend features are complete.

## Current Situation

- Database migrations (9 tables), all 9 Eloquent models, all 18 relationships, and 3 seeders (`SeatTypeSeeder`, `SuperAdminSeeder`, `DatabaseSeeder`) are completed.
- Frontend styling uses **Tailwind CSS 4** (no Bootstrap); `npm run build` passed on December 25, 2026 (only the optional `fontaine` warning appeared).
- **Authentication, Hardening, Middleware, and Dashboards are completed:**
  - `AuthController.php`, `RoleMiddleware.php` (updated to accept multiple roles via `string ...$roles`), `routes/web.php`, `login.blade.php`, `register.blade.php`, and all 3 dashboard views.
  - Option A route protection remains enforced (`super_admin` cannot access `/admin/dashboard`).
- **Movie Management progress (December 25, 2026):**
  - Reviewed `2026_12_18_083701_create_movies_table.php` and `app/Models/Movie.php` (fields, `$fillable`, `release_date` date cast, `showtimes()` `HasMany`). No changes needed.
  - Added `Route::resource('/admin/movies', MovieController::class)->except(['show'])` protected by `['auth', 'role:admin,super_admin']` (route names have no `admin.` prefix, e.g., `movies.index`, `movies.create`, `movies.store`, `movies.edit`).
  - Linked the **Movie Management** card on `resources/views/admin/dashboard.blade.php` to `route('movies.index')`.
  - Implemented `index()`, `create()`, and `store()` in `app/Http/Controllers/Admin/MovieController.php` with validation and optional poster upload (`jpg`, `jpeg`, `png`, `webp`, max 2 MB, saved to `storage/app/public/posters`).
  - Ran `php artisan storage:link` so posters are served via `public/storage`.
  - Created `resources/views/admin/movies/index.blade.php`, `create.blade.php`, and `edit.blade.php`.
  - Manually tested adding a movie (**Interstellar**, `Sci-Fi`, `169` min, with poster uploaded and displayed).
  - Updated the success notification in `index.blade.php` (moved outside and above the Statistics grid, styled with Tailwind CSS 4, dismiss button, `role="status"`, `aria-live="polite"`) and confirmed it works in the browser.
  - **Movie Management CRUD completed & verified (December 27, 2026):**
    - Implemented `edit()` and `update()` in `app/Http/Controllers/Admin/MovieController.php` and `resources/views/admin/movies/edit.blade.php` with prefilled `old()` values, validation, current poster preview, optional poster replacement, and old-poster deletion after DB update.
    - Implemented `destroy()` in `app/Http/Controllers/Admin/MovieController.php` (blocks deletion if `$movie->showtimes()->exists()`, deletes DB row first, then deletes poster from `public` disk) and updated `resources/views/admin/movies/index.blade.php` with the Delete form (`@csrf`, `@method('DELETE')`, JS `confirm()` dialog) and dismissible error notification banner. Pushed to `origin/main` in commit `2dde410`.
    - Verified all four CRUD operations (**PASS**): Create, Read, Update (with and without poster replacement), Delete (Cancel & OK confirmation in Chrome, plus blocked deletion with existing showtimes), invalid `.txt` and `> 2 MB` PNG validation, and success/error notifications.
    - All temporary test records and files were cleaned up; existing database counts (`users`: 4, `movies`: 3 `[2, 4, 5]`, other tables: 0) and poster files (`3`) were preserved, with `0` bytes added to `storage/logs/laravel.log`.
  - **Testing limitations & remaining minor items:**
    - Empty-state UI (`No movies yet`) has **not** been tested yet (skipped to preserve existing movie records).
    - Browser MCP `upload_file` could not be automated due to workspace-root restrictions; multipart uploads were verified via Laravel's HTTP kernel, and resulting posters were visually verified in Chrome.
    - Minor UI improvements remain: movie list table spacing/overflow on longer titles (`index.blade.php`) and the `Current Poster` accessibility observation (`No label associated with a form field` in `edit.blade.php`).
  - `php artisan test` previously passed (**4 tests passed, 5 assertions**), covering default example tests and 2 auth tests — Movie Management does not have dedicated automated feature tests yet.
- **Known follow-up items (optional polish / later cleanup):**
  - *(Resolved December 28, 2026:)* `resources/views/super_admin/dashboard.blade.php` now matches the Admin Dashboard card style and links to `movies.index`, `cinemas.index`, and `halls.index`; `Back to Dashboard` in Movie, Cinema, and Hall Management now routes by role (`super_admin.dashboard` for Super Admin, `admin.dashboard` for Admin).
  - Optional polish: tighten `accept="image/*"` on the poster input in `create.blade.php` to match backend `jpg,jpeg,png,webp` validation and mention allowed formats / 2 MB limit (already done in `edit.blade.php`); fix singular/plural `"1 Movies"` / `"Showing 1 movies"` text; fix movie list spacing/overflow and the `Current Poster` label observation; add automated feature tests for Movie Management.

- **Cinema Management CRUD completed & verified (December 28, 2026):**
  - Migrations completed: `2026_12_18_084014_create_cinemas_table.php`, `2026_12_28_050130_add_operating_hours_and_google_map_link_to_cinemas_table.php`, and `2026_12_28_050931_increase_google_map_link_column_length_in_cinemas_table.php`.
  - Fields: `name` (required, `VARCHAR(255)`), `address` (required, `VARCHAR(255)`), `city` (required, `VARCHAR(255)`), `phone` (optional, `VARCHAR(255)`), `opening_time` (required, `TIME`, 24-hour `H:i`), `closing_time` (required, `TIME`, 24-hour `H:i`), and `google_map_link` (required, `VARCHAR(2048)`, `url:http,https`, max 2,048 characters).
  - `app/Models/Cinema.php` updated with all 7 `#[Fillable]` fields; `halls()` `HasMany` relationship preserved.
  - `app/Http/Controllers/Admin/CinemaController.php` completed with full CRUD, validation, and deletion protection (cannot delete a cinema with existing halls).
  - `routes/web.php` registers `Route::resource('/admin/cinemas', CinemaController::class)->except(['show'])` inside `['auth', 'role:admin,super_admin']`.
  - Blade views completed (`resources/views/admin/cinemas/index.blade.php`, `create.blade.php`, `edit.blade.php`) with Tailwind CSS 4, AM/PM operating hours display, secure Google Maps links (`target="_blank" rel="noopener noreferrer"`), delete confirmation dialog, and dismissible success/error alerts.
  - Verification passed: Create, Read, Update, Delete, required field & URL validation, role authorization (guest `302`, customer `403`), hall deletion protection, temporary data cleanup (`Legend Cinema` `#4` preserved; `halls`: `0`), `route:list --name=cinemas`, `php -l`, `view:cache`, and `php artisan test` (**4 tests, 5 assertions**). Final review: **PASS WITH MINOR ISSUES** (no blocking bugs).
  - Optional non-blocking improvements: minor leading blank lines, Super Admin navigation links / role-aware Back to Dashboard link, optional stricter Google Maps domain or opening/closing time checks, singular/plural wording polish, live empty-state UI check, interactive Chrome confirm dialog click check, and dedicated automated Cinema feature tests.

- **Hall Management CRUD completed & verified (December 28, 2026):**
  - Migration confirmed: `2026_12_18_084700_create_halls_table.php` (`cinema_id` FK without `cascadeOnDelete`, `name`, `screening_format`); related `seats` and `showtimes` FKs also omit `cascadeOnDelete`, and `seats` enforces `UNIQUE (hall_id, seat_row, seat_number)`.
  - `app/Models/Hall.php` (`cinema()`, `seats()`, `showtimes()`) and `app/Models/Cinema.php` (`halls()`) verified.
  - `app/Http/Controllers/Admin/HallController.php` completed with full CRUD, eager-loading `cinema`, validation restricting `screening_format` to `2D,3D,4DX,ScreenX,IMAX`, and deletion protection when seats or showtimes exist.
  - **Security fix applied during review:** Moved `Route::resource('/admin/halls', HallController::class)->except(['show'])` inside `Route::middleware(['auth', 'role:admin,super_admin'])->group(...)` in `routes/web.php` so all 6 routes require authentication and `admin`/`super_admin` role.
  - Blade views completed (`resources/views/admin/halls/index.blade.php`, `create.blade.php`, `edit.blade.php`) with Tailwind CSS 4, cinema dropdown, `old()` input preservation, validation errors, delete confirmation dialog, and dismissible success/error alerts. Admin Dashboard card linked to `route('halls.index')`.
  - Verification passed: `php -l`, `php artisan route:list --name=halls -v` (all 6 routes protected by `web`, `auth`, `role:admin,super_admin`), `php artisan view:cache`, and `php artisan test` (**12 tests passed, 85 assertions**, including new SQLite in-memory `tests/Feature/HallManagementTest.php` covering CRUD, validation, access control, empty state, and seat/showtime deletion protection).
  - Limitations & minor non-blocking follow-ups: live browser/MySQL visual verification and native Chrome `confirm()` dialog click were not executed in the automated review (no MySQL data modified); minor wording (`"1 Halls"`) and blank-line cleanup. *(Super Admin dashboard link and role-aware Back to Dashboard link were completed later on December 28, 2026 — see below.)*

- **Navigation & Super Admin Dashboard improvements completed (December 28, 2026):**
  - **Role-aware "Back to Dashboard" links** verified in `resources/views/admin/movies/index.blade.php`, `resources/views/admin/cinemas/index.blade.php`, and `resources/views/admin/halls/index.blade.php` (`super_admin` → `super_admin.dashboard`, `admin` → `admin.dashboard`), preserving Option A.
  - **Super Admin Dashboard** (`resources/views/super_admin/dashboard.blade.php`) updated with Tailwind CSS 4 card styling matching the Admin Dashboard and linked to **Movie Management** (`route('movies.index')`), **Cinema Management** (`route('cinemas.index')`), and **Hall Management** (`route('halls.index')`); upcoming sections remain styled unlinked cards (`<div>`), and `POST` + `@csrf` Logout is preserved.
  - Verified directly in the Blade files; navigation behavior confirmed by the developer.

- **Hall-Level Seat Types implemented & verified (December 29, 2026):**
  - Migration `2026_12_29_050044_add_seat_type_id_to_halls_table.php` executed: adds required `halls.seat_type_id` FK referencing `seat_types.id` with no cascade deletion.
  - `app/Models/Hall.php`: added `seat_type_id` to `#[Fillable]` and added `seatType(): BelongsTo`; existing `cinema()`, `seats()`, and `showtimes()` relationships remain intact.
  - `app/Models/SeatType.php`: added `halls(): HasMany`; existing `seats()` relationship and `base_price` `decimal:2` cast remain intact.
  - `app/Models/Seat.php`: existing fields/relationships remain intact; `#[Fillable]` includes `hall_id`, `seat_type_id`, `seat_row`, `seat_number`, and `status`.
  - `app/Http/Controllers/Admin/HallController.php`: `index()` eager-loads `cinema` and `seatType`; `create()` and `edit()` load seat types ordered by `base_price` (`Standard — $3.00`, `VIP — $6.00`, `Premium — $9.00`); `store()` and `update()` validate `seat_type_id`; `update()` prevents changing a hall's seat type if the hall already contains seats; existing deletion protection for seats/showtimes remains intact.
  - Blade views updated: `resources/views/admin/halls/create.blade.php` (Seat Type dropdown), `edit.blade.php` (Seat Type dropdown with current value selected), and `index.blade.php` (displays seat type name and base price).
  - Verification passed: PHP syntax checks (`php -l`), `php artisan view:cache`, browser verification of Create and Edit pages and dropdown ordering, `HallManagementTest` (**8 tests, 96 assertions**), and full test suite (**12 tests, 101 assertions**). *(Minor note: `test_hall_cannot_be_deleted_when_seats_exist` was replaced by `test_hall_seat_type_cannot_be_changed_when_seats_exist` in `HallManagementTest.php`; `HallController::destroy()` still retains seat-deletion protection. Resolved later on December 29, 2026 — see below.)*

- **Hall Management final verification confirmed (December 29, 2026):**
  - Hall Management is complete, including hall-level seat type selection.
  - A hall's seat type cannot be changed when seats already exist.
  - A hall cannot be deleted when it has existing seats or existing showtimes.
  - Restored the missing automated test `test_hall_cannot_be_deleted_when_seats_exist()` in `tests/Feature/HallManagementTest.php`.
  - Latest automated test results: `HallManagementTest.php` passes **9 tests with 100 assertions**; complete test suite passes **13 tests with 105 assertions and 0 failures**.

## Next Main Goal

**Super Admin Account Management** — implement two separate sections (**Admin Account Management** and **Customer Account Management**) strictly restricted to `['auth', 'role:super_admin']` — followed by **Final UI Redesign**.

### Completed: Seat Management (December 29, 2026)

- All 6 `SeatController` methods (`index`, `create`, `store`, `edit`, `update`, `destroy`) inside `['auth', 'role:admin,super_admin']`, with `lockForUpdate()` concurrency guards in `SeatController::store()`/`update()` (`HallController::update()` locking exists locally as an unstaged change outside this commit).
- Seat generation (`1–26` rows `A–Z`, `1–100` seats/row), hall `seat_type_id` inheritance, default `active` status, duplicate-generation prevention, upcoming-booking deactivation guard, booking-history deletion protection.
- Both Admin and Super Admin dashboards link to `route('seats.index')` with matching subtitle (`"Generate, edit, and manage cinema hall seats."`).
- All QA fixes **Bugs #1–#11** completed (validation error alert on `index.blade.php`, `max="100"` HTML validation, column-aligned seat map rows, disabled List View `Delete` button for booked seats, safe allow-listed `view`/`status_filter` state preservation, mobile `390×844` row-label spacing, disabled empty-hall `Generate Seats` button, filtered List View footer count, single-row `A (1)` label, `amber-700` button contrast `5.05:1` passing WCAG AA, and consistent em-dash `—` price separator / disabled Edit field styling / routes comment / Hall singular-plural wording).
- Verification passed: `php -l`, `npm run build` (`app-DjTUbyg8.css`), `php artisan view:cache`, `php artisan test` (**36 passed, 208 assertions, 0 failures**), and live Chrome verification across mobile (`390×844`), tablet (`768×1024`), and desktop (`1280×800`).
- Live Chrome checks not performed (verified via automated SQLite tests instead): booked-seat disabled `Delete` button visual check, upcoming-booking error banner live trigger, List View live status-toggle/delete write submissions after Bug #5, single-row hall visual check, and raw tampered duplicate POST bypass.

### Completed: Showtime Management (December 30, 2026)

- All 6 `ShowtimeController` methods (`index`, `create`, `store`, `edit`, `update`, `destroy`) inside `['auth', 'role:admin,super_admin']`, with Tailwind CSS 4 Blade views (`resources/views/admin/showtimes/index`, `create`, `edit`) and linked **Showtime Management** cards on both `admin/dashboard.blade.php` and `super_admin/dashboard.blade.php`.
- Fixed 15-minute cleaning interval (`Movie end time + 15 minutes`), same-hall conflict prevention inside `DB::transaction()` with `lockForUpdate()`, simultaneous different-hall support, cancelled showtimes ignored, cross-database `whereDate()` bidirectional midnight conflict detection, and strict `date_format:Y-m-d` validation.
- Booked showtimes cannot be rescheduled and are **cancelled** instead of permanently deleted (preserving booking history); unbooked showtimes are permanently deleted; `withExists('bookings')` removes N+1 booking queries on the Showtime List page.
- **Final QA passed (December 30, 2026)** — all 6 UI improvements completed (mobile/tablet scroll hint, custom `<select>` arrow spacing, singular/plural wording, booked/cancelled edit warnings, dismissible `role="alert"` validation box, and distinct `🕒` Admin Dashboard icon).
- Verification passed: `tests/Feature/ShowtimeManagementTest.php` (**17 passed, 152 assertions, 0 failed, 0 skipped** on SQLite `:memory:`), full suite (**53 passed, 360 assertions, 0 failures, 0 skipped**), `php -l`, `route:list --name=showtimes -v`, `view:cache`, `npm run build` (`app-DkrkYQdk.css`), and live MySQL Chrome QA (CRUD, 15-min interval, simultaneous halls, bidirectional midnight detection via `whereDate()`, Edit self-exclusion, Delete Cancel/OK, responsive `1440×900` / `768×1024` / `390×844` scroll hint & select arrows, dashboard `🕒` icon, `2 Showtimes` plural wording, normal `#4` edit warnings absent, `0` console / `4xx` / `5xx` errors; `#4` and `#5` preserved). Automated-only checks (not run manually in live Chrome): `0`/`1` singular wording, validation alert dismissal, booked/cancelled edit warnings, longest dropdown option on mobile, booked cancel flow, cancelled non-blocking, Super Admin live dashboard click, live post-fix Edit conflict, and crafted non-UI `Y-m-d` requests.

**Why Seat Selection & Booking comes next:** Movies, Cinemas, Halls (with hall-level seat types), Seats, and Showtimes are all complete. Customers can now browse scheduled screenings and choose available seats to book tickets.

## Tasks to Do Next

### Completed Today (December 31, 2026 — Uncommitted)
- **Timezone:** `config/app.php` updated from `UTC` to `Asia/Phnom_Penh` (UTC+7); config cache cleared; verified in Tinker (`2026-12-31 15:01:15 +07`).
- **Database & Model:** `2026_12_31_063931_add_expires_at_to_bookings_table.php` (`Ran`, batch 6, nullable `timestamp`) and `Booking.php` (`expires_at` in `#[Fillable]` and `'datetime'` cast).
- **Customer Showtime Browsing:** `Customer\ShowtimeController`, `GET /showtimes` (`role:customer`), `resources/views/layouts/app.blade.php`, `resources/views/customer/showtimes/index.blade.php`, and **Browse Showtimes** link on `customer/dashboard.blade.php`. Browser-tested (`#4`/`#5` excluded, `#17` displayed).
- **Seat Selection & Temporary Reservation Foundation:** `BookingController::selectSeats()` and `store()`, `GET /showtimes/{showtime}/seats`, `POST /showtimes/{showtime}/bookings` (`role:customer`), `resources/views/customer/bookings/seats.blade.php`, and `resources/js/app.js` (with 7 bugs fixed: weekend surcharge display, `session('success')` banner, `lockForUpdate()` on showtime inside transaction, `h:i A` time format, missing-seat column alignment, distinct gray/blue hover colors, and page title). Browser-tested read-only (no form submitted).
- **Checks passing:** `php -l`, `route:list`, `view:cache`, `php artisan test` (**53 passed, 360 assertions**), `npm run build`.

### Completed Today (January 1, 2027)
- **Fixed `Admin/SeatController.php` expired-pending booking check (`86cde61`, pushed):** `pending` bookings now block seat deactivation only when `expires_at` is not null and `expires_at > now()`. Updated `SeatManagementTest.php` (**26 passed, 114 assertions**; pre-`BookingTest` suite: **56 passed, 371 assertions**).
- **Completed automated `BookingTest` (`tests/Feature/BookingTest.php`, committed in `f159a61`):**
  - `php artisan test --filter=BookingTest`: **23 passed, 69 assertions, 0 failed** (209 ms recorded run; 271 ms re-check).
  - `php artisan test` (complete suite): **79 passed, 440 assertions, 0 failed** (561 ms recorded run; 611 ms re-check).
  - Applied two test-only fixes (no controllers, models, or migrations changed during these fixes):
    1. `test_successful_booking_creates_pending_booking_and_seat_price_snapshot()`: explicit `Carbon::now()->next(Carbon::MONDAY)->toDateString()` so it does not accidentally hit weekend pricing.
    2. `test_new_booking_expires_after_ten_minutes()`: `->startOfSecond()` on both comparison bounds to match Laravel/DB whole-second timestamp precision.
  - *(Note: `app/Http/Controllers/BookingController.php` `auth()->id()` → `Auth::id()` IDE-warning cleanup was committed alongside the tests in `f159a61`.)*

### Completed: Demo Payment Page & Reservation Expiration Flow (January 1, 2027 — Committed in `9084940`)
- **Payment Page (`resources/views/customer/bookings/payment.blade.php`):** Displays booking reference, movie poster and title (with `🎬` fallback), cinema, hall, show date, start time, selected seats/seat types, individual ticket prices, total amount, static ABA KHQR image (`asset('storage/payment/aba-khqr.JPG')`, `w-44`), demo instructions, required disclaimer, and `MM:SS` countdown.
- **Expiration Handling (`BookingController::showPayment()` & `expire()`, JS):** `store()` redirects to `bookings.payment`; `showPayment()` and `expire()` use `DB::transaction()`, `lockForUpdate()`, and ownership checks; expired or null-`expires_at` `pending` bookings become `expired` (keeping `payment_status = pending` and preserving `booking_seats`); countdown JS checks `response.ok`, parses JSON safely, limits retries (max 3 attempts), handles `401`/`403`/`409`/`419`/`5xx`/network errors, shows the expiration message only after server confirmation, and redirects to seat selection after 5 seconds (with immediate **Back to Seat Selection** link).
- **Automated tests (re-verified January 1, 2027):** `php artisan test`: **90 passed, 476 assertions, 0 failed** (`621 ms`, SQLite `:memory:`); `BookingTest` previously reported at **34 passed, 105 assertions**; `view:cache` successful.
- **Latest browser visual testing:** Desktop and mobile (`390×844`) passed — movie poster & ABA KHQR returned HTTP `200`, booking details displayed correctly, countdown decreased, zero overflow/overlap, zero console errors/warnings, zero failed network requests, zero payment-page runtime errors in Laravel logs.
- **Limitations:** Fallback `🎬` poster not yet tested live; actual expiration flow not yet tested live (browser test did not wait for expiration).

### Completed: Demo Payment Success and Failure (January 1, 2027)
- **Implementation:**
  - Demo payment page (`resources/views/customer/bookings/payment.blade.php`) with static ABA KHQR image (`asset('storage/payment/aba-khqr.JPG')`), movie poster + `🎬` fallback, countdown, disclaimer, **Pay Now (Demo Success)** button, and **Simulate Payment Failure** button.
  - Routes & controller: `POST /bookings/{booking}/pay` (`bookings.pay`) and `POST /bookings/{booking}/fail` (`bookings.fail`), `BookingController::pay()` and `fail()` with `DB::transaction()`, `lockForUpdate()`, ownership checks, guest protection (`['auth', 'role:customer']`), server-side expiration checks, duplicate payment protection, and already-processed booking protection (`404`).
  - Status mapping preserved: successful payment → `confirmed` / `paid`; failed payment → `cancelled` / `failed` (releases seats); expired reservation → `expired` / `pending` (releases seats). `bookings` and `booking_seats` history are always preserved.
  - UI & safety: payment buttons disabled on expiration and form submit, `session('success')` banner on `customer/dashboard.blade.php`, and `session('error')` banner on `customer/bookings/seats.blade.php`.
  - **Scope confirmation:** Demo payment simulation only — no real payment gateway, no real bank integration, no actual money transactions, no digital receipt, and no Digital Ticket or QR generation in this stage.
- **Automated tests verified:**
  - `php artisan test tests/Feature/BookingTest.php`: **`45` passed, `169` assertions, `0` failures**.
  - `php artisan test`: **`101` passed, `540` assertions, `0` failures**.
  - Covers core success/failure/expired-pay tests plus 8 added edge-case tests: failed payment after expiration (with seat rebook check), ownership protection (`pay` & `fail`), guest protection (`pay` & `fail`), duplicate payment requests, confirmed booking cannot be paid again, and cancelled booking cannot be paid again.
- **Live Chrome verification & build passed:**
  - `npm run build` completed successfully (`public/build/assets/app-BGw_K-R4.css`).
  - Verified live in Chrome: successful demo payment, failed demo payment, expired and processed booking URL protection, green **Pay Now (Demo Success)** button styling, red **Simulate Payment Failure** button styling, seat release after failed payment, and `0` console errors or warnings during the verified flows. *(Minor UX notes observed: redirecting an expired booking to a past/cancelled showtime lands on raw `404`, and empty halls show no message under `SCREEN`.)*
- **QR Ticket & Composer Prep (committed in `554450c` — prep only, NOT STARTED):** Migration `2027_01_01_160630_add_ticket_fields_to_bookings_table.php` (`qr_token` nullable unique string, `collected_at` nullable timestamp — MySQL run status unverified in sandbox), `Booking` model `fillable`/`casts()`, `defectivecode/qrcode` `^5.0` (`5.0.0`), and 22 updated packages in `composer.lock`.

### Completed: Digital Ticket and QR Code Generation (January 2, 2027)
- **Digital Ticket:** Added `bookings.ticket` route, implemented `BookingController::showTicket()` (ownership verification, restricted to `confirmed` and `paid` bookings, loads movie/cinema/hall/showtime/seat info), created `resources/views/customer/bookings/ticket.blade.php` (booking reference, movie, cinema, hall, show date/time, selected seats, payment status, total amount, Demo Payment disclaimer), and redirected customers to their Digital Ticket after successful demo payment.
- **QR Code Generation:** Generated a unique UUID `qr_token` on successful demo payment, saved it to `bookings.qr_token`, and rendered an SVG QR code on the Digital Ticket page using `defectivecode/qrcode` (`5.0.0`).
- **Manual Verification:** Passed `php -l app/Http/Controllers/BookingController.php` and `php artisan view:cache`; completed a new demo booking, verified `confirmed`/`paid` status and saved `qr_token` in MySQL, confirmed QR code rendered on the page, and scanned it with an iPhone camera (exact match with DB token). *(QR scan validation and ticket collection are **not** implemented or completed yet.)*

### Completed: My Tickets Page (January 2, 2027)
- **Implementation:** Added `GET /my-tickets` (`bookings.my-tickets`) inside `['auth', 'role:customer']`, implemented `BookingController::myTickets()` (`Auth::id()`, `confirmed`, `paid`, `whereNotNull('qr_token')`, eager-loaded relationships, `latest()`), created `resources/views/customer/bookings/index.blade.php` (Tailwind CSS 4, poster fallback, status badges, **View Digital Ticket** link, **No Tickets Yet** empty state), and added the **My Tickets** button on `resources/views/customer/dashboard.blade.php`.
- **Tests Fixed:** Updated 2 stale redirect assertions in `tests/Feature/BookingTest.php` (`test_customer_can_complete_successful_demo_payment` and `test_duplicate_payment_request_cannot_process_booking_twice`) to expect `route('bookings.ticket', $booking)`.
- **Verification:** `php -l BookingController.php`, `route:list` middleware checks, `php artisan view:cache`, **`php artisan test`: 101 passed, 540 assertions, 0 failures** (`789 ms`), and manual Customer A / Customer B verification passed.
- **Optional non-blocking polish:** Display `session('success')` and format `start_time` as `h:i A` on `ticket.blade.php`; add `@section('title')` & **Back to Dashboard** link on `index.blade.php`; add **My Tickets** link on `ticket.blade.php`; add automated feature tests for `/my-tickets` and `/bookings/{booking}/ticket`.

### Completed: Digital Ticket Scan Dialogs and My Tickets Upcoming/History (January 2, 2027)
- **Scan Result Dialogs (`resources/views/customer/bookings/ticket.blade.php`):** Centered native HTML `<dialog>` modals styled with Tailwind CSS 4 (dark overlay, responsive mobile/desktop, zero JS libraries). **Failed Scan** shows *"QR Scan Failed"* / *"Your ticket is still valid. It has not been collected. Please try again."* with **X** and **Try Again** buttons and never updates `collected_at`. **Successful Scan** commits `collected_at` first inside a transaction, then shows *"Ticket Collected Successfully!"* / *"Your ticket has been collected successfully."* with **X** (keeps ticket collected) and **Done** (redirects to `route('bookings.my-tickets')`), and hides the scan buttons. Payment confirmation keeps `session('success')` so it never triggers the collection modal.
- **Collection Security (`app/Http/Controllers/BookingController.php`):** Both `scanSuccess()` and `scanFail()` enforce `auth` + `role:customer`, ownership (`403`), `confirmed`/`paid`/non-empty `qr_token` (`404`), and `DB::transaction()` with `lockForUpdate()`. `scanSuccess()` also uses an atomic conditional `update()` (`whereNull('collected_at')`) so duplicate or concurrent collection is blocked.
- **My Tickets Categories (`BookingController::myTickets()`, `resources/views/customer/bookings/index.blade.php`):** Uses `collected_at` as the source of truth (no new DB column): **Upcoming** (`collected_at IS NULL`) and **History** (`collected_at IS NOT NULL`) with accessible tabs, count badges, keyboard navigation, responsive ticket cards, **No Upcoming Tickets** / **No Ticket History** empty states, `@section('title')`, and **Browse Showtimes** / **Back to Dashboard** links.
- **Automated Verification:** `php artisan test tests/Feature/BookingTest.php` (**`56` passed, `254` assertions**), `php artisan test` (**`112` passed, `625` assertions, `0` failures**), `php -l BookingController.php`, `route:list` middleware checks, `php artisan view:cache`, and `npm run build` (`92 ms`).
- **Live Browser QA (`http://127.0.0.1:8000`, Chrome):** Failed Scan dialog, Successful Scan dialog, **X** close behavior, **Try Again** behavior, **Done** redirect to `/my-tickets`, Upcoming/History filtering, **Upcoming** empty state (**"No Upcoming Tickets"**), refresh persistence, and responsive layouts (`1440×900` & `390×844`) all **PASS** with `0` console errors, `0` warnings, and `0` failed network requests. *(Limitations: cross-customer access and duplicate POST replay were covered by PHPUnit rather than repeated in the browser; real phone touch testing is still recommended; the **No Ticket History** empty state was covered by PHPUnit because four collected tickets existed.)*

### Completed Later on January 2, 2027: Controller Reorganization & Complete Admin Booking Management
- **Controller Reorganization:** Moved `app/Http/Controllers/BookingController.php` → `app/Http/Controllers/Customer/BookingController.php` (`namespace App\Http\Controllers\Customer;` + `use App\Http\Controllers\Controller;`). Standardized aliases in `routes/web.php`: `AdminShowtimeController`, `CustomerShowtimeController`, `AdminBookingController`, and `CustomerBookingController`. Kept `AuthController.php` and `Controller.php` at root.
- **Admin Booking Management (List, Details, Cancellation & QA Fixes):** `Admin\BookingController` (`index()`, `show()`, `cancel()` inside `DB::transaction()` with `lockForUpdate()`, strict `in_array(..., true)`, collected-ticket guard, preserving `payment_status` and `booking_seats` while releasing seats), 3 role-protected routes (`admin.bookings.index`, `admin.bookings.show`, `admin.bookings.cancel`), Tailwind CSS 4 views (`index.blade.php` widened to `max-w-[96rem]` so all 10 columns fit at `1440×900`, mobile scroll hint, singular/plural wording, single pagination footer; `show.blade.php` consistent `Not Collected` casing + confirmation dialog), and Admin/Super Admin dashboard links.
- **Verification:** `tests/Feature/AdminBookingManagementTest.php` (**11 tests** covering access control, empty state, list/collection status, all 6 button-visibility rules, cancellation & seat rebooking, and guards); full suite **`123` passed, `691` assertions, `0` failures**; `php -l`, `route:list`, `view:cache`, `npm run build` (`98 ms`), and live Chrome QA passed (`0` console errors/warnings, `0` failed requests).

### Remaining Work (In Order — Backend First, Simple Test UI)
1. **Super Admin Account Management (Current Stage — Planning Complete, Implementation Not Started):**
   - **Existing placeholder files prepared (all empty):**
     - `app/Http/Controllers/SuperAdmin/AdminController.php` & `CustomerController.php`
     - `resources/views/super_admin/admins/{index,create,show,edit}.blade.php`
     - `resources/views/super_admin/customers/{index,show}.blade.php`
   - **Confirmed requirements & security rules:**
     - **Admin Account Management:** create, view list, search, view details, edit (optional password, `Rule::unique()->ignore()`), deactivate, and reactivate.
     - **Customer Account Management:** view list, search (grouped closure to prevent leaking non-customers), view details (preserving bookings), deactivate, and reactivate.
     - Only `super_admin` access (`403` for `admin`, `customer`, and inactive users).
     - Never permanently delete accounts; preserve all `bookings`, `booking_seats`, and digital ticket records.
     - Deactivation clears active `sessions` rows for immediate logout (`SESSION_DRIVER=database` confirmed locally) and blocks login; prevent self-deactivation; enforce role checks (`admin` vs `customer`).
     - Keep `role`/`status` out of `User::$fillable`; no new migrations needed.
   - **Small, beginner-friendly implementation steps:**
     1. Register `super_admin.admins.*` and `super_admin.customers.*` routes inside `['auth', 'role:super_admin']` in `routes/web.php`.
     2. Implement `SuperAdmin\AdminController` and views (`index`, `create`, `edit`, and details view) with search, optional password on edit, deactivate, reactivate, and session clearing.
     3. Implement `SuperAdmin\CustomerController` and views (`index`, `show`) with grouped search, preserved booking history, deactivate, reactivate, and session clearing.
     4. Update `resources/views/super_admin/dashboard.blade.php` with two separate linked cards (**Admin Account Management** and **Customer Account Management**).
     5. Add automated feature tests (`tests/Feature/SuperAdminAccountManagementTest.php`) covering access control, Admin CRUD/search/deactivate/reactivate, Customer list/search isolation/details/deactivate/reactivate, session clearing, self-deactivation protection, wrong-role ID guards, and preserved booking history.
     6. Run `php -l`, `route:list`, `view:cache`, `npm run build`, `php artisan test`, and live Chrome QA before updating docs and committing.
2. **Final UI Redesign** (deferred until all backend features are complete).
3. **Optional follow-ups (separate from core stages):** real phone touch check for My Tickets tabs, matching Admin Booking pagination button colors to the light theme, minor blank-line/wording cleanup, empty-state/visual browser checks for Movies & Cinemas, empty-hall seat map message, friendly redirect when expired booking's showtime has already started/been cancelled, dedicated automated feature tests for Movies/Cinemas, and optional Showtime logic enhancements (movie-duration conflict re-check, `> 24h` window, past-date/operating-hours rules).

### Approved Booking & Payment Status Mapping (Reference)

| Situation | `booking_status` | `payment_status` | Seat availability |
|---|---|---|---|
| New reservation | `pending` | `pending` | Held for 10 minutes (only while `expires_at` has not passed) |
| Successful demo payment | `confirmed` | `paid` | Held (confirmed booking) |
| Expired reservation | `expired` | `pending` | Released |
| Failed demo payment | `cancelled` | `failed` | Released |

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
