# CodeCrack - Coding School Web Application

A full-stack learning platform built with **PHP 8** and **MySQL**. Learners can register, browse and search courses, enroll, complete lessons and track their progress. Administrators get a dashboard with platform statistics and contact messages.

Designed and developed by **Rana Yashkumar**.

<img width="2880" height="5710" alt="frontpage-full" src="https://github.com/user-attachments/assets/e746f6e2-da33-4253-bd7a-28defea6b403" />

🌐 *Website Link:* (http://localhost/codecrack/)

## Features

**For learners**
- Registration and login with hashed passwords
- Course catalog with search and level filter
- Course detail pages with lesson lists
- Enroll / unenroll, mark lessons complete, live progress bars
- Personal dashboard with learning statistics
- Profile page: update details and change password
- Password reset with one-time, expiring tokens

**For administrators**
- Role-based admin dashboard
- Enrollments per course, latest learners
- Contact message inbox (mark as read, delete)

**Quality and UX**
- Responsive layout, mobile menu, accessible markup (skip link, ARIA, focus states)
- Custom 404 page, SEO meta tags, favicon
- Friendly validation messages with form values kept on error

## Security

| Area | Implementation |
|------|----------------|
| SQL injection | Prepared statements for every query with user input |
| Passwords | `password_hash()` / `password_verify()`, automatic rehash |
| XSS | All output escaped with `htmlspecialchars` |
| CSRF | Token on every POST form, verified with `hash_equals` |
| Session fixation | `session_regenerate_id()` on login, HttpOnly + SameSite cookies |
| Brute force | Login lock after 5 failed attempts |
| User enumeration | Same message for unknown email or wrong password; same reset message for any email |
| Reset tokens | Random 256-bit token, only its SHA-256 hash is stored, expires in 30 minutes, single use |
| Authorization | Admin pages check the user role; progress updates check enrollment |
| Spam | Honeypot field on the contact form |

## Tech stack

PHP 8 (mysqli) - MySQL / MariaDB - HTML5 - CSS3 (custom, no framework) - vanilla JavaScript

## Setup (XAMPP / WAMP)

1. Copy this folder to `htdocs/codecrack`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin, choose **Import** and import `schema.sql`.
   (This recreates the CodeCrack tables, so use it on a fresh setup.)
4. Check the database settings at the top of `dbconfig.php`.
5. Visit http://localhost/codecrack/

### Demo admin account

| Email | Password |
|-------|----------|
| admin@codecrack.test | Admin@12345 |

Change this password from the profile page after your first login.

### Password reset in development

`DEMO_MODE` in `dbconfig.php` is `true`, so the reset link is shown on screen instead of being emailed. Set it to `false` on a real server with mail configured.

## Project structure

```
codecrack/
├── assets/            style.css, app.js
├── dbconfig.php       config, DB connection, helpers (CSRF, flash, auth)
├── header.php         shared layout top
├── footer.php         shared layout bottom
├── index.php          home
├── courses.php        catalog with search and filter
├── course.php         course details, lessons, progress
├── enroll.php / unenroll.php / progress.php
├── reg.php / reg_process.php
├── login.php / login_process.php / logout.php
├── forgotpass.php / resetpass.php
├── dashboard.php / profile.php
├── admin.php          admin dashboard
├── about.php / contact.php / 404.php
└── schema.sql         tables and sample data
```

## Possible next steps

- Email delivery with PHPMailer
- Lesson content (video / text) and quizzes
- Course management screens for admins
- Certificates on course completion
