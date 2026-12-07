# CodeCrack - PHP & MySQL Version

Full-stack PHP and MySQL conversion of CodeCrack, preserving all 14 courses, 70 lessons, quick-check quizzes, 10-question final exams (pass mark: 7 / 10), certificates, learner dashboard, profile management, contact form, and admin dashboard.

## Live Preview (Static Build)
https://codecrack-apk.netlify.app

## Run Locally (XAMPP / PHP + MySQL)
1. Copy the `CodeCrack-PHP` folder into your Apache document root (for example `htdocs/codecrack` in XAMPP).
2. Import `database/schema.sql` into MySQL (via phpMyAdmin or the MySQL CLI).
3. Update database connection settings if needed in `config/db.php` (or via `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables).
4. Run `config/seed.php` once (via CLI `php config/seed.php` or by opening `http://localhost/codecrack/config/seed.php` in your browser) to seed the courses, lessons, final exams, and demo admin account.
5. Open `http://localhost/codecrack/` in your browser.

## Demo Admin Account
| Email | Password |
|-------|----------|
| admin@codecrack.test | Admin@12345 |

## What Is Where
- `*.php` - server-rendered pages and POST handlers (`index.php`, `courses.php`, `course.php`, `lesson.php`, `exam.php`, `certificate.php`, `dashboard.php`, `profile.php`, `about.php`, `contact.php`, `login.php`, `reg.php`, `forgotpass.php`, `resetpass.php`, `admin.php`, `logout.php`, `404.php`)
- `config/db.php` - PDO database connection, session & flash helpers, CSRF protection, and auth guards
- `config/seed.php` - seeds all 14 courses, 70 lessons, 140 final exam questions, and the demo admin account
- `database/schema.sql` - relational MySQL schema (`users`, `courses`, `lessons`, `enrollments`, `progress`, `final_exams`, `exam_attempts`, `password_resets`, `contact_messages`)
- `includes/header.php` & `includes/footer.php` - shared navigation, flash banners, and footer
- `assets/style.css` & `assets/app.js` - styling, mobile menu toggle, password visibility toggle, quick-check quiz helper, and certificate PNG/print controls

## Certificates
A certificate unlocks after all lessons in a course are completed and the 10-question final exam is passed (`7 / 10` or higher, unlimited retakes). It can be downloaded as a PNG or printed/saved as PDF, with `AUTHOR` set to `Rana Yashkumar`.
