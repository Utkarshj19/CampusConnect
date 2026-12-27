# CampusConnect – College Event & Student Activity Management System

MCA Minor Project | Web Technology (24M15CA212) | Stack: HTML5, CSS3, JavaScript, PHP 8+, MySQL (XAMPP)

## Team

| S. No. | Name | Roll Number |
|---|---|---|
| 1 | Ujval Verma | 992510170012 |
| 2 | Utkarsh Jaiswal | 992510170018 |
| 3 | Kartik Kumar | 992510170028 |
| 4 | Md. Fahad | 992510170029 |

## Run on XAMPP

1. Install XAMPP (PHP 8 or newer) and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `campusconnect` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`, click **Import**, choose `database.sql` and click **Go**. This creates `campusconnect_db` with tables and sample data.
4. Database settings are in `config/database.php` (default XAMPP: host `localhost`, user `root`, empty password). Change them only if yours differ.
5. Open `http://localhost/campusconnect/`.

If the folder name or location is different, the site still works because the base URL is detected automatically.

## Login Details

| Role | Login URL | Email | Password |
|---|---|---|---|
| Administrator | /auth/admin-login.php | admin@campusconnect.local | Admin@123 |
| Demo student | /auth/login.php | aarav@example.com | Student@123 |
| Demo student | /auth/login.php | priya@example.com | Student@123 |
| Demo student | /auth/login.php | rohan@example.com | Student@123 |

### Change the admin password

1. Create a file `hash.php` in the project folder containing: `<?php echo password_hash('YourNewPassword1', PASSWORD_DEFAULT);`
2. Open `http://localhost/campusconnect/hash.php`, copy the text shown, then delete `hash.php`.
3. In phpMyAdmin run: `UPDATE admins SET password = 'PASTE_HASH_HERE' WHERE id = 1;`

## Folder Overview

- Public pages: `index.php`, `about.php`, `contact.php`, `events.php`, `event-details.php`
- `auth/` login, registration, admin login, logout
- `student/` student panel
- `admin/` admin panel
- `includes/` reusable parts (header, footer, navbar, sidebars, auth guards, helpers, event form)
- `config/database.php` database connection
- `assets/` CSS, JavaScript, local images
- `uploads/` event images uploaded by admin (PHP execution blocked by `.htaccess`)

## Work Distribution

| Member | Module | Files |
|---|---|---|
| Ujval Verma | Frontend and Public Website | `index.php`, `about.php`, `contact.php`, `events.php`, `event-details.php`, `includes/header.php`, `includes/footer.php`, `includes/navbar.php`, `assets/css/style.css`, `assets/images/` |
| Utkarsh Jaiswal | Student Management and Authentication | `auth/register.php`, `auth/login.php`, `auth/logout.php`, `student/dashboard.php`, `student/profile.php`, `student/edit-profile.php`, `student/change-password.php`, `includes/auth.php`, `includes/student-sidebar.php`, `assets/css/auth.css`, `assets/css/student.css` |
| Kartik Kumar | Admin and Event Management | `auth/admin-login.php`, `admin/dashboard.php`, `admin/events.php`, `admin/add-event.php`, `admin/edit-event.php`, `admin/delete-event.php`, `admin/categories.php`, `admin/students.php`, `includes/event-form.php`, `includes/admin-sidebar.php`, `assets/css/admin.css`, `uploads/` |
| Md. Fahad | Event Registration and Feedback | `student/register-event.php`, `student/cancel-registration.php`, `student/my-registrations.php`, `student/feedback.php`, `admin/registrations.php`, `admin/feedback.php`, `database.sql` (registrations and feedback tables) |

Shared files: `config/database.php`, `includes/functions.php`, `includes/flash-message.php`, `assets/js/script.js`, `database.sql`.
