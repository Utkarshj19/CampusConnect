DROP DATABASE IF EXISTS campusconnect_db;
CREATE DATABASE campusconnect_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusconnect_db;

CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    roll_number VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(10) NOT NULL,
    department VARCHAR(50) NOT NULL,
    semester TINYINT UNSIGNED NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE,
    description VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    max_participants INT UNSIGNED NOT NULL,
    registration_deadline DATE NOT NULL,
    image VARCHAR(100) NOT NULL DEFAULT '',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_event_date (event_date),
    INDEX idx_event_status (status),
    CONSTRAINT fk_event_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE registrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    event_id INT UNSIGNED NOT NULL,
    registered_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_student_event (student_id, event_id),
    INDEX idx_reg_event (event_id),
    CONSTRAINT fk_reg_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_reg_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE feedback (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    event_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comments VARCHAR(500) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_feedback (student_id, event_id),
    INDEX idx_fb_event (event_id),
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_fb_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_fb_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO admins (name, email, password) VALUES ('System Administrator', 'admin@campusconnect.local', '$2y$12$Nesu17r/q49OZTk7IGHUvuO5mspXufcl9LKorBEsaW6OuL2rErPp6');

INSERT INTO categories (name, description) VALUES
('Technical', 'Hackathons, coding contests and technology events'),
('Cultural', 'Music, dance, drama and art programmes'),
('Sports', 'Tournaments and athletic meets'),
('Workshop', 'Hands-on skill building sessions'),
('Seminar', 'Expert talks and knowledge sessions'),
('Career', 'Placement preparation and career guidance');

INSERT INTO students (full_name, roll_number, email, phone, department, semester, password) VALUES
('Aarav Sharma', '992510170101', 'aarav@example.com', '9876543210', 'MCA', 3, '$2y$12$ezdztswtQWkhDiw79DHyle/pb4dSTQBF4MnFSTgtmB1bPmttjx4FW'),
('Priya Singh', '992510170102', 'priya@example.com', '9876543211', 'MCA', 3, '$2y$12$ezdztswtQWkhDiw79DHyle/pb4dSTQBF4MnFSTgtmB1bPmttjx4FW'),
('Rohan Gupta', '992510170103', 'rohan@example.com', '9876543212', 'B.Tech CSE', 5, '$2y$12$ezdztswtQWkhDiw79DHyle/pb4dSTQBF4MnFSTgtmB1bPmttjx4FW');

INSERT INTO events (category_id, title, description, event_date, start_time, end_time, venue, max_participants, registration_deadline, status, is_featured) VALUES
(4, 'Web Development Bootcamp', 'A one-day hands-on workshop covering HTML, CSS, JavaScript and PHP. Participants build and deploy a small working website by the end of the day. Laptops are recommended.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '10:00:00', '16:00:00', 'Computer Lab 2', 40, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'active', 0),
(1, 'TechNova Hackathon', 'A 12-hour team hackathon where students solve real campus problems with software. Teams of up to four members compete for prizes and certificates.', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '09:00:00', '21:00:00', 'Main Auditorium', 120, DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'active', 1),
(2, 'Rang Tarang Cultural Night', 'An evening of music, dance, drama and poetry performed by students from all departments. Come and enjoy the talent of your campus.', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '17:30:00', '21:30:00', 'Open Air Theatre', 300, DATE_ADD(CURDATE(), INTERVAL 18 DAY), 'active', 1),
(3, 'Inter-Department Cricket Tournament', 'A knockout cricket tournament between departments. Each team plays on the main ground with a trophy for the winners.', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '08:00:00', '17:00:00', 'Main Sports Ground', 80, DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'active', 0),
(5, 'AI and Machine Learning Seminar', 'An expert talk on the current state of artificial intelligence, how machine learning models work and the career paths available in this field.', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '11:00:00', '13:00:00', 'Seminar Hall A', 150, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'active', 1),
(6, 'Campus Placement Preparation Session', 'A guided session on aptitude tests, group discussions and technical interviews to help final year students prepare for placement drives.', DATE_ADD(CURDATE(), INTERVAL 12 DAY), '14:00:00', '17:00:00', 'Seminar Hall B', 100, DATE_ADD(CURDATE(), INTERVAL 9 DAY), 'active', 0),
(2, 'Photography Walk and Contest', 'Explore the campus with your camera or phone and submit your best shots. The best photographs win prizes and get displayed in the library.', DATE_ADD(CURDATE(), INTERVAL 18 DAY), '07:30:00', '11:30:00', 'Campus Garden', 60, DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'active', 0),
(4, 'Cyber Security Awareness Workshop', 'Learn how to protect your accounts, spot phishing attempts and browse safely. Includes live demonstrations and a short quiz.', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '10:30:00', '13:30:00', 'Computer Lab 1', 50, DATE_ADD(CURDATE(), INTERVAL 22 DAY), 'active', 1),
(1, 'Database Design Masterclass', 'A completed masterclass on relational database design, normalisation and writing efficient SQL queries.', DATE_SUB(CURDATE(), INTERVAL 10 DAY), '10:00:00', '15:00:00', 'Computer Lab 3', 45, DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'active', 0),
(3, 'Annual Sports Day', 'The yearly sports day with track events, relay races and team games for all students. This event has been completed.', DATE_SUB(CURDATE(), INTERVAL 20 DAY), '08:00:00', '16:00:00', 'Main Sports Ground', 200, DATE_SUB(CURDATE(), INTERVAL 22 DAY), 'active', 0),
(6, 'Resume Building Workshop', 'Learn to write a clear, professional resume and a LinkedIn profile that gets noticed by recruiters.', DATE_ADD(CURDATE(), INTERVAL 30 DAY), '15:00:00', '17:00:00', 'Seminar Hall B', 70, DATE_ADD(CURDATE(), INTERVAL 27 DAY), 'active', 0),
(2, 'Open Mic Evening', 'A relaxed evening where students can sing, recite poetry or perform stand-up comedy. Limited slots are available.', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '17:00:00', '19:00:00', 'Student Activity Centre', 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'active', 0);

INSERT INTO registrations (student_id, event_id) VALUES
(1, 1), (1, 2), (1, 9), (1, 10), (2, 1), (2, 5), (2, 9), (3, 2), (3, 12), (2, 12), (1, 12);

INSERT INTO feedback (student_id, event_id, rating, comments) VALUES
(1, 9, 5, 'Very useful session. The normalisation examples were clear.'),
(2, 9, 4, 'Good content. A little more practice time would help.'),
(1, 10, 5, 'Well organised and great fun.');
