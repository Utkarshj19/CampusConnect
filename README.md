<div align="center">

# 🎓 CampusConnect

### College Event & Student Activity Management System

A web-based platform for discovering college events, managing registrations, and collecting student feedback.

**HTML5 · CSS3 · JavaScript · PHP · MySQL**

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

</div>

---

## 📖 Overview

CampusConnect is a database-driven web application designed to bring college events, student registrations, and feedback into one organised platform.

Students can create accounts, browse upcoming events, view event details, register for events, cancel registrations, and submit feedback after attending an event. Administrators can manage events, categories, student accounts, registrations, and feedback through a protected administration panel.

The application uses a client-server architecture with PHP and MySQL on the backend and HTML, CSS, and JavaScript on the frontend. It is designed to run locally using XAMPP.

## 🎯 Objectives

- Centralise college event information in one place.
- Provide student registration and secure login.
- Make event discovery and registration straightforward.
- Allow administrators to create, update, and manage events and categories.
- Track event registrations and participant capacity.
- Collect student feedback and make it available to administrators.
- Protect application data through validation, authentication, and database constraints.

## ✨ Features

### 🌐 Public Website
- Home, About, and Contact pages.
- Browse upcoming and featured events.
- Search and filter events.
- View individual event details, dates, venues, and registration information.

### 👨‍🎓 Student Portal
- Student account registration and login.
- Session-based authentication.
- Student dashboard.
- View and update profile information.
- Change password.
- Browse and register for available events.
- View registration history.
- Cancel eligible registrations.
- Submit feedback for eligible events.

### 🛠️ Admin Panel
- Protected administrator login.
- Dashboard with event and activity information.
- Create, edit, and delete events.
- Upload event images.
- Create, update, and manage event categories.
- View student records and student details.
- Activate or deactivate student accounts.
- View registrations by event.
- Review submitted feedback and ratings.

### 🧾 Registration Rules
The application includes checks intended to prevent:
- Duplicate registrations for the same event.
- Registrations after the registration deadline.
- Registrations for past events.
- Registrations after event capacity has been reached.
- Duplicate feedback submissions for the same event.

### 🔐 Security and Validation
- Password hashing and password verification.
- Prepared SQL statements using MySQLi.
- Server-side input validation.
- Output escaping to reduce cross-site scripting risk.
- CSRF token checks for protected form actions.
- Session-based access control and role checks.
- Image upload validation for file type and size.
- Randomized uploaded image filenames.
- Protection against PHP execution in the uploads directory.

---

## 🧩 Module-wise Work Distribution

The application is organised into functional modules. The module breakdown describes the system's implementation areas and does not assign modules to different people.

| Module | Name | Main responsibilities |
|---|---|---|
| **M1** | Public Website & Event Discovery | Home, About, Contact, event listing, search, filters, event details and public navigation |
| **M2** | Student Management & Authentication | Student registration, login, logout, dashboard, profile, profile editing, password change, sessions and access guards |
| **M3** | Admin & Event Management | Admin login, admin dashboard, event CRUD, image upload, category CRUD, student listing and account activation/deactivation |
| **M4** | Event Registration Management | Event registration, duplicate checks, deadline validation, past-event checks, capacity validation, cancellation and registration history |
| **M5** | Feedback & Reporting | Student feedback, rating validation, duplicate feedback prevention, admin feedback view and registration reports |
| **M6** | Database, Security & Shared Components | Database connection, schema and relationships, reusable helpers, CSRF protection, flash messages, shared layouts and common JavaScript |

### Module implementation areas

- **M1 – Public Website:** `index.php`, `about.php`, `contact.php`, `events.php`, `event-details.php`, shared header/footer/navigation and public styles.
- **M2 – Student Management:** `auth/register.php`, `auth/login.php`, `auth/logout.php`, `student/` pages, authentication guards and student styles.
- **M3 – Admin Management:** `auth/admin-login.php`, `admin/` pages, event form, admin sidebar, admin styles and event image uploads.
- **M4 – Registration:** student registration, cancellation and registration-history pages, together with the related database constraints.
- **M5 – Feedback & Reporting:** student feedback page, admin feedback page and admin registration report.
- **M6 – Shared System:** `config/database.php`, `includes/functions.php`, `includes/flash-message.php`, `assets/js/script.js` and `database.sql`.

---

## 🧰 Technology Stack

| Technology | Usage |
|---|---|
| HTML5 | Page structure, forms and tables |
| CSS3 | Responsive layouts, styling, Flexbox, Grid and media queries |
| JavaScript | DOM manipulation, event handling and client-side validation |
| PHP 8+ | Server-side logic, authentication, sessions, validation and file uploads |
| MySQL / MariaDB | Relational database and persistent storage |
| MySQLi | Database access and prepared statements |
| XAMPP | Local Apache and MySQL development environment |
| phpMyAdmin | Database import and administration |
| Visual Studio Code | Development environment |

---

## 🏗️ System Architecture

CampusConnect follows a traditional client-server architecture.

```text
┌──────────────────────────────────────┐
│              User Browser            │
│           HTML / CSS / JavaScript    │
└──────────────────┬───────────────────┘
                   │ HTTP Form Request
                   ▼
┌──────────────────────────────────────┐
│              Apache Server           │
│                                      │
│             PHP Application          │
│       Authentication & Validation   │
│          Business Logic              │
└──────────────────┬───────────────────┘
                   │ MySQLi Queries
                   ▼
┌──────────────────────────────────────┐
│             MySQL Database           │
│                                      │
│ Students · Admins · Events           │
│ Categories · Registrations           │
│ Feedback                             │
└──────────────────────────────────────┘
```

The application uses standard HTML form submissions. PHP processes requests, checks authentication and permissions, validates submitted data, interacts with MySQL, and returns the resulting page. Write operations use POST requests followed by redirects where appropriate.

---

## 🗃️ Database Design

The application uses the `campusconnect_db` database with InnoDB tables and `utf8mb4` character encoding.

| Table | Purpose |
|---|---|
| `students` | Student details, login credentials, account status and academic information |
| `admins` | Administrator account details |
| `categories` | Event categories |
| `events` | Event descriptions, dates, venue, capacity, deadlines, images and status |
| `registrations` | Student-to-event registration records |
| `feedback` | Student ratings and comments for events |

### Relationships and constraints

- One category can contain multiple events.
- One student can have multiple registrations and feedback records.
- One event can have multiple registrations and feedback records.
- A unique constraint prevents the same student from registering for the same event more than once.
- A unique constraint prevents duplicate feedback by the same student for the same event.
- Foreign keys maintain relationships between the tables.
- Category deletion is restricted when events are linked to that category.
- Related registrations and feedback are handled through configured cascading relationships when a student or event is deleted.

---

## 📂 Project Structure

```text
CampusConnect/
│
├── admin/
│   ├── dashboard.php
│   ├── events.php
│   ├── add-event.php
│   ├── edit-event.php
│   ├── delete-event.php
│   ├── categories.php
│   ├── students.php
│   ├── registrations.php
│   └── feedback.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── auth/
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   └── admin-login.php
│
├── config/
│   └── database.php
│
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── flash-message.php
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── student-sidebar.php
│   ├── admin-sidebar.php
│   └── event-form.php
│
├── student/
│   ├── dashboard.php
│   ├── profile.php
│   ├── edit-profile.php
│   ├── change-password.php
│   ├── register-event.php
│   ├── cancel-registration.php
│   ├── my-registrations.php
│   └── feedback.php
│
├── uploads/
│
├── index.php
├── about.php
├── contact.php
├── events.php
├── event-details.php
├── database.sql
└── README.md
```

*The tree shows the main application areas. Exact filenames may vary slightly with the version of the source code being used.*

---

## 🚀 Installation & Setup

### Prerequisites

- Windows, Linux, or macOS.
- XAMPP with PHP 8 or newer, Apache, and MySQL/MariaDB.
- A modern web browser.
- Visual Studio Code or another code editor (optional).

### 1. Install and start XAMPP

Install XAMPP and start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Copy the project

Copy the `campusconnect` project folder into the XAMPP web root:

```text
C:\xampp\htdocs\
```

### 3. Import the database

1. Open `http://localhost/phpmyadmin`.
2. Select **Import**.
3. Choose the project's `database.sql` file.
4. Click **Go** to import the database and sample records.

The SQL file creates the `campusconnect_db` database and its tables.

### 4. Check database configuration

Open:

```text
config/database.php
```

The default local XAMPP configuration uses:

- Host: `localhost`
- Username: `root`
- Password: empty (default XAMPP setup)

Change these values if your local MySQL configuration is different.

### 5. Open CampusConnect

Visit:

```text
http://localhost/campusconnect/
```

If you use a different project folder name, open the matching local URL.

---

## 🔑 Demo Login Details

The following credentials are included in the sample database for local demonstration.

| Role | Login email | Password |
|---|---|---|
| Administrator | `admin@campusconnect.local` | `Admin@123` |
| Demo student | `aarav@example.com` | `Student@123` |
| Demo student | `priya@example.com` | `Student@123` |
| Demo student | `rohan@example.com` | `Student@123` |

> **Security note:** These are demonstration credentials, not production credentials. Change the administrator password before using the application beyond a local demonstration. Do not reuse these passwords on other services.

### Changing the administrator password

1. Create a temporary PHP file in the project directory that generates a password hash using PHP's `password_hash()` function.
2. Open the file locally and copy the generated hash.
3. Update the administrator's password field in the `admins` table through phpMyAdmin.
4. Delete the temporary PHP file immediately after use.

---

## 🧪 Testing

The project documentation defines test cases for the following workflows:

- Database import and initial page loading.
- Student registration, duplicate-account prevention and login.
- Password validation and incorrect login handling.
- Session protection and role-based access.
- Event search and category filtering.
- Event registration, duplicate prevention and capacity checks.
- Registration deadline and past-event validation.
- Registration cancellation and history.
- Feedback submission and duplicate-feedback prevention.
- Admin event creation, editing and deletion.
- Image upload validation.
- Category management and student activation/deactivation.
- Registration reports and feedback review.
- Password changes and responsive layout checks.

**Testing status:** Run the application locally using XAMPP and record actual results before describing the system as fully tested. The test cases above are the verification checklist; they should not be interpreted as proof that every test has passed.

---

## ⚙️ Limitations

- Email and SMS notifications are not included.
- Password reset through email is not available.
- The Contact page displays contact information and an email link; it does not store submitted messages.
- The default setup provides one administrator account.
- QR-based attendance and certificate generation are not included.
- The application uses standard form submissions and page reloads rather than AJAX-based interactions.

## 🔮 Future Enhancements

- Email notifications for event registration and updates.
- Password reset functionality.
- QR-code-based attendance tracking.
- Automatic participation certificate generation.
- Multiple administrator roles and permissions.
- Downloadable event and registration reports.
- Mobile application integration.

---

## 👨‍💻 Project Information

**Developer:** Utkarsh Jaiswal  
**Program:** Master of Computer Applications (MCA)  
**Institution:** Jaypee Institute of Information Technology, Noida  
**Course:** Web Technology (24M15CA212)  
**Project:** CampusConnect – College Event & Student Activity Management System

---

## 📄 License

This project is licensed under the MIT License. See the [`LICENSE`](LICENSE) file for details.

<div align="center">

**CampusConnect — Bringing college events and student activities together.**

</div>
