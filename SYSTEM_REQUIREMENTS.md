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
- View booking history.
- View digital booking receipts.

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
- Create Admin accounts.
- View Admin accounts.
- Edit Admin accounts.
- Deactivate Admin accounts.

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
- View booking history.
- View digital booking receipts.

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

- Super Admin dashboard.
- Create Admin accounts.
- View Admin accounts.
- Edit Admin accounts.
- Deactivate Admin accounts.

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
- `created_at`
- `updated_at`

Booking reference example:
`CB-2026-0001`

Booking status:
- `pending`
- `confirmed`
- `cancelled`

Payment status:
- `pending`
- `paid`
- `failed`

Payment method:
- `demo`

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
- **Duplicate Seat Booking Prevention:** Keep the 9 tables; use Laravel database transactions and database row locking when processing bookings, check whether a seat is already booked for the selected showtime, and reject duplicate bookings.
- **Seat Release After Cancellation / Failed Payment:** Cancelled bookings remain in the database for records, and their seats become available again. Failed or unpaid bookings must not permanently block seats. Booking status must be checked when determining seat availability.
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

The agreed customer booking process:

1. Customer selects a movie.
2. Customer selects a cinema and showtime.
3. Customer selects available seats.
4. System calculates the total price.
5. Customer reviews the booking.
6. Customer proceeds to the demo payment page.
7. Customer chooses one of two buttons:
   - Pay Now (Demo)
   - Simulate Payment Failure
8. System processes the simulated payment result.
9. If successful, booking becomes confirmed.
10. System displays the digital booking receipt.

## 10. Demo Payment System

- No real payment gateway will be implemented.
- No real money will be charged.
- The payment page is only for demonstrating the booking process.

Two buttons:

### Pay Now (Demo)
- Simulates successful payment.
- Payment status becomes `paid`.
- Booking status becomes `confirmed`.
- Selected seats become unavailable.
- Digital receipt is generated.

### Simulate Payment Failure
- Simulates unsuccessful payment.
- Payment status becomes `failed`.
- Booking is not confirmed.
- Seats are not permanently reserved.
- Customer can try again or leave the booking process.

## 11. Booking Cancellation Rules

- Customers cannot cancel confirmed bookings.
- Customers can leave before completing demo payment.
- Admin can cancel a confirmed booking when necessary.
- Cancelled booking records remain in the database for history.
- When Admin cancels a confirmed booking, its seats become available again.
- The system must prevent cancelled seats from remaining unavailable.

## 12. Digital Booking Receipt

After successful demo payment, the system displays a digital receipt on the website.

Receipt information:
- Booking reference.
- Movie title.
- Cinema branch.
- Hall.
- Screening format.
- Show date.
- Show time.
- Selected seats.
- Total price.
- Payment method: Demo Payment.
- Payment status: Paid (Simulated).

The receipt must clearly state that no real payment was made.

Customers can view their receipts later through booking history.

We will display the receipt on the website. PDF receipt generation is not included in the current scope.

## 13. Security and Technical Rules

- Use Laravel database transactions when processing bookings.
- Prevent duplicate seat bookings for the same showtime.
- Only allow customers to select available seats.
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
- Real online payment gateway.
- Real-time seat updates.
- Email or SMS notifications.
- Other unnecessary complicated features.
