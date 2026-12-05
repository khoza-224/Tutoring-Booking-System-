# Tutoring Booking & Student Management System

A web-based system for booking tutoring sessions in Mathematics and Data Science. Students can register and book sessions, while administrators manage students, tutors and bookings.

Built as a coursework project (HPXS302) for my Systems Development studies at Boston City Campus.

## Features

- Student registration and login
- Booking of tutoring sessions for Mathematics and Data Science
- Student and tutor management
- Role-based access control (separate access for students and administrators)
- Password hashing for secure storage of passwords
- Protection against SQL injection and cross-site scripting (XSS)
- Client-side form validation with JavaScript
- Database designed and normal to Third Normal Form (3NF)

## Technologies Used

- PHP
- MySQL
- HTML5, CSS3 and JavaScript
- VS Code and XAMPP/AMPPS (local development)

## How to Run Locally

1. Install XAMPP (or AMPPS) and start **Apache** and **MySQL**.
2. Copy this project folder into the `htdocs` (or `www`) folder.
3. Open `http://localhost/phpmyadmin` and create a new database named `tutoring_system`.
4. Click **Import**, choose the `.sql` file from this project, and click **Go**.
5. Find the database connection example file `[tutoring]`, make a copy, rename the copy to the real file name, and enter your own MySQL username and password.
6. Open `http://localhost/tutoring/login.html` in your browser.

## Screenshots

![Registration page](screenshots/register.png)
![Booking page](screenshots/booking.png)
![Admin dashboard](screenshots/admin.png)

## Author

**Sanele Khoza**
Systems Development student, Boston City Campus
GitHub: https://github.com/khoza-224