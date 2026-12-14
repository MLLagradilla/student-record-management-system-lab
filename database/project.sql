CREATE DATABASE IF NOT EXISTS student_records_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_records_db;

CREATE TABLE IF NOT EXISTS students (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20)  NOT NULL UNIQUE,
    first_name     VARCHAR(50)  NOT NULL,
    last_name      VARCHAR(50)  NOT NULL,
    email          VARCHAR(100) NOT NULL,
    course         VARCHAR(100) NOT NULL,
    year_level     TINYINT UNSIGNED NOT NULL,
    birthdate      DATE         NOT NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (student_number, first_name, last_name, email, course, year_level, birthdate) VALUES
('2024-00001', 'Maria',  'Santos',    'maria.santos@example.com',  'Bachelor of Science in Computer Science',       2, '2005-03-14'),
('2024-00002', 'Juan',   'Dela Cruz', 'juan.delacruz@example.com', 'Bachelor of Science in Information Technology', 1, '2006-07-22'),
('2023-00115', 'Angela', 'Reyes',     'angela.reyes@example.com',  'Bachelor of Science in Nursing',                3, '2004-11-05');
