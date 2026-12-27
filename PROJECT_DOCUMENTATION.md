# CampusConnect – Project Documentation

Course: Web Technology (24M15CA212) | Program: MCA, 3rd Semester | Minor Group Project

Members: Ujval Verma (992510170012), Utkarsh Jaiswal (992510170018), Kartik Kumar (992510170028), Md. Fahad (992510170029)

## 1. Abstract
CampusConnect is a web application that keeps college events, student registrations and feedback in one MySQL database. Students browse events, register, cancel and give feedback. Administrators manage events, categories, students, registrations and feedback through a protected panel. It is built with HTML5, CSS3, JavaScript, PHP and MySQL on XAMPP.

## 2. Introduction
Events such as seminars, workshops, cultural programmes and sports meets are an important part of college life. Their information and registrations are usually handled manually. CampusConnect provides one platform for this work.

## 3. Objectives
1. Keep all event information in one place.
2. Provide student registration and login.
3. Let students search events, view details and register.
4. Let the administrator manage events and categories.
5. Track registrations for every event.
6. Collect and review feedback.
7. Store data securely with validation and a protected admin panel.

## 4. Problem Statement
Event details are spread across notice boards and messaging groups, registrations are on paper, counting participants is hard, feedback is irregular and records are scattered. A central web system removes these problems.

## 5. Existing System
Manual notices, group messages, paper registration lists and verbal feedback. It is slow, error-prone and hard to search or update.

## 6. Proposed System
A database-driven web application with separate student and administrator panels, automatic duplicate and capacity checks, deadline checks and a feedback system.

## 7. Methodology
Client-server architecture with ordinary form submission and page reload (no AJAX). Phases: requirements analysis, system design, database design, implementation, testing, deployment on XAMPP.

## 8. System Requirements
Hardware: any computer with 2 GB RAM or more, 1 GB free disk space, a modern web browser.
Software: Windows, Linux or macOS; XAMPP with PHP 8 or newer, Apache, MySQL or MariaDB; phpMyAdmin; Visual Studio Code. No internet is needed to run the application.

## 9. Technologies
- HTML5: page structure, forms, tables.
- CSS3: design system with variables, flexbox, grid and media queries for responsive layout.
- JavaScript: DOM manipulation, event handling, form validation, arrays, objects, loops with break and continue, functions, string processing, Date object, window.confirm, cookies.
- PHP (MySQLi, prepared statements): sessions, cookies, authentication, validation, file upload, CSRF tokens.
- MySQL: relational storage with keys and constraints.

## 10. System Architecture
Browser (HTML, CSS, JavaScript) sends a form request to Apache. PHP checks the session, validates input, queries MySQL with prepared statements, then returns a new HTML page. Write operations use POST, then redirect to a result page (Post/Redirect/Get).

Reusable parts: `config/database.php`, `includes/functions.php` (helpers, CSRF, flash messages, icons, event card, image upload), `includes/auth.php` (access guards), header, footer, navbar and sidebars.

## 11. Database Design
Database `campusconnect_db`, InnoDB, utf8mb4.

| Table | Main columns |
|---|---|
| students | id, full_name, roll_number (unique), email (unique), phone, department, semester, password (hash), status, created_at, updated_at |
| admins | id, name, email (unique), password (hash), created_at, updated_at |
| categories | id, name (unique), description, created_at, updated_at |
| events | id, category_id (FK), title, description, event_date, start_time, end_time, venue, max_participants, registration_deadline, image, status, is_featured, created_at, updated_at |
| registrations | id, student_id (FK), event_id (FK), registered_at; UNIQUE(student_id, event_id) |
| feedback | id, student_id (FK), event_id (FK), rating 1-5, comments, created_at; UNIQUE(student_id, event_id) |

## 12. Relationships
- One category has many events (`ON DELETE RESTRICT`, so a category with events cannot be deleted).
- One student has many registrations and many feedback entries (`ON DELETE CASCADE`).
- One event has many registrations and many feedback entries (`ON DELETE CASCADE`). Before an event is deleted, the admin is warned how many registrations will be removed, and the result message reports it.

## 13. Modules
1. Public website: home, about, contact, events with search and filters, event details.
2. Student management: registration, login, logout, dashboard, profile, edit profile, change password, sessions, cookie.
3. Admin management: login, dashboard, events CRUD with image upload, categories CRUD, students list, details and activate or deactivate.
4. Registration and feedback: register, duplicate prevention, deadline and past-event checks, capacity check, cancel, history, feedback, registration report, feedback view.

## 14. Four-Member Contribution

| Member | Module | Files |
|---|---|---|
| Ujval Verma (992510170012) | Frontend and Public Website | index.php, about.php, contact.php, events.php, event-details.php, includes/header.php, footer.php, navbar.php, assets/css/style.css, assets/images/ |
| Utkarsh Jaiswal (992510170018) | Student Management and Authentication | auth/register.php, login.php, logout.php; student/dashboard.php, profile.php, edit-profile.php, change-password.php; includes/auth.php, student-sidebar.php; assets/css/auth.css, student.css |
| Kartik Kumar (992510170028) | Admin and Event Management | auth/admin-login.php; admin/dashboard.php, events.php, add-event.php, edit-event.php, delete-event.php, categories.php, students.php; includes/event-form.php, admin-sidebar.php; assets/css/admin.css; uploads/ |
| Md. Fahad (992510170029) | Event Registration and Feedback | student/register-event.php, cancel-registration.php, my-registrations.php, feedback.php; admin/registrations.php, feedback.php |

Shared: config/database.php, includes/functions.php, includes/flash-message.php, assets/js/script.js, database.sql, documentation.

## 15. Functional Requirements
- Visitors can view home, about, contact, events and event details.
- Students can register, log in, edit profile, change password, register for and cancel events, and submit feedback.
- Administrators can log in, manage events, categories and students, view registrations by event and read feedback.
- The system blocks duplicate registrations, registrations after the deadline, registrations for past events, registrations beyond capacity and duplicate feedback.

## 16. Non-Functional Requirements
- Security: password_hash and password_verify, prepared statements, htmlspecialchars output, CSRF tokens, session ID regeneration at login, role-based access guards, image validation (extension, MIME type, size, random file name), PHP execution blocked in uploads.
- Usability: consistent responsive design for desktop, tablet and mobile.
- Reliability: database constraints and transactions for registration; raw database errors are never shown to users.
- Maintainability: simple folder structure and reusable includes.
- Portability: runs on any XAMPP setup without internet.

## 17. Testing

Honest status: the development environment used to generate this project did not have PHP or MySQL installed, so the application could not be executed there. Only the following checks were performed: JavaScript syntax check with Node.js, bracket and string balance scan of every PHP file, and manual review of every SQL statement and link. The test cases below must be run by the team on XAMPP before the demonstration; write the result in the last column.

| No. | Test | Steps | Expected Result | Result |
|---|---|---|---|---|
| 1 | Database import | Import database.sql in phpMyAdmin | 6 tables, 12 events, 6 categories, 1 admin, 3 students | |
| 2 | Home page | Open /campusconnect/ | Featured and upcoming events, categories, statistics shown | |
| 3 | Student registration | Fill valid form | Redirect to login with success message | |
| 4 | Duplicate account | Register again with same email or roll number | Error message, no new row | |
| 5 | Validation | Weak password, bad phone, bad email | Browser and server errors shown | |
| 6 | Student login | aarav@example.com / Student@123 | Student dashboard opens | |
| 7 | Wrong login | Wrong password | Error message | |
| 8 | Remember email | Tick remember, logout, open login | Email pre-filled | |
| 9 | Admin login | admin@campusconnect.local / Admin@123 | Admin dashboard opens | |
| 10 | Logout | Click Logout | Redirect to home, panels inaccessible | |
| 11 | Session protection | Open /student/dashboard.php and /admin/dashboard.php logged out | Redirect to login | |
| 12 | Role separation | Student opens /admin/dashboard.php | Redirect to admin login | |
| 13 | Event search | Search "hackathon", choose category | Matching events only | |
| 14 | Register for event | Student clicks Register on an open event | Appears in My Registrations | |
| 15 | Duplicate registration | Register again for same event | Error message | |
| 16 | Capacity | Register a 4th student for Open Mic Evening (3 seats, 3 taken) | Shown as Full, registration refused | |
| 17 | Deadline and past event | Open past event or event with passed deadline | Register button disabled | |
| 18 | Cancel registration | Cancel from My Registrations and confirm | Row removed, seat freed | |
| 19 | Feedback | Open Feedback as aarav, Priya or any student with past registrations | Only past registered events listed; one submission per event | |
| 20 | Duplicate feedback | Submit again for same event | Event no longer listed | |
| 21 | Add event | Admin adds event with image | Event appears on public list | |
| 22 | Image validation | Upload .php or renamed text file | Rejected with message | |
| 23 | Edit event | Change venue and seats | Saved; seats below current registrations rejected | |
| 24 | Delete event | Delete event with registrations | Confirmation shows count; event and registrations removed | |
| 25 | Categories | Add, edit, delete empty category; delete category with events | Empty one works; one with events is refused | |
| 26 | Student management | Deactivate a student then try login | Login refused; reactivate restores access | |
| 27 | Registrations report | Filter by event | Only that event's registrations shown | |
| 28 | Admin feedback | Open Feedback | All feedback and average rating shown | |
| 29 | Change password | Change student password, login with new one | Works; old password fails | |
| 30 | Responsive | Resize browser to 400 px wide | Menu collapses, cards stack, sidebar toggles | |

## 18. Installation
See README.md for the step-by-step XAMPP installation and default credentials.

## 19. Expected Outcomes
A working event management system with separate student and admin panels, validated and secure data handling, organised registration records and collected feedback.

## 20. Limitations
- No email or SMS notifications.
- No password reset by email; the administrator must help students who forget passwords.
- Contact page shows details and an email link; messages are not stored.
- Only one administrator account is provided by default and there is no screen to add more.
- No QR code attendance or certificates.

## 21. Future Scope
Email notifications, password reset, attendance marking, certificate generation, multiple admin roles, downloadable reports, and a mobile application.

## 22. Conclusion
CampusConnect replaces scattered manual event handling with one organised, database-driven web system, built only with the technologies in the Web Technology syllabus.
