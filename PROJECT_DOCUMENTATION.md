# CampusConnect – Project Documentation

**Project Title:** CampusConnect – College Event & Student Activity Management System  
**Course:** Web Technology (24M15CA212)  
**Program:** MCA, 3rd Semester  
**Project Type:** Minor Project  
**Developer:** Utkarsh Jaiswal  
**Institution:** Jaypee Institute of Information Technology, Noida

---

## 1. Abstract

CampusConnect is a web application that manages college events, student registrations and feedback through a central MySQL database. Students can browse events, register, cancel registrations and submit feedback. Administrators can manage events, categories, student accounts, registrations and feedback through a protected administration panel.

The application is developed using HTML5, CSS3, JavaScript, PHP and MySQL, and is intended to run locally using XAMPP.

## 2. Introduction

Seminars, workshops, cultural programmes, technical events and sports activities are important parts of college life. In many cases, event announcements and registrations are handled through notice boards, messaging groups, paper forms or informal lists. This can make information difficult to track and update.

CampusConnect provides a central web-based system for publishing event information, handling student registrations and maintaining feedback records.

## 3. Objectives

1. Maintain college event information in one central platform.
2. Provide student registration and login.
3. Allow students to search for events, view details and register.
4. Allow administrators to manage events and categories.
5. Maintain registration records for each event.
6. Collect and review student feedback.
7. Store application data in MySQL with input validation and protected access.

## 4. Problem Statement

Event information is often distributed across multiple channels. Registrations may be collected through paper forms or informal lists, making it difficult to prevent duplicate entries, monitor participant capacity or maintain accurate records. Feedback may also be collected inconsistently.

A centralised web application can simplify event discovery, registration management and feedback collection.

## 5. Existing System

The traditional process may involve:

- Event announcements through notice boards and messaging groups.
- Manual or spreadsheet-based registration lists.
- Manual participant counting.
- Separate or irregular feedback collection.
- Records stored in multiple locations.

These processes can be time-consuming and difficult to maintain.

## 6. Proposed System

CampusConnect is a database-driven web application with separate public, student and administrator functionality.

The proposed system provides:

- Public event browsing and search.
- Student account registration and authentication.
- Event registration and cancellation.
- Duplicate, deadline and capacity checks.
- Administrator management of events, categories and student accounts.
- Feedback collection and review.
- Centralised relational data storage.

## 7. Methodology

CampusConnect follows a client-server architecture. The client side uses HTML5 and CSS3, with JavaScript for form validation, DOM manipulation and event handling. The server side uses PHP for application logic and MySQL for data storage.

The application uses standard HTML form submissions. A submitted form is processed by PHP, which validates the request, performs the required database operation and returns the resulting page.

Development phases:

1. Requirement analysis.
2. System and interface design.
3. Database design.
4. Application implementation.
5. Validation and testing.
6. Local deployment using XAMPP.

## 8. System Requirements

### Hardware

- A computer capable of running XAMPP.
- At least 2 GB RAM recommended.
- At least 1 GB free disk space.
- A modern web browser.

### Software

- Windows, Linux or macOS.
- XAMPP with PHP 8 or newer.
- Apache web server.
- MySQL or MariaDB.
- phpMyAdmin.
- Visual Studio Code or another code editor.

The application can run locally without an internet connection after the required software is installed.

## 9. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Page structure, forms and tables |
| CSS3 | Styling, responsive layout, Flexbox, Grid and media queries |
| JavaScript | DOM manipulation, event handling and client-side validation |
| PHP 8+ | Server-side logic, authentication, sessions, validation and file uploads |
| MySQL / MariaDB | Relational data storage |
| MySQLi | Database connectivity and prepared statements |
| XAMPP | Local Apache and MySQL environment |
| phpMyAdmin | Database administration |
| Visual Studio Code | Code editing and development |

## 10. System Architecture

The application follows this request flow:

1. A user interacts with the application through a web browser.
2. HTML forms send requests to the Apache server.
3. PHP checks authentication and access permissions.
4. PHP validates submitted data.
5. MySQLi executes database queries using prepared statements.
6. The server returns the resulting HTML page.

```text
┌─────────────────────────────┐
│        User Browser         │
│    HTML / CSS / JavaScript  │
└──────────────┬──────────────┘
               │ HTTP Request
               ▼
┌─────────────────────────────┐
│        Apache Server        │
│                             │
│       PHP Application       │
│ Authentication & Validation│
│       Business Logic       │
└──────────────┬──────────────┘
               │ MySQLi
               ▼
┌─────────────────────────────┐
│        MySQL Database       │
│                             │
│ Students · Admins · Events  │
│ Categories · Registrations │
│          Feedback           │
└─────────────────────────────┘
```

Reusable application components include:

- `config/database.php` – database connection.
- `includes/functions.php` – common helpers, CSRF utilities, flash messages, icons, event-card rendering and image-upload helpers.
- `includes/auth.php` – authentication and access-control helpers.
- Shared header, footer, navigation and role-specific sidebars.

Write operations use POST requests and redirect to a result page where appropriate (Post/Redirect/Get).

## 11. Database Design

Database name: `campusconnect_db`  
Storage engine: InnoDB  
Character encoding: `utf8mb4`

| Table | Main fields and purpose |
|---|---|
| `students` | `id`, `full_name`, `roll_number`, `email`, `phone`, `department`, `semester`, password hash, status and timestamps |
| `admins` | `id`, `name`, `email`, password hash and timestamps |
| `categories` | `id`, `name`, `description` and timestamps |
| `events` | `id`, `category_id`, `title`, `description`, event date, start/end time, venue, maximum participants, registration deadline, image, status and featured flag |
| `registrations` | `id`, `student_id`, `event_id`, registration timestamp |
| `feedback` | `id`, `student_id`, `event_id`, rating, comments and creation timestamp |

### Database constraints

- Student roll numbers and email addresses are unique.
- Administrator email addresses are unique.
- Category names are unique.
- A registration has a unique `(student_id, event_id)` combination.
- Feedback has a unique `(student_id, event_id)` combination.
- Foreign keys maintain relationships between students, events, categories, registrations and feedback.

## 12. Entity Relationships

- One category can contain multiple events.
- One student can have multiple registrations.
- One event can have multiple registrations.
- One student can submit feedback for eligible events.
- One event can receive feedback from multiple students.
- A category with linked events cannot be deleted because category deletion is restricted.
- Related registration and feedback records use the configured cascading rules when a student or event is deleted.

## 13. Functional Modules

The system is divided into six functional modules.

### M1 – Public Website & Event Discovery

**Purpose:** Provide public access to college event information.

**Functions:**
- Home page.
- About and Contact pages.
- Event listing.
- Event search and category filters.
- Event details page.
- Featured and upcoming event display.
- Shared public navigation and layout.

**Main implementation areas:** `index.php`, `about.php`, `contact.php`, `events.php`, `event-details.php`, shared header, footer, navbar and public CSS.

### M2 – Student Management & Authentication

**Purpose:** Manage student accounts and secure access to student functionality.

**Functions:**
- Student registration.
- Student login and logout.
- Session management.
- Student dashboard.
- Profile viewing and editing.
- Password change.
- Authentication and role-based access checks.
- Remember-email functionality through cookies, where enabled.

**Main implementation areas:** `auth/register.php`, `auth/login.php`, `auth/logout.php`, `student/dashboard.php`, `student/profile.php`, `student/edit-profile.php`, `student/change-password.php`, authentication helpers and student styles.

### M3 – Admin & Event Management

**Purpose:** Provide administrators with tools to manage application content and student accounts.

**Functions:**
- Administrator login.
- Admin dashboard.
- Create, read, update and delete events.
- Event image upload and validation.
- Create, update and delete categories.
- View student records and details.
- Activate or deactivate student accounts.

**Main implementation areas:** `auth/admin-login.php`, admin dashboard and management pages, event form, admin sidebar, admin CSS and upload directory.

### M4 – Event Registration Management

**Purpose:** Handle student registrations and enforce event registration rules.

**Functions:**
- Register for an event.
- Prevent duplicate registrations.
- Check registration deadlines.
- Prevent registration for past events.
- Check available participant capacity.
- Cancel eligible registrations.
- View registration history.

**Main implementation areas:** student registration, cancellation and registration-history pages, together with related database constraints and validation logic.

### M5 – Feedback & Reporting

**Purpose:** Collect student feedback and provide administrators with event activity information.

**Functions:**
- Submit event ratings and comments.
- Restrict feedback to eligible event registrations.
- Prevent duplicate feedback for the same event.
- View feedback in the admin panel.
- View registrations filtered by event.

**Main implementation areas:** student feedback page, admin feedback page and admin registration report.

### M6 – Database, Security & Shared Components

**Purpose:** Provide common infrastructure used by the other modules.

**Functions:**
- Database connection and configuration.
- Relational database schema and constraints.
- Reusable PHP functions.
- CSRF token generation and validation.
- Flash messages.
- Shared headers, footers, navigation and sidebars.
- Common JavaScript functionality.
- Secure database access and output handling.

**Main implementation areas:** `config/database.php`, `includes/functions.php`, `includes/flash-message.php`, shared layout files, `assets/js/script.js` and `database.sql`.

## 14. Module-wise Work Distribution

The following table describes the functional distribution of the application. It is a module-based breakdown, not a person-wise assignment table.

| Module | Work area | Deliverables |
|---|---|---|
| M1 | Public Website & Event Discovery | Public pages, event listing, search, filters and event details |
| M2 | Student Management & Authentication | Registration, login, dashboard, profile, password and sessions |
| M3 | Admin & Event Management | Admin panel, event CRUD, categories and student account management |
| M4 | Event Registration Management | Registration, cancellation, capacity, deadline and duplicate checks |
| M5 | Feedback & Reporting | Feedback submission, rating validation, admin feedback and registration reports |
| M6 | Database, Security & Shared Components | Database schema, connection, reusable helpers, CSRF, flash messages and shared scripts |

## 15. Functional Requirements

- Visitors can access public pages and browse event details.
- Students can create accounts and authenticate.
- Students can edit profile details and change passwords.
- Students can register for and cancel eligible events.
- Students can view their registration history.
- Eligible students can submit event feedback.
- Administrators can authenticate through a protected login.
- Administrators can manage events, categories and student accounts.
- Administrators can view registrations and feedback.
- The system checks duplicate registrations, registration deadlines, past events and event capacity.
- The system prevents duplicate feedback for the same student and event.

## 16. Non-Functional Requirements

### Security
- Passwords are stored using password hashing.
- Password verification uses PHP password verification functions.
- Prepared statements are used for database queries.
- Output is escaped before display.
- CSRF tokens protect relevant form actions.
- Session identifiers are regenerated at login.
- Role-based access guards protect student and admin pages.
- Uploaded images are validated by extension, MIME type and size.
- Uploaded filenames are randomized.
- PHP execution is blocked in the uploads directory.

### Usability
- Consistent interface across public, student and admin sections.
- Responsive layouts for desktop, tablet and mobile.
- Clear feedback messages for user actions.

### Reliability
- Database constraints protect record relationships.
- Registration operations use appropriate database safeguards.
- Raw database errors are not displayed to end users.

### Maintainability
- Organised folder structure.
- Reusable includes and helper functions.
- Separate application, configuration, asset and database files.

### Portability
- Runs on a local XAMPP installation.
- Does not require an external hosted backend for local operation.

## 17. Testing Plan

The following test cases should be executed on a local XAMPP setup. Record the actual result after running each test.

| No. | Test case | Steps | Expected result | Actual result |
|---:|---|---|---|---|
| 1 | Database import | Import `database.sql` in phpMyAdmin | Database and tables are created | Pending |
| 2 | Home page | Open `/campusconnect/` | Home page and event content load | Pending |
| 3 | Student registration | Submit valid registration details | Account is created and success message appears | Pending |
| 4 | Duplicate account | Register with an existing email or roll number | Duplicate account is rejected | Pending |
| 5 | Input validation | Submit invalid email, phone or weak password | Invalid input is rejected | Pending |
| 6 | Student login | Log in with valid demo credentials | Student dashboard opens | Pending |
| 7 | Incorrect login | Submit an incorrect password | Login is rejected with an error message | Pending |
| 8 | Logout | Log out from student panel | Session ends and protected pages are inaccessible | Pending |
| 9 | Admin login | Log in with valid admin credentials | Admin dashboard opens | Pending |
| 10 | Session protection | Open a protected page while logged out | User is redirected to the appropriate login page | Pending |
| 11 | Role separation | Student attempts to open an admin page | Access is denied or redirected | Pending |
| 12 | Event search | Search by event title and category | Matching events are displayed | Pending |
| 13 | Event registration | Register for an available event | Registration appears in student history | Pending |
| 14 | Duplicate registration | Register again for the same event | Duplicate registration is rejected | Pending |
| 15 | Capacity validation | Attempt registration after event reaches capacity | Registration is refused | Pending |
| 16 | Deadline validation | Attempt registration after deadline | Registration is refused | Pending |
| 17 | Past event validation | Attempt registration for a past event | Registration is refused | Pending |
| 18 | Cancellation | Cancel an eligible registration | Registration is removed and capacity is updated | Pending |
| 19 | Feedback | Submit feedback for an eligible event | Feedback is stored | Pending |
| 20 | Duplicate feedback | Submit feedback again for the same event | Duplicate feedback is rejected | Pending |
| 21 | Add event | Admin creates an event | Event appears in the event listing | Pending |
| 22 | Image validation | Upload an invalid or disallowed file | Upload is rejected | Pending |
| 23 | Edit event | Admin updates event details | Updated details are saved | Pending |
| 24 | Delete event | Admin deletes an event | Confirmation is shown and configured related records are handled | Pending |
| 25 | Category management | Add, edit and delete categories | Category operations follow relationship constraints | Pending |
| 26 | Student management | Deactivate a student and attempt login | Deactivated account cannot log in | Pending |
| 27 | Registration report | Filter registrations by event | Only matching registrations are shown | Pending |
| 28 | Admin feedback | Open admin feedback page | Feedback and ratings are displayed | Pending |
| 29 | Password change | Change password and log in again | New password works; old password fails | Pending |
| 30 | Responsive layout | Resize browser to mobile width | Layout remains usable on narrow screens | Pending |

**Testing status:** This table is a test plan, not a claim that all tests have passed. Execute the tests in XAMPP and replace `Pending` with the actual result.

## 18. Installation

1. Install XAMPP with PHP 8 or newer.
2. Start Apache and MySQL.
3. Copy the project folder into `C:\xampp\htdocs\`.
4. Import `database.sql` using phpMyAdmin.
5. Check the database credentials in `config/database.php`.
6. Open `http://localhost/campusconnect/`.

Refer to `README.md` for the detailed setup instructions and local demonstration credentials.

## 19. Expected Outcomes

- A web-based college event management application.
- Separate public, student and administrator interfaces.
- Centralised event and category management.
- Online event registration and cancellation.
- Organised registration history.
- Student feedback collection and administrative review.
- Relational storage with validation and access controls.

## 20. Limitations

- Email and SMS notifications are not included.
- Password reset through email is not available.
- Contact messages are not stored in the database.
- The default setup provides one administrator account.
- QR-code attendance and certificate generation are not included.
- The application uses standard form submissions and page reloads.

## 21. Future Scope

- Email notifications for event updates and registration confirmations.
- Password reset functionality.
- QR-code attendance tracking.
- Automatic certificate generation.
- Multiple administrator roles.
- Downloadable event and registration reports.
- Mobile application integration.

## 22. Conclusion

CampusConnect provides a centralised web-based approach to college event discovery, student registration, event administration and feedback management. By combining PHP, MySQL, HTML, CSS and JavaScript, the application brings these activities into one organised system that can be operated locally using XAMPP.

---

**Prepared by:** Utkarsh Jaiswal  
**Programme:** Master of Computer Applications (MCA)  
**Institution:** Jaypee Institute of Information Technology, Noida
