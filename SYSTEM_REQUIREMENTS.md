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

Proposed fields:
- `id`
- `cinema_id`
- `name`
- `screening_format`
- `created_at`
- `updated_at`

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

Proposed fields:
- `id`
- `hall_id`
- `seat_type_id`
- `seat_row`
- `seat_number`
- `created_at`
- `updated_at`

Seat generation:
- Admin enters the number of rows and seats per row.
- System automatically generates seats.
- Example: A1, A2, A3, B1, B2, B3.
- Admin can assign Standard, VIP, or Premium categories to seats.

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

- One Cinema has many Halls.
- One Hall has many Seats.
- One Seat Type can be assigned to many Seats.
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
- Monday–Friday tickets use the normal base price.
- Saturday and Sunday tickets add a flat $1 surcharge per ticket.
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
- Showtime management: block two showtimes in the same hall at overlapping times.
- Booking validation: check that each chosen seat belongs to the same hall as the showtime.

## 14. Features Excluded from the Project

To keep development achievable within 1–2 months, we will not implement:

- AI chatbot.
- AI movie recommendations.
- Real online payment gateway.
- Real-time seat updates.
- Email or SMS notifications.
- Other unnecessary complicated features.
