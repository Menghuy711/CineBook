# CineBook — Assignment 1 Summary

## 1. Assignment Information

- **Project Name:** CineBook
- **Project Title:** Web-Based Movie Ticket Booking System
- **Course:** Web and Cloud Technology 2
- **University:** Royal University of Phnom Penh
- **Lecturer:** Mr. Chhim Bunchhun
- **Developer:** Lor Menghuy
- **Submission Deadline:** Within a few days (exact date not confirmed).
- **Assignment Type:** Not confirmed by lecturer.

## 2. Assignment Understanding

The lecturer provided an 11-slide PowerPoint template.

Based on the template, Assignment 1 appears to be a project proposal presentation.

The presentation should explain:
- What CineBook is.
- Why we chose this project.
- What problems it addresses.
- What the project aims to achieve.
- What features are included in the project.
- What existing systems are available.
- What technologies will be used.
- How the system works.
- What features each user role can access.

We will also include a short, honest development progress update.

**Important:** We have not confirmed whether the lecturer additionally requires a working prototype or live demonstration.

## 3. Agreed Presentation Structure

We agreed to keep the lecturer's original 11-slide structure.

1. **Title:** CineBook — Web-Based Movie Ticket Booking System.
2. **Outline:** Introduction, Literature Review, Methodology.
3. **Background and Motivation:** Why we selected CineBook.
4. **Problem Statement:** Problems that CineBook aims to solve.
5. **Objectives:** Main and specific project objectives.
6. **Scopes:** Included and excluded project features.
7. **Literature Review:** Compare three existing cinema systems.
8. **Technology Stack:** Laravel, PHP, MySQL, HTML, CSS, JavaScript, Bootstrap, Git and GitHub.
9. **Workflow / Process Flow:** Explain the customer booking process.
10. **Features by User Roles:** Customer, Admin and Super Admin.
11. **Thank You:** Closing slide.

## 4. Project Description

CineBook is a web-based movie ticket booking system.

Customers can:
- Register and log in.
- Browse and search movies.
- View movie details.
- View cinema branches and showtimes.
- Select available seats.
- Book movie tickets.
- Complete simulated payments.
- View booking history and digital receipts.

Admins can:
- Manage movies.
- Manage cinema branches.
- Manage halls and seats.
- Manage seat categories and prices.
- Manage showtimes.
- Manage bookings.

Super Admins can:
- Create Admin accounts.
- View Admin accounts.
- Edit Admin accounts.
- Deactivate Admin accounts.

## 5. Technology Stack

| Technology | Purpose |
|---|---|
| Laravel | Backend framework |
| PHP | Backend programming language |
| MySQL | Database |
| HTML | Web page structure |
| CSS | Styling |
| Bootstrap | Responsive design |
| JavaScript | Interactive functionality |
| Git & GitHub | Version control |

## 6. Literature Review

Three existing systems were selected for comparison:

1. Legend Cinema — https://www.legend.com.kh/
2. Sabay Cinema — https://play.google.com/store/apps/details?id=kh.com.sabaycinema
3. Cambo Cinema — https://play.google.com/store/apps/details?id=com.mediaload.cinema.app

Compare their:
- System descriptions.
- Technologies or platforms, where publicly documented.
- Strengths.
- Weaknesses or limitations.

Do not invent technical details or claim that a feature is missing without evidence.

## 7. Customer Workflow

The proposed workflow:

1. Customer Login / Register.
2. Browse Movies.
3. Select Cinema and Showtime.
4. Select Available Seats.
5. Calculate Ticket Price.
6. Complete Simulated Payment.
7. Receive Booking Confirmation.
8. View Digital Booking Receipt.

If simulated payment fails, the booking must not be confirmed.

## 8. Actual Development Progress

Based on the latest `DEVELOPMENT_PROGRESS.md`:

**Completed:**
- Project requirements and planning.
- Three user roles and permissions.
- Nine-table database design.
- ERD creation and review.
- Ticket pricing decisions.
- Booking and seat availability rules.
- Laravel 13.47.0 installation.
- MySQL 8.0.46 setup.
- Laravel connection to the CineBook database.
- Environment configuration and verification.

**Current Stage:**
- Database migrations — ready to start coding.

**Next Development Task:**
- Review and edit the existing `users` migration.
- Add `role` and `status` fields.
- Create the remaining eight migrations in the approved order.
- Run migrations and verify all nine database tables.

**Not yet completed:**
- Authentication.
- Movie management.
- Cinema management.
- Hall and seat management.
- Showtime management.
- Ticket booking.
- Admin dashboard.
- Complete application testing.

## 9. Presentation Rules We Agreed On

- Keep the lecturer's original 11-slide structure.
- Use simple, professional English.
- Avoid putting too much text on each slide.
- Use diagrams, tables and relevant images.
- Correct spelling mistakes in the template (`Moltivation` -> `Motivation`, `Technogy` -> `Technology`).
- Replace the old footer "Chapter I: Basic PHP" with "Web and Cloud Technology 2".
- Use actual CineBook project information.
- Do not claim unfinished features are completed.
- Keep the presentation consistent with GitHub documentation.
- Prepare PowerPoint and PDF versions if required.

## 10. Next Steps

We will work one step at a time:

1. Confirm whether the lecturer gave additional verbal instructions.
2. Finalize Slide 1.
3. Prepare Slide 2.
4. Complete Slides 3–6 (Introduction).
5. Complete Slide 7 (Literature Review).
6. Complete Slides 8–10 (Methodology).
7. Complete Slide 11.
8. Review the entire presentation.
9. Prepare the final submission files.

**Current stopping point:** Agreed on the proposed 11-slide presentation structure. Have not started preparing the final slide content yet.

**Next action:** Confirm whether the lecturer gave additional verbal instructions. If not, begin preparing Slide 1.
