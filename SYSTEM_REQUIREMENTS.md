# CineBook — System Requirements & Planning Decisions

## 1. Project Overview

- **Project Name:** CineBook
- **Project Type:** Movie Ticket Booking System
- **Developer:** Individual Student
- **Development Timeline:** 1–2 months
- **Technology Stack:**
  - Laravel (PHP)
  - MySQL
  - HTML
  - CSS
  - JavaScript
  - Tailwind CSS

## 2. User Roles

The system has three user roles:

### Customer
- Register an account.
- Log in and log out.
- Browse and search movies.
- View movie details.
- View cinema locations and showtimes.
- Select available seats.
- Book movie tickets.
- Complete demo payment.
- View booking history and My Tickets.
- View Digital Tickets (with unique QR code) and simulate QR scan collection.

### Admin
- Log in to the Admin dashboard.
- Manage movies (Create, Read, Update, Delete).
- Manage cinema branches.
- Manage halls.
- Manage seats and seat categories.
- Manage showtimes.
- View and manage bookings.
- Cancel bookings when necessary.

### Super Admin
- Has all Admin permissions.
- **Admin Account Management** *(planning confirmed January 2, 2027 — implementation not started)*:
  - Create Admin accounts.
  - View the Admin account list.
  - Search Admin accounts.
  - View Admin details.
  - Edit Admin information.
  - Deactivate Admin accounts.
  - Reactivate Admin accounts.
- **Customer Account Management** *(planning confirmed January 2, 2027 — implementation not started)*:
  - View the Customer account list.
  - Search Customer accounts.
  - View Customer details.
  - Deactivate Customer accounts.
  - Reactivate Customer accounts.

### Authentication Decisions
- Use one shared login page for all roles.
- Laravel checks the user's role after login.
- Redirect users to the appropriate dashboard.
- Customers can register themselves.
- Admin accounts are created by Super Admin.
- The Super Admin account is created manually by the developer.
- All three roles share one `users` database table.
- Use a `role` field with these values:
  - `customer`
  - `admin`
  - `super_admin`
- All users log in using email and password.

## 3. Essential Customer Features

- Customer registration and login.
- Browse movies.
- Search movies by title.
- View movie details.
- View cinema branches and addresses.
- View movie showtimes.
- View available seats.
- Select multiple seats.
- Book tickets.
- Complete simulated payment.
- View booking history and My Tickets.
- View Digital Tickets (with unique QR code) and simulate QR scan collection.

## 4. Essential Admin Features

- Admin dashboard.
- Movie management.
- Cinema management.
- Hall management.
- Seat management.
- Seat category and price management.
- Showtime management.
- Booking management.

## 5. Essential Super Admin Features

*(Confirmed January 2, 2027 — folder/file structure prepared, implementation not yet started. Admin and Customer management must remain separate sections with separate controllers and views.)*

### A. Admin Account Management
- Create Admin accounts.
- View the Admin account list.
- Search Admin accounts.
- View Admin details (`resources/views/super_admin/admins/show.blade.php`).
- Edit Admin information (password optional on edit; unique email ignoring the current Admin).
- Deactivate Admin accounts.
- Reactivate Admin accounts.

### B. Customer Account Management
- View the Customer account list.
- Search Customer accounts (search grouped safely so non-customer accounts are never leaked).
- View Customer details (including preserved booking history).
- Deactivate Customer accounts.
- Reactivate Customer accounts.

### Account Management Security & History Rules
1. **Strict access control:** Only `super_admin` (`['auth', 'role:super_admin']`) can access Admin Account Management and Customer Account Management. Both `admin` and `customer` users (and inactive users) are blocked with HTTP `403`.
2. **Never permanently delete accounts:** Do not implement `destroy()` or permanent deletion for Admin or Customer accounts.
3. **Preserve booking & ticket history:** Customer deactivation must never delete or modify existing `bookings`, `booking_seats`, or digital ticket records.
4. **Login & active session enforcement:** Deactivated accounts (`status = 'inactive'`) cannot log in. When an Admin or Customer account is deactivated, clear that user's active records in the `sessions` table so they are immediately logged out.
5. **Reactivation:** Super Admin can reactivate deactivated Admin and Customer accounts (`status = 'active'`).
6. **Self-deactivation & role guards:** Prevent Super Admin from deactivating their own account, and ensure Admin routes operate only on `role = 'admin'` and Customer routes operate only on `role = 'customer'`.
7. **Mass-assignment & schema protection:** Keep `role` and `status` **out** of `User::$fillable` and assign them explicitly in controllers. No new database migrations or tables are required (`users` already contains `id`, `name`, `email`, `password`, `role`, `status`, and timestamps, and `User::bookings()` already exists).

## 6. Database Design — 9 Main Tables

We agreed to use these nine tables as the starting database design.

### 1. users
Stores all Customer, Admin, and Super Admin accounts.

Important fields:
- `id`
- `name`
- `email`
- `password`
- `role`
- `status`
- `created_at`
- `updated_at`

### 2. movies
Stores movie information.

Proposed fields:
- `id`
- `title`
- `description`
- `genre`
- `duration`
- `release_date`
- `poster`
- `created_at`
- `updated_at`

Movie posters:
- Admin uploads poster images.
- Images are stored in Laravel public storage.
- Database stores only the image path.

Now Showing and Coming Soon categories should be determined from showtime schedules rather than manually assigned movie categories.

### 3. cinemas
Stores cinema branch information.

| Field | Requirement | Database type |
|---|---|---|
| `name` | Required | `VARCHAR(255)` |
| `address` | Required | `VARCHAR(255)` |
| `city` | Required | `VARCHAR(255)` |
| `phone` | Optional | `VARCHAR(255)` |
| `opening_time` | Required | `TIME` |
| `closing_time` | Required | `TIME` |
| `google_map_link` | Required | `VARCHAR(2048)` |

Timestamps: `created_at`, `updated_at`.

Cinema rules:
- One Cinema has many Halls (`Cinema::halls()`).
- Cinema CRUD is restricted to `admin` and `super_admin` (`['auth', 'role:admin,super_admin']`).
- A cinema cannot be deleted if it has existing halls.
- `opening_time` and `closing_time` use 24-hour time format (`H:i`, e.g., `09:00`).
- `google_map_link` must be a valid `http` or `https` URL with a maximum length of 2,048 characters (`url:http,https`, `max:2048`).

### 4. halls
Stores screening halls belonging to cinema branches.

Current database fields (verified in `2026_12_18_084700_create_halls_table.php` and `2026_12_29_050044_add_seat_type_id_to_halls_table.php`):
- `id`
- `cinema_id` (required FK referencing `cinemas.id`, no cascade deletion)
- `seat_type_id` (required FK referencing `seat_types.id`, no cascade deletion — **implemented December 29, 2026**)
- `name`
- `screening_format`
- `created_at`
- `updated_at`

Hall rules:
- Each hall has exactly one seat type (`Standard`, `VIP`, or `Premium`), selected when creating or editing the hall.
- Seat types in Hall create/edit dropdowns are ordered by `base_price` (`Standard — $3.00`, `VIP — $6.00`, `Premium — $9.00`).
- Changing a hall's `seat_type_id` is prevented if the hall already has existing seats.
- A hall cannot be deleted if it has existing seats or showtimes.

Each hall has one fixed screening format:
- 2D
- 3D
- 4DX
- ScreenX
- IMAX

The showtime automatically inherits its screening format from its hall.

### 5. seat_types
Stores seat categories and their base prices.

Initial example prices (approved):
- Standard: $3
- VIP: $6
- Premium: $9

These are starting prices. Admin can change them through the dashboard.

### 6. seats
Stores individual seats in each hall.

Current database fields (verified in `2026_12_18_084932_create_seats_table.php` and `2026_12_29_042309_add_status_to_seats_table.php`):
- `id`
- `hall_id`
- `seat_type_id`
- `seat_row`
- `seat_number`
- `status` (default: `'active'`)
- `created_at`
- `updated_at`

Agreed seat generation rules (**implemented & verified** December 29, 2026):
1. Admin selects an existing hall.
2. Admin enters the number of rows.
3. Admin enters the number of seats per row.
4. Seat labels are generated automatically: `A1`, `A2`, `A3`, `B1`, `B2`, `B3`, etc.
5. Every generated seat inherits `seat_type_id` from its selected hall.
6. Every generated seat starts with `active` status.
7. An admin can generate seats only if the selected hall currently has zero seats.
8. Admin cannot individually change a seat's type or price.
9. Admin can edit seat status between Active and Inactive.
10. Seats with booking history must be protected from deletion.

### Cinema Seating Business Rules (Legend Cinema Model)

Approved business-rule decision (December 29, 2026) — hall-level seat-type rules and seat generation are **implemented & verified** (December 29, 2026):

1. Each cinema hall has **exactly ONE** seat type.
2. Available seat types are: `Standard`, `VIP`, and `Premium`.
3. A `Standard` hall generally has the highest seating capacity.
4. A `VIP` hall generally has fewer seats than a `Standard` hall.
5. A `Premium` hall generally has fewer seats than a `VIP` hall.
6. Every seat inside a hall must use the seat type assigned to that hall.
7. All seats in the same hall have the same base ticket price because they share the same seat type.
8. The admin selects the seat type when creating or editing a hall, not when generating seats.
9. The admin determines the actual seating capacity by entering the number of rows and seats per row.
10. Seat labels are automatically generated, such as `A1`, `A2`, `A3`, `B1`, `B2`, `B3`.

Clarifications:
- `Standard`, `VIP`, and `Premium` do **not** have fixed seat counts.
- The admin can decide the actual capacity of each hall.
- The capacity hierarchy describes the intended business model, **not** a hardcoded validation rule.
- Current base prices are `$3` (`Standard`), `$6` (`VIP`), and `$9` (`Premium`). The flat `$1` weekend surcharge remains a future booking-calculation rule.

**Expected System Workflow:**
- **Hall Management (implemented):** Admin selects a cinema, enters hall name and required hall information, and selects exactly one seat type (`Standard`, `VIP`, or `Premium`). Changing the seat type is blocked if the hall already has seats.
- **Seat Management (implemented & verified December 29, 2026):** Admin selects an existing hall with zero seats; CineBook automatically uses that hall's seat type; admin enters rows and seats per row; CineBook generates seats automatically starting with `active` status so every seat inherits the hall's `seat_type_id`; admin cannot individually change a seat's type or price, can toggle seat status between Active and Inactive, and seats with booking history are protected from deletion.
- **Booking:** Customers select showtimes and seats; ticket pricing uses the seat type associated with the hall.

### 7. showtimes
Stores movie screening schedules.

Proposed fields:
- `id`
- `movie_id`
- `hall_id`
- `show_date`
- `start_time`
- `status`
- `created_at`
- `updated_at`

Each showtime connects one movie with one hall on a particular date and time.

The hall determines the screening format.

Ticket prices come from seat categories, so a separate `base_price` field in showtimes is not needed in the current design.

#### Showtime Scheduling and Cleaning Interval Rules

Confirmed business-rule decision (December 30, 2026) — **implemented & verified** (December 30, 2026):

- CineBook uses a **fixed 15-minute cleaning interval** between movies scheduled in the same cinema hall.
- The next available screening time is calculated as:

  `Movie end time + 15 minutes`

- **Example:** If Movie A starts at `10:00 AM` and has a duration of `120` minutes, it ends at `12:00 PM`. With the 15-minute cleaning and preparation interval:
  - Movie B **cannot** start at `12:10 PM`.
  - Movie B **can** start at `12:15 PM`.
  - Movie B **can** also start at `12:30 PM`.

**Scheduling validation requirements for Showtime Management:**
1. Calculate the movie's ending time using its start time and duration.
2. Add a fixed 15-minute cleaning interval.
3. Prevent scheduling conflicts in the same hall on the same date.
4. Allow simultaneous showtimes in different halls.
5. Ignore cancelled showtimes when checking scheduling conflicts.
6. Apply the same rule when creating or updating a showtime.
7. Ensure the cleaning interval is respected between consecutive movies.

**First-version scope:**
- The 15-minute cleaning interval is fixed for the first version.
- Do not add an admin setting or configuration page for changing the interval.

### 8. bookings
Stores customer booking information.

Proposed fields:
- `id`
- `booking_reference`
- `user_id`
- `showtime_id`
- `total_amount`
- `booking_status`
- `payment_status`
- `payment_method`
- `expires_at` *(added as nullable `TIMESTAMP` in `2026_12_31_063931_add_expires_at_to_bookings_table.php` — `Ran` batch 6 — and cast to `datetime` on `Booking`; stores the server-calculated expiration time for temporary `pending` seat reservations, 10 minutes after creation)*
- `created_at`
- `updated_at`

Booking reference example:
`CB-2026-0001`

Booking status (`booking_status` — tracks the lifecycle of the reservation/booking):
- `pending` *(temporary reservation; holds selected seats only while `expires_at` has not passed)*
- `confirmed` *(holds selected seats)*
- `cancelled` *(releases selected seats while preserving history; used for admin cancellations and failed demo payments)*
- `expired` *(approved December 30, 2026 — assigned when a `pending` booking is not paid before `expires_at`; releases selected seats while preserving history)*

Payment status (`payment_status` — tracks the outcome of the demo payment):
- `pending` *(payment has not been attempted or completed yet)*
- `paid` *(demo payment succeeded)*
- `failed` *(demo payment failed; `failed` is a payment status, not a booking status)*

Payment method:
- `demo`

#### Approved Booking and Payment Status Mapping

| Situation | `booking_status` | `payment_status` | Seat availability |
|---|---|---|---|
| Customer creates a temporary reservation | `pending` | `pending` | Held for 10 minutes (only while `expires_at` has not passed) |
| Demo payment succeeds | `confirmed` | `paid` | Held (confirmed booking) |
| 10-minute reservation expires without payment | `expired` | `pending` | Released |
| Demo payment fails | `cancelled` | `failed` | Released |

Important clarifications:
- `failed` is a **payment status**, not a booking status.
- A failed demo payment must set `booking_status = cancelled` and `payment_status = failed`.
- Expired reservations must set `booking_status = expired` while `payment_status` remains `pending`.
- Both `cancelled` and `expired` reservations release their seats.
- `confirmed` reservations (and unexpired `pending` reservations) hold their seats.
- Booking records (`bookings`) and booking-seat records (`booking_seats`) are always kept for customer history.

### 9. booking_seats
Stores seats included in each booking.

Proposed fields:
- `id`
- `booking_id`
- `seat_id`
- `ticket_price`
- `created_at`
- `updated_at`

Each booking can contain multiple seats.

The actual ticket price is saved for each seat so historical receipts remain unchanged when Admin updates seat prices.

## 7. Database Relationships

We agreed on these relationships:

- One Cinema has many Halls (`Cinema::halls()` ↔ `Hall::cinema()`).
- One Seat Type can be assigned to many Halls (`SeatType::halls()` ↔ `Hall::seatType()` via `halls.seat_type_id`, **implemented December 29, 2026**).
- One Hall has many Seats (`Hall::seats()` ↔ `Seat::hall()`).
- One Seat Type can be assigned to many Seats (`SeatType::seats()` ↔ `Seat::seatType()`; every seat in a hall must share its hall's seat type).
- One Movie has many Showtimes.
- One Hall has many Showtimes.
- One Customer can have many Bookings.
- One Showtime can have many Bookings.
- One Booking has many Booking Seats.
- One Seat can appear in many Booking Seat records over time.

Important constraints and rules:
- **Unique User Email:** `users.email` must be UNIQUE.
- **Unique Seat Identification:** The combination of `hall_id`, `seat_row`, and `seat_number` must be UNIQUE (different halls can have seats with the same row and seat number).
- **Unique Booking Reference:** `bookings.booking_reference` must be UNIQUE.
- **Unique Seat Type Name:** `seat_types.name` must be UNIQUE.
- **Unique Seat Per Booking:** `booking_seats` must have a composite unique constraint `UNIQUE (booking_id, seat_id)` so the same seat cannot appear twice in one booking.
- **Required Foreign Keys:** Foreign keys (`user_id`, `showtime_id`, `hall_id`, `seat_id`, `seat_type_id`, etc.) must not be empty (`NOT NULL`).
- **Soft/Status Preservation:** Do not delete users, showtimes, or seats that have booking history; use `status` fields instead (`users.status`: `active` / `inactive`; `showtimes.status`: e.g. `scheduled` / `cancelled`).
- **Duplicate Seat Booking Prevention:** Keep the 9 tables; use Laravel database transactions and database row locking when processing bookings, check whether a seat is already held by a `confirmed` booking or an unexpired `pending` booking for the selected showtime, and reject duplicate bookings.
- **Seat Release After Cancellation / Expiration / Failed Payment:** Cancelled and expired bookings (including failed demo payments, where `booking_status = cancelled` and `payment_status = failed`) remain in the database for records (`bookings` and `booking_seats` are never deleted), and their seats become available again. Expired `pending` bookings (where `expires_at` has passed), expired bookings (`booking_status = expired`, `payment_status = pending`), and cancelled bookings (`booking_status = cancelled`, including failed demo payments with `payment_status = failed`) must not block seats. Both `booking_status` and `expires_at` must be checked by the Laravel backend when determining seat availability.
- A seat can be booked again for a different showtime.

## 8. Ticket Pricing Rules

- Currency: USD only.
- Pricing is shared across all cinema branches.
- Standard, VIP, and Premium seats have different base prices.
- Because each hall has exactly one seat type, all seats in the same hall share the same base ticket price. Ticket pricing uses the seat type associated with the hall.
- Monday–Friday tickets use the normal base price.
- Saturday and Sunday tickets add a flat $1 surcharge per ticket *(future booking-calculation rule)*.
- The system calculates the price automatically.
- Actual ticket prices are saved in `booking_seats.ticket_price` so changing base prices later does not affect historical receipts.

Approved prices:
- Standard weekday: $3 | weekend: $4
- VIP weekday: $6 | weekend: $7
- Premium weekday: $9 | weekend: $10

## 9. Booking Process

The agreed customer booking process (all steps 1–11 are **completed and verified** as of January 2, 2027, including Digital Ticket, unique QR code, My Tickets Upcoming/History tabs, and QR Scan Simulation):

1. Customer selects a movie.
2. Customer selects a cinema and showtime.
3. Customer selects available seats (excluding seats held by `confirmed` bookings or unexpired `pending` bookings).
4. System calculates the ticket prices and total amount on the server using the hall's assigned seat type and any applicable weekend surcharge.
5. Customer reviews the booking and creates a temporary reservation (`booking_status = pending`, `payment_status = pending`) inside a database transaction with row locking, reserving the selected seats temporarily for **10 minutes** (`expires_at` saved on the `bookings` record).
6. Customer proceeds to the booking/demo payment page, where a **10-minute countdown** is displayed.
7. Customer chooses one of two buttons before the reservation expires:
   - Pay Now (Demo)
   - Simulate Payment Failure
8. Laravel checks expiration on the server before processing the payment result (never trusting the browser clock or countdown).
9. If paid successfully before expiration, `booking_status` becomes `confirmed`, `payment_status` becomes `paid`, the countdown stops, the seats remain held, and the customer is redirected to the **Digital Ticket** page (with a unique QR code and QR Scan Simulation controls; see Section 12).
10. If demo payment fails before expiration, `booking_status` becomes `cancelled`, `payment_status` becomes `failed`, the selected seats are released, and booking history is preserved.
11. If the reservation expires before payment is completed, `booking_status` becomes `expired` (while `payment_status` remains `pending`), the selected seats are released, booking history is preserved, and the expiration dialog redirects the customer back to seat selection for the same showtime (see Section 10).

## 10. Demo Payment System

**Confirmed Payment Decision (January 1, 2027): Option 2 — Demo Payment**

- CineBook uses a **static ABA KHQR image** for visual demonstration only.
- No ABA Bank API integration or real payment gateway will be implemented.
- No real money transactions will be processed, and CineBook does not verify actual bank transfers.
- The payment page is only for demonstrating the movie ticket booking workflow.

### Static ABA KHQR Image

- **Storage path:** `storage/app/public/payment/aba-khqr.JPG`
- **Public URL helper:** `asset('storage/payment/aba-khqr.JPG')`
- The image can be replaced manually while keeping the exact same filename and location.

### Payment Page Contents

The customer payment page will display:
- Booking reference.
- Movie title and poster.
- Cinema and hall information.
- Showtime date and time.
- Selected seats.
- Total booking amount.
- Static ABA KHQR image (`asset('storage/payment/aba-khqr.JPG')`).
- 10-minute reservation countdown.
- Demo payment instructions and the required payment disclaimer below.

### Required Payment Disclaimer

The payment page must clearly communicate:

> "This is a demonstration payment system. The ABA KHQR is displayed for reference only. CineBook does not verify actual bank transfers. No real payment is processed."

### Payment Scope Exclusions

- No ABA Bank API integration.
- No real payment verification or real money transactions.
- No payment screenshot upload.
- No manual Admin payment approval.
- No additional Admin payment-management features.
- No PDF ticket/receipt generation (Digital Ticket is displayed on the website only).
- No physical e-ticket machine, physical QR scanner, or printer integration.

### Temporary Seat Reservation & Expiration Rules (Approved December 30, 2026 — Implemented & Tested)

- **10-minute reservation hold:** Creating a `pending` booking temporarily reserves the selected seats for 10 minutes.
- **Database field:** Store the server-calculated expiration timestamp in `bookings.expires_at`.
- **Backend authority:** Laravel is the single source of truth for checking expiration. Do not trust the browser countdown timer as authoritative.
- **Clock tampering protection:** Customers must not be able to extend a reservation by changing their browser/system clock.
- **Seat-holding rules:**
  - `pending` bookings (`booking_status = pending`, `payment_status = pending`) hold seats **only** while they have not expired (`expires_at` is in the future).
  - `confirmed` bookings (`booking_status = confirmed`, `payment_status = paid`) keep their seats.
  - `expired` reservations (`booking_status = expired`, `payment_status = pending`) and `cancelled` bookings (including failed demo payments where `booking_status = cancelled` and `payment_status = failed`) release their seats so other customers can book them.
- **History preservation:** When a booking expires or is cancelled (including failed demo payments), keep the `bookings` and `booking_seats` records in the database for history. Do **not** delete historical booking records.
- **Countdown & completion:** Display a 10-minute countdown on the booking/payment page. If the customer completes demo payment successfully before expiration, set `booking_status = confirmed` and `payment_status = paid`, and stop the countdown.
- **Expiration customer experience:** If the reservation expires before payment is completed:
  1. Update `booking_status` to `expired` (`payment_status` remains `pending`).
  2. Release the selected seats so other customers can book them.
  3. Display an expiration dialog with this exact message:

     > "Your 10-minute reservation has expired because payment was not completed in time. Your selected seats have been released and are now available for other customers."

  4. Display a **Back to Seat Selection** button.
  5. Automatically redirect to the seat-selection page for the same showtime after **5 seconds**.
  6. Allow customers to click **Back to Seat Selection** to return immediately without waiting.
- **Scope note:** A page countdown with server-side Laravel expiration checks is **not** a real-time seat update system (no WebSockets or broadcasting are introduced).

Two buttons:

### Pay Now (Demo)
- Simulates successful payment (allowed only if the reservation has not expired on the server).
- Payment status becomes `paid`.
- Booking status becomes `confirmed`.
- Countdown stops and selected seats remain reserved/unavailable.
- Customer is redirected to the **Digital Ticket** page displaying a unique QR code (see Section 12).

### Simulate Payment Failure
- Simulates unsuccessful payment.
- `payment_status` becomes `failed` (`failed` is a payment status, not a booking status).
- `booking_status` becomes `cancelled` (booking is not confirmed).
- Seats are released and do not block availability.
- Booking and booking-seat records are kept for customer history.
- Customer can try again or leave the booking process.

## 11. Booking Cancellation Rules

- Customers cannot cancel confirmed bookings.
- Customers can leave before completing demo payment.
- Admin can cancel a confirmed booking when necessary.
- Cancelled booking records remain in the database for history.
- When Admin cancels a confirmed booking, its seats become available again.
- The system must prevent cancelled seats from remaining unavailable.

## 12. Digital Ticket & QR Scan Simulation

*(Completed & verified January 2, 2027 — automated tests and live Chrome browser QA passed. This workflow supersedes the earlier standalone "Digital Booking Receipt" page description.)*

After successful demo payment, the system redirects the customer to a **Digital Ticket** page on the website.

### Digital Ticket Information
- Booking reference.
- Movie information (title, and poster/details as appropriate).
- Cinema branch.
- Hall.
- Screening format.
- Showtime (show date and start time).
- Selected seats.
- Total price.
- Payment method: Demo Payment.
- Payment status: Paid (Simulated).
- **Unique QR code** for the ticket.
- Ticket collection status (uncollected / collected).

The Digital Ticket must clearly state that no real payment was made.

Customers can view their tickets later through the **My Tickets** page, organized into two tabs using `bookings.collected_at` as the source of truth:
- **Upcoming (`collected_at IS NULL`):** Confirmed, paid bookings with a QR token that have not been collected yet (empty state: **"No Upcoming Tickets"**).
- **History (`collected_at IS NOT NULL`):** Confirmed, paid bookings with a QR token that have already been collected, labeled **Collected** (empty state: **"No Ticket History"**).

### QR Scan Simulation
Below the Digital Ticket (only while uncollected), display two simple simulation buttons:
- **Successful Scan:** Validates and marks the ticket as **collected** (`collected_at = now()`), then redirects back to the Digital Ticket page and shows a centered **"Ticket Collected Successfully!"** dialog (**X** closes without undoing collection; **Done** redirects to **My Tickets**).
- **Failed Scan:** Never modifies `collected_at`, redirects back to the Digital Ticket page, and shows a centered **"QR Scan Failed"** dialog (*"Your ticket is still valid. It has not been collected. Please try again."*) with **X** and **Try Again** buttons, leaving the ticket **Not Collected**, QR code visible, and both scan buttons available.

### Ticket Collection Validation Rules
- Prevent a ticket from being collected more than once (enforced with `DB::transaction()`, `lockForUpdate()`, and an atomic conditional `whereNull('collected_at')` update).
- Only valid, confirmed/paid, uncollected tickets owned by the authenticated customer with a non-empty QR token may be marked as collected.
- Already-collected scan attempts return an error notice without changing `collected_at` or showing the uncollected error dialog.
- Keep all ticket, booking, and booking-seat records for history.

### Scope Limitations
- Displayed on the website only — no PDF ticket/receipt generation.
- No physical e-ticket machine integration.
- No physical QR scanner integration.
- No printer integration.
- No real payment gateway.
- QR scanning is simulated through website buttons only.

## 13. Security and Technical Rules

- Use Laravel database transactions and database row locking when creating and confirming bookings so two customers cannot reserve the same seat.
- Prevent duplicate seat bookings for the same showtime.
- Only allow customers to select available seats; seat availability queries must block only unexpired `pending` bookings and `confirmed` bookings, and must exclude expired `pending` bookings, `expired` bookings, and `cancelled` bookings (including failed demo payments where `booking_status = cancelled` and `payment_status = failed`).
- Treat Laravel backend expiration checks (`bookings.expires_at`) as authoritative; never rely on the browser countdown or client clock as the source of truth.
- Calculate ticket prices and booking totals on the server using the seat's assigned seat type and any applicable weekend surcharge.
- Preserve historical `bookings` and `booking_seats` records (including ticket price snapshots) when bookings expire or are cancelled; do not delete them.
- Customers can view only their own booking history.
- Use Laravel authentication and role-based authorization.
- Validate user input.
- Preserve historical booking and ticket price information.
- Use a safe database strategy to release seats when Admin cancels bookings.
- Showtime management: prevent scheduling conflicts in the same hall (including across midnight) by enforcing the fixed 15-minute cleaning interval (`Movie end time + 15 minutes`), allowing simultaneous showtimes in different halls, ignoring cancelled showtimes, and applying the rule on both create and update (see Section 7, *Showtime Scheduling and Cleaning Interval Rules*; implemented & verified December 30, 2026).
- Booking validation: check that each chosen seat belongs to the same hall as the showtime.

## 14. Features Excluded from the Project

To keep development achievable within 1–2 months, we will not implement:

- AI chatbot.
- AI movie recommendations.
- Real online payment gateway or ABA Bank API integration.
- Real payment verification or real money transactions.
- Payment screenshot upload.
- Manual Admin payment approval or additional Admin payment-management features.
- PDF ticket/receipt generation (Digital Ticket is displayed on the website only).
- Physical e-ticket machine integration.
- Physical QR scanner integration (QR scanning is simulated via website buttons).
- Printer integration.
- Real-time seat updates.
- Email or SMS notifications.
- Other unnecessary complicated features.
