# CineBook — Project Context

## 1. Project Information

**Project Name:** CineBook

**Project Type:** Full-Stack Web Application

**Project Purpose:** Final Course Project

**Developer:** Individual Student

**Development Timeline:** 1–2 Months

## 2. Project Overview

CineBook is a web-based movie ticket booking system.

The system allows customers to browse available movies, view movie details, explore cinema showtimes, select available seats, and book movie tickets online.

Administrators can manage movies, cinemas, cinema halls, seats, showtimes, and bookings through an admin dashboard.

The main purpose of CineBook is to make movie ticket booking easier and more convenient.

## 3. Technologies

- Backend: Laravel (PHP)
- Database: MySQL
- Frontend: HTML, CSS, JavaScript, Tailwind CSS
- Code Editor: Google Antigravity
- Version Control: Git and GitHub

## 4. Main Features

### Customer Features
- Register and log in.
- Browse available movies.
- Search for movies.
- View movie details.
- View cinema information.
- View movie showtimes.
- Select available seats.
- Book movie tickets.
- View booking history and **My Tickets**.
- View Digital Tickets (with unique QR code) and simulated ticket collection status.

### Admin Features
- Admin login.
- Admin dashboard.
- Manage movies (Create, Read, Update, Delete).
- Manage cinemas (name, address, city, optional phone, 24-hour opening/closing times, and HTTP/HTTPS Google Maps link up to 2,048 characters; restricted to Admin and Super Admin; blocked from deletion if halls exist).
- Manage cinema halls (including screening format and assigning exactly one seat type per hall: `Standard`, `VIP`, or `Premium` — **implemented**; cannot change seat type once a hall has seats).
- Manage seats (**completed & verified** December 29, 2026 — automatically generated from rows and seats per row, e.g., `A1`, `A2`, `B1`, only for halls with zero seats; seats inherit the hall's `seat_type_id`, start with `active` status, can be toggled Active/Inactive, cannot have individual seat-type or price overrides, and are protected from deletion if they have booking history).
- Manage showtimes (**implemented & verified** December 30, 2026 — fixed 15-minute cleaning interval, same-hall conflict & midnight detection, booked-showtime protection).
- Manage bookings.
- View booking records.

### Super Admin Features *(Planning Confirmed January 2, 2027 — Implementation Not Started)*
Super Admin Account Management consists of **two separate management sections** with separate pages and controllers (restricted strictly to `['auth', 'role:super_admin']`):
- **Admin Account Management:** Create, view list, search, view details, edit, deactivate, and reactivate Admin accounts.
- **Customer Account Management:** View list, search, view details, deactivate, and reactivate Customer accounts.

#### Account Management Security & History Preservation Rules
- Only `super_admin` can access Admin Account Management and Customer Account Management (`admin` and `customer` users are denied with HTTP `403`).
- Never permanently delete Admin or Customer accounts — preserve all existing `bookings`, `booking_seats`, and digital ticket records.
- Deactivated accounts (`status = 'inactive'`) cannot log in; active session records for a deactivated user are cleared immediately so the user is logged out right away.
- Super Admin can reactivate previously deactivated Admin and Customer accounts (`status = 'active'`).
- Prevent Super Admin from accidentally deactivating their own account, and enforce role checks so Admin routes only affect `admin` accounts and Customer routes only affect `customer` accounts.
- Keep existing `RoleMiddleware` and `User` model mass-assignment security (`role` and `status` remain **excluded** from `$fillable` and are assigned explicitly in controllers).
- **No new migrations needed:** the existing `users` table (`id`, `name`, `email`, `password`, `role`, `status`, timestamps) and `User::bookings()` relationship already support these rules.

#### Planned Architecture (Empty Placeholder Files Created)
- Controllers: `app/Http/Controllers/SuperAdmin/AdminController.php`, `app/Http/Controllers/SuperAdmin/CustomerController.php`
- Admin views: `resources/views/super_admin/admins/{index,create,show,edit}.blade.php`
- Customer views: `resources/views/super_admin/customers/{index,show}.blade.php`
- Dashboard (`resources/views/super_admin/dashboard.blade.php`): two separate cards/links (**Admin Account Management** and **Customer Account Management**)

## 5. Cinema Seating Business Rules (Legend Cinema Model)

Hall-level seat-type rules and Seat Management (seat generation) are **completed & verified** (December 29, 2026).

- Each cinema hall has **exactly one** seat type: `Standard`, `VIP`, or `Premium`.
- Base prices are currently `$3` (`Standard`), `$6` (`VIP`), and `$9` (`Premium`). The `$1` weekend surcharge remains a future booking-calculation rule.
- Intended capacity hierarchy (business guideline, **not** a hardcoded validation rule and **no fixed seat counts**): `Standard` halls generally have the highest capacity, `VIP` halls generally have fewer seats than `Standard`, and `Premium` halls generally have fewer seats than `VIP`.
- The admin selects the hall's seat type when creating or editing the hall, not when generating seats. Changing a hall's seat type is blocked once the hall contains seats.
- The admin sets actual capacity by entering the number of rows and seats per row; seat labels (`A1`, `A2`, `A3`, `B1`, `B2`, `B3`, etc.) are generated automatically.
- Seat generation is allowed only if the selected hall currently has zero seats. Every generated seat inherits the hall's `seat_type_id` and starts with `active` status.
- Admin cannot individually change a seat's type or price, can edit seat status between Active and Inactive, and seats with booking history must be protected from deletion.
- All seats in the same hall share the same base ticket price. Ticket pricing during booking uses the seat type associated with the hall.

## 6. Showtime Scheduling Rules

Showtime Management is **implemented & verified** (December 30, 2026).

1. **Cleaning interval is fixed at 15 minutes** between consecutive movies in the same cinema hall (`Movie end time + 15 minutes`). No admin setting or configuration page is included in the first version.
2. **Scheduling conflicts are checked within the same hall**, including midnight rollover across adjacent dates (via cross-database `whereDate()` filtering compatible with both MySQL and SQLite).
3. **Different halls may have simultaneous showtimes.**
4. **Cancelled showtimes do not block scheduling.**
5. **A showtime with bookings cannot be rescheduled** (`movie_id`, `hall_id`, `show_date`, and `start_time` cannot be changed).
6. **A showtime with bookings must be cancelled rather than permanently deleted.** Showtimes without bookings are permanently deleted.
7. **Booking history must be preserved** when a showtime is cancelled.

- **Example:** If Movie A starts at `10:00 AM` with a duration of `120` minutes (ends at `12:00 PM`), Movie B cannot start at `12:10 PM`, can start at `12:15 PM`, and can also start at `12:30 PM`.
- **Technical notes:** `show_date` uses strict `Y-m-d` validation, `start_time` uses `H:i`, scheduling runs inside `DB::transaction()` with `lockForUpdate()`, and the Showtime List page uses `withExists('bookings')` to avoid N+1 queries. Both Admin and Super Admin access Showtime Management via `['auth', 'role:admin,super_admin']` and their respective dashboards.

## 7. Booking Reservation & Expiration Rules (Approved Decision — December 30, 2026)

*Status: **Admin Booking Management — COMPLETED & VERIFIED (January 2, 2027)**. The nullable `expires_at`, `qr_token`, and `collected_at` columns are migrated; `Customer\BookingController` (`selectSeats()`, `store()`, `showPayment()`, `expire()`, `pay()`, `fail()`, `showTicket()`, `myTickets()`, `scanSuccess()`, `scanFail()`), the Demo Payment Page, **Digital Ticket & QR Code Generation**, **Digital Ticket Scan Dialogs and My Tickets Upcoming/History**, controller folder reorganization, and **Admin Booking Management** (List, Details, **Ticket Collection** column, **Cancel Booking** with transaction/`lockForUpdate()`, collected-ticket guard, seat release, QA layout fixes, and 11 feature tests) are complete and verified (**`123` tests passed, `691` assertions, `0` failures**; live Chrome QA passed). **Super Admin Account Management** remains **NOT STARTED**.*

### Approved Booking and Payment Status Mapping
`booking_status` tracks the reservation/booking lifecycle, while `payment_status` tracks the demo payment result (`failed` is a **payment status**, not a booking status).

| Situation | `booking_status` | `payment_status` | Seat availability |
|---|---|---|---|
| Customer creates a temporary reservation | `pending` | `pending` | Held for 10 minutes (only while `expires_at` has not passed) |
| Demo payment succeeds | `confirmed` | `paid` | Held (confirmed booking) |
| 10-minute reservation expires without payment | `expired` | `pending` | Released |
| Demo payment fails | `cancelled` | `failed` | Released |

### Temporary Seat Reservation
- When a customer creates a temporary reservation (`booking_status = pending`, `payment_status = pending`), the selected seats are temporarily reserved for **10 minutes**.
- Store the server-calculated expiration timestamp in an `expires_at` field on the `bookings` table.
- The **Laravel backend** is authoritative for checking expiration. Do **not** trust the browser countdown timer as the source of truth.
- Customers must not be able to extend a reservation by changing their browser/system clock.
- `pending` bookings hold seats **only** while they have not expired (`expires_at` has not passed).
- `confirmed` bookings (`booking_status = confirmed`, `payment_status = paid`) keep their seats.
- `expired` reservations (`booking_status = expired`, `payment_status = pending`) and `cancelled` bookings (including failed demo payments where `booking_status = cancelled` and `payment_status = failed`) release their seats so other customers can book them.

### Countdown & Expiration Experience
- Display a **10-minute countdown** on the booking/payment page.
- If the customer completes demo payment successfully before expiration, set `booking_status = confirmed` and `payment_status = paid`, keep the seats, and stop the countdown.
- If demo payment fails before expiration, set `booking_status = cancelled` and `payment_status = failed`, release the seats, and keep booking records for history.
- If the reservation expires before payment is completed:
  1. Update `booking_status` to `expired` (`payment_status` remains `pending`).
  2. Release the selected seats so other customers can book them.
  3. Display an expiration dialog with this exact message:
     > "Your 10-minute reservation has expired because payment was not completed in time. Your selected seats have been released and are now available for other customers."
  4. Display a **Back to Seat Selection** button.
  5. Automatically redirect to the seat-selection page for the same showtime after **5 seconds**.
  6. Allow customers to click **Back to Seat Selection** to return immediately without waiting.

### Confirmed Demo Payment Approach (Approved Decision — January 1, 2027)
- **Option 2 — Demo Payment:** CineBook uses a **static ABA KHQR image** for visual demonstration only. There is **no ABA Bank API integration**, **no real payment gateway**, **no real payment verification**, and **no real money transactions**.
- **Static QR image path:** `storage/app/public/payment/aba-khqr.JPG` (displayed using `asset('storage/payment/aba-khqr.JPG')`; can be replaced manually while keeping the same filename and location).
- **Payment page displays:** booking reference, movie title and poster, cinema and hall information, showtime date and time, selected seats, total booking amount, static ABA KHQR image, 10-minute reservation countdown, demo payment instructions, and the required payment disclaimer.
- **Required payment disclaimer:**
  > "This is a demonstration payment system. The ABA KHQR is displayed for reference only. CineBook does not verify actual bank transfers. No real payment is processed."
- **Two demo actions:** **Pay Now (Demo)** (only if unexpired on the server → `confirmed` / `paid`, stops countdown, redirects to the Digital Ticket page) and **Simulate Payment Failure** (`cancelled` / `failed`, releases seats, preserves history).
- **Scope exclusions:** no real payment gateway, no payment screenshot upload, no manual Admin payment approval, no additional Admin payment-management features, and no PDF ticket/receipt generation (Digital Ticket displayed on the website only).

### Digital Ticket, My Tickets & QR Scan Simulation Rules (Completed & Verified — January 2, 2027)
- **Digital Ticket & QR Code Generation (Completed January 2, 2027):** `bookings.qr_token` (nullable unique) and `bookings.collected_at` (nullable timestamp) are migrated and configured on `Booking`; `defectivecode/qrcode` `5.0.0` renders an SVG QR code on `resources/views/customer/bookings/ticket.blade.php` (`bookings.ticket`, `BookingController::showTicket()`); successful demo payment generates a UUID token and redirects to the Digital Ticket page.
- **My Tickets page (Completed & Categorized January 2, 2027):** `GET /my-tickets` (`bookings.my-tickets`, `BookingController::myTickets()`) displays only the logged-in customer's confirmed, paid bookings with a QR token, split into two clickable tabs using `collected_at` as the single source of truth (no additional status column):
  - **Upcoming (`collected_at IS NULL`):** Uncollected valid tickets, with **"No Upcoming Tickets"** empty state.
  - **History (`collected_at IS NOT NULL`):** Already collected tickets labeled **Collected**, with **"No Ticket History"** empty state.
- **QR Scan Simulation (Completed January 2, 2027):** Two buttons appear below the Digital Ticket while uncollected (`collected_at IS NULL`):
  - **Successful Scan:** Validates ownership, status, and token inside `DB::transaction()` with `lockForUpdate()` and an atomic `whereNull('collected_at')` update, saves `collected_at`, redirects back with a centered **"Ticket Collected Successfully!"** modal (**X** closes without undoing collection; **Done** redirects to **My Tickets**), and hides the scan buttons afterward.
  - **Failed Scan:** Validates ownership, status, and token without changing `collected_at`, redirects back with a centered **"QR Scan Failed"** modal (**"Your ticket is still valid. It has not been collected. Please try again."** with **X** and **Try Again** buttons), leaving the ticket **Not Collected**, QR code visible, and both scan buttons available.
- **Duplicate collection protection:** Concurrent and repeat scan requests are blocked via `DB::transaction()`, `lockForUpdate()`, and the conditional `whereNull('collected_at')` update. Already-collected attempts return an error banner without changing `collected_at` or showing the uncollected dialog.
- **Scope limitations:** No physical e-ticket machine integration, no physical QR scanner integration, no printer integration, and no real payment gateway. QR scanning is simulated through website buttons only.

### Technical Rules
- Laravel backend expiration checks are authoritative.
- Seat availability queries must exclude expired bookings.
- Database transactions and row locking must prevent two customers from successfully reserving the same seat.
- Ticket prices must be calculated on the server using the seat's assigned seat type and any applicable weekend surcharge.
- Preserve `bookings` and `booking_seats` records for history when a booking expires; do not delete historical booking records.
- Uses a standard countdown and server-side checks only (no WebSockets or real-time broadcasting).

## 8. Development Priorities

1. Set up the Laravel project.
2. Design the MySQL database.
3. Develop user authentication.
4. Develop customer and admin roles.
5. Develop movie management.
6. Develop cinema, hall, and seat management *(cinemas, halls with hall-level seat types, and seat management are completed & verified; seat management verified December 29, 2026)*.
7. Develop showtime management *(completed & verified December 30, 2026)*.
8. Develop seat selection *(foundation & automated tests completed January 1, 2027 — Customer Showtime Browsing and Seat Selection UI/JS browser-tested; final UI redesign deferred until backend is complete)*.
9. Develop ticket booking *(**completed & verified January 1, 2027** — `expires_at`, `BookingController::store()`, Demo Payment Page, countdown, expiration handling, and **Demo Payment Success & Failure** complete; **`101` tests passed, `540` assertions**, live Chrome & `npm run build` passed; no real payment integration)*.
10. Develop Digital Ticket (with QR code), My Tickets (Upcoming & History tabs), and QR Scan Simulation *(**completed & verified January 2, 2027**)*; **Controller Reorganization** & **Admin Booking Management** *(List, Details, Cancellation, QA fixes, 11 tests — **`123` total tests / `691` assertions** + live Chrome QA passed)* completed January 2, 2027; next: **Super Admin Account Management** *(Admin + Customer Account Management — planning confirmed, structure prepared, implementation not started)*.
11. Test the complete system.

## 9. Development Rules

- Keep the project simple and achievable.
- Develop one feature at a time.
- Avoid unnecessary features.
- Use beginner-friendly explanations.
- Follow Laravel best practices.
- Use MySQL for database management.
- Protect user information.
- Prevent double booking of seats.
- Test each feature before moving forward.
- Keep the code organized and maintainable.

## 10. AI Assistant Instructions

You are helping a beginner develop CineBook.

Your responsibilities are to:

- Act as a patient programming teacher and project guide.
- Explain technical concepts in simple language.
- Give instructions one step at a time.
- Do not assume the developer already understands programming.
- Review existing project files before suggesting changes.
- Never overwrite or delete existing code without explaining why.
- Track completed and pending tasks.
- Ask for approval before moving to a major development stage.

**Important:** CineBook is a normal movie ticket booking system. It does not require an AI chatbot or AI integration. Focus on completing the core booking system within the available development time.
