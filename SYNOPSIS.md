# PROJECT SYNOPSIS

## CampusConnect – College Event & Student Activity Management System

**Programme:** Master of Computer Applications (MCA)  
**Course:** Web Technology (24M15CA212)  
**Project Type:** Minor Project  
**Prepared by:** Utkarsh Jaiswal  
**Institution:** Jaypee Institute of Information Technology, Noida

---

## 1. Introduction

CampusConnect is a web-based application designed to manage college events and student activities through a central platform. Students can create accounts, log in, browse upcoming events, view event details, register for events, cancel registrations and submit feedback. Administrators can manage event information, categories, student accounts, registrations and feedback through a protected administration panel.

The system aims to make college event information easier to access and event administration easier to maintain.

## 2. Objectives

The main objectives of CampusConnect are:

1. To maintain college event information in one central location.
2. To provide student registration and authentication.
3. To help students discover events and view event details.
4. To enable online event registration and cancellation.
5. To allow administrators to create, update and delete events and categories.
6. To maintain organised event registration records.
7. To collect student feedback and make it available to administrators.
8. To store application data in a MySQL database with validation and access control.

## 3. Problem Statement

College event information is often shared through notice boards, messaging groups and verbal announcements. Registration may be handled through paper forms or separate lists. These methods can lead to duplicate entries, difficulty tracking participant capacity, scattered records and inconsistent feedback collection.

A centralised web-based system is required to organise event information, simplify student registration and maintain event-related records.

## 4. Proposed System

CampusConnect provides a web application with public, student and administrator functionality.

The public section allows visitors to browse and search for events. The student section provides account management, event registration, cancellation and feedback. The administrator section provides tools to manage events, categories, student accounts, registrations and feedback.

The application uses PHP for server-side processing and MySQL for persistent data storage.

## 5. Proposed Methodology

CampusConnect follows a client-server architecture.

- **Frontend:** HTML5, CSS3 and JavaScript.
- **Backend:** PHP 8+.
- **Database:** MySQL or MariaDB.
- **Local environment:** XAMPP with Apache and MySQL.

Standard HTML form submissions are used to send requests to the server. PHP handles authentication, input validation and application logic, while MySQL stores the application records.

The development process consists of:

1. Requirement analysis.
2. System and interface design.
3. Database design.
4. Implementation of functional modules.
5. Testing and validation.
6. Local deployment using XAMPP.

## 6. Functional Modules

The system is divided into six modules:

### M1 – Public Website & Event Discovery
- Home, About and Contact pages.
- Event listing and event details.
- Event search and category filtering.
- Featured and upcoming event display.

### M2 – Student Management & Authentication
- Student registration, login and logout.
- Session management and access protection.
- Student dashboard.
- Profile viewing and editing.
- Password change.

### M3 – Admin & Event Management
- Protected administrator login.
- Admin dashboard.
- Event creation, editing and deletion.
- Event image upload.
- Category management.
- Student listing and account activation/deactivation.

### M4 – Event Registration Management
- Student event registration.
- Duplicate registration prevention.
- Registration deadline checks.
- Past-event checks.
- Event capacity validation.
- Registration cancellation and history.

### M5 – Feedback & Reporting
- Student feedback and rating submission.
- Duplicate feedback prevention.
- Admin feedback review.
- Event-wise registration reports.

### M6 – Database, Security & Shared Components
- MySQL database and relationships.
- Database connection and reusable PHP functions.
- Password hashing and prepared statements.
- CSRF protection and session-based access checks.
- Shared layout components and common JavaScript.

## 7. Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Structure of web pages |
| CSS3 | Styling and responsive layouts |
| JavaScript | Client-side validation and interaction |
| PHP 8+ | Server-side application logic |
| MySQL / MariaDB | Relational database |
| MySQLi | Database connectivity and prepared statements |
| XAMPP | Local development server |
| phpMyAdmin | Database management |
| Visual Studio Code | Code editor |

## 8. Expected Outcomes

The expected outcome is a working web-based college event management system that provides:

1. Public access to event information.
2. Separate student and administrator panels.
3. Student account management.
4. Event creation and administration.
5. Online event registration and cancellation.
6. Organised registration records.
7. Student feedback collection and administrative review.
8. Database-backed storage with validation and access controls.

## 9. Conclusion

CampusConnect aims to replace scattered and manual college event processes with a centralised web application. It brings event discovery, student registration, event administration and feedback management together using HTML, CSS, JavaScript, PHP and MySQL.

---

**Prepared by:** Utkarsh Jaiswal  
**Master of Computer Applications (MCA)**  
**Jaypee Institute of Information Technology, Noida**
