# CineBook 🎬

**CineBook — Movie Ticket Booking System**

## 1. Project Introduction

CineBook is a web-based movie ticket booking system developed as a full-stack final course project.

It allows customers to browse movies, view cinema branches and showtimes, select available seats, book movie tickets with a simulated (demo) payment flow, and view digital booking receipts. Cinema administrators manage movies, cinemas, halls, seats, showtimes, and bookings through an admin dashboard, while the Super Admin manages Admin accounts.

## 2. Project Purpose

The main purpose of CineBook is to make movie ticket booking easier and more convenient through a simple, reliable web application built within a 1–2 month timeline.

To keep the project focused and achievable, CineBook does not include AI chatbots, AI recommendations, real online payment gateways, real-time seat updates, or email/SMS notifications.

## 3. Technologies Used

- **Backend:** Laravel 13.47.0 (PHP 8.5.10)
- **Database:** MySQL 8.0.46
- **Frontend:** HTML, CSS, JavaScript, Tailwind CSS
- **Package Manager:** Composer 2.10.3
- **Version Control:** Git and GitHub

## 4. User Roles

All three roles share one `users` table and one login page. After login, Laravel checks the user's `role` and redirects them to the appropriate dashboard:

- **Customer (`customer`):** Registers an account, browses movies, selects seats, books tickets via demo payment, and views their own booking history and digital receipts.
- **Admin (`admin`):** Created by the Super Admin. Manages movies, cinema branches, halls, seats, seat categories/prices, showtimes, and bookings.
- **Super Admin (`super_admin`):** Created manually by the developer. Has all Admin permissions and can also create, view, edit, and deactivate Admin accounts.

## 5. Main System Features

### Customer
- Register and log in.
- Browse and search movies by title.
- View movie details, cinema branches, and showtimes.
- Select multiple available seats.
- Book movie tickets and complete simulated (demo) payment.
- View booking history and digital booking receipts.

### Admin
- Log in to the Admin dashboard.
- Manage movies (Create, Read, Update, Delete).
- Manage cinema branches.
- Manage halls and seats (including screening formats: 2D, 3D, 4DX, ScreenX, IMAX).
- Manage seat categories and prices (`Standard`, `VIP`, `Premium`).
- Manage showtimes.
- View and manage bookings (including cancelling confirmed bookings when necessary).

### Super Admin
- Super Admin dashboard (includes all Admin permissions).
- Create, view, edit, and deactivate Admin accounts.

## 6. Current Development Progress

**Current Stage:** Authentication

### Completed
- Project planning, requirements, and system rules (`PROJECT_CONTEXT.md`, `DEVELOPMENT_RULES.md`, `SYSTEM_REQUIREMENTS.md`).
- Finalized Entity Relationship Diagram (`docs/CineBook_ERD.drawio`).
- Laravel 13.47.0 configured and connected to MySQL 8.0.46 (`cinebook` database).
- All 9 CineBook database tables created and verified in MySQL Workbench (`users`, `movies`, `cinemas`, `seat_types`, `halls`, `seats`, `showtimes`, `bookings`, `booking_seats`).
- All 9 Eloquent models created (`User` reviewed and kept safe; `Movie`, `Cinema`, `Hall`, `SeatType`, `Seat`, `Showtime`, `Booking`, and `BookingSeat` created with fillable fields and casts).
- All 18 Eloquent model relationships (both sides of all 9 pairs) implemented, syntax-checked, and tested in Laravel Tinker with actual database records; temporary test records were cleaned up afterward.
- Database seeders completed and verified (`SeatTypeSeeder` for `$3 / $6 / $9` base prices, `SuperAdminSeeder` for the initial Super Admin account, and `DatabaseSeeder`).

### Not Yet Completed
- Authentication.
- Feature development (movies, cinemas, halls/seats, showtimes, seat selection, ticket booking, booking history, admin dashboard) and final testing.

## 7. Upcoming Development Tasks

1. Review the existing Laravel authentication setup and plan the implementation.
2. Develop authentication (shared login page, customer registration, logout, and role-based redirects for `customer`, `admin`, and `super_admin`).
3. Continue with movie, cinema, hall/seat, and showtime management, seat selection, ticket booking, booking history, the admin dashboard, and final testing.

## Developer

Individual Student — Final Course Project
