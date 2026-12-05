-- CodeCrack database schema (clean install)
-- WARNING: this recreates all CodeCrack tables. Import it once on a fresh setup.

CREATE DATABASE IF NOT EXISTS codecrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE codecrack;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS password_resets, lesson_progress, enrollments, lessons, messages, courses, `user`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `user` (
  uid INT AUTO_INCREMENT PRIMARY KEY,
  uname VARCHAR(100) NOT NULL,
  uemail VARCHAR(150) NOT NULL UNIQUE,
  upwd VARCHAR(255) NOT NULL,                       -- password_hash() output, never plain text
  mob VARCHAR(15) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  level VARCHAR(30) NOT NULL,
  duration VARCHAR(30) NOT NULL,
  description VARCHAR(300) NOT NULL,
  overview TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE lessons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  position TINYINT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  minutes SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  uid INT NOT NULL,
  course_id INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_enroll (uid, course_id),
  FOREIGN KEY (uid) REFERENCES `user`(uid) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE lesson_progress (
  uid INT NOT NULL,
  lesson_id INT NOT NULL,
  completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (uid, lesson_id),
  FOREIGN KEY (uid) REFERENCES `user`(uid) ON DELETE CASCADE,
  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  uid INT NOT NULL,
  token_hash CHAR(64) NOT NULL,                     -- SHA-256 of the emailed token
  expires_at DATETIME NOT NULL,
  used TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_token (token_hash),
  FOREIGN KEY (uid) REFERENCES `user`(uid) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo admin account:  admin@codecrack.test  /  Admin@12345   (change it after first login)
INSERT INTO `user` (uname, uemail, upwd, mob, role) VALUES
('Site Admin', 'admin@codecrack.test', '$2y$10$uSikye3h.EuctEA2YO4jNej7HSvcfRx9VxtGdX9/iKeH1gzdTBSYK', '9000000000', 'admin');

INSERT INTO courses (title, level, duration, description, overview) VALUES
('HTML & CSS Foundations','Beginner','4 weeks','Build responsive, accessible pages from a blank file.','Start from an empty file and finish with a fully responsive, accessible multi-page website. You will learn semantic HTML, the CSS box model, Flexbox, Grid and mobile-first design, and you will publish your work online.'),
('JavaScript Essentials','Beginner','6 weeks','Variables, functions, the DOM and real browser projects.','Learn the language of the browser. You will practice variables, functions, arrays, objects, DOM events and fetch requests while building a to-do app, a quiz and a small weather widget.'),
('PHP & MySQL Web Development','Intermediate','8 weeks','Authentication, CRUD and secure database-driven sites.','Build a complete database-driven website the way professionals do: prepared statements, password hashing, sessions, CSRF protection, role-based access and a clean project structure.'),
('Python for Beginners','Beginner','5 weeks','Write scripts and small tools with clean, readable code.','Learn Python by automating real tasks. You will work with files, functions, modules and APIs, and finish with a command-line tool you can show in your portfolio.'),
('React Fundamentals','Intermediate','6 weeks','Components, state and routing for modern front ends.','Understand how modern interfaces are built. You will create reusable components, manage state and side effects, handle forms and routing, and consume a REST API.'),
('Git & GitHub Workflow','Beginner','2 weeks','Branches, pull requests and working in a team.','Learn the version control workflow used by every development team: commits, branches, merge conflicts, pull requests, code review and a professional GitHub profile.');

INSERT INTO lessons (course_id, position, title, minutes) VALUES
(1,1,'How the web works and your first page',30),
(1,2,'Semantic HTML and accessibility',40),
(1,3,'CSS selectors and the box model',45),
(1,4,'Flexbox and Grid layouts',60),
(1,5,'Responsive design and publishing',50),
(2,1,'Variables, types and operators',35),
(2,2,'Functions and control flow',45),
(2,3,'Arrays, objects and array methods',50),
(2,4,'The DOM and events',55),
(2,5,'Fetch API and a mini project',60),
(3,1,'PHP basics and project structure',40),
(3,2,'MySQL design and prepared statements',55),
(3,3,'Registration, login and sessions',60),
(3,4,'CRUD operations and validation',60),
(3,5,'Security: CSRF, XSS and roles',50),
(4,1,'Python syntax and data types',35),
(4,2,'Functions, modules and packages',40),
(4,3,'Working with files and JSON',45),
(4,4,'Calling APIs with requests',45),
(4,5,'Build a command-line tool',60),
(5,1,'Components and JSX',40),
(5,2,'Props, state and events',50),
(5,3,'Effects and data fetching',55),
(5,4,'Forms and routing',55),
(5,5,'Build and deploy a React app',60),
(6,1,'Git basics: commit and history',30),
(6,2,'Branching and merging',40),
(6,3,'Resolving merge conflicts',35),
(6,4,'Pull requests and code review',40),
(6,5,'Building a strong GitHub profile',30);
