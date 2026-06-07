-- Staff Feedback Management System Database
-- Import this file in phpMyAdmin

CREATE DATABASE IF NOT EXISTS staff_feedback_db;
USE staff_feedback_db;

-- Admin Table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Departments Table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Staff Table
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    department_id INT,
    designation VARCHAR(100),
    photo VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Students Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    roll_number VARCHAR(50) NOT NULL UNIQUE,
    department_id INT,
    year ENUM('1','2','3','4') DEFAULT '1',
    profile_pic VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Feedback Table
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    staff_id INT NOT NULL,
    subject VARCHAR(100),
    teaching_quality INT CHECK (teaching_quality BETWEEN 1 AND 5),
    communication INT CHECK (communication BETWEEN 1 AND 5),
    punctuality INT CHECK (punctuality BETWEEN 1 AND 5),
    knowledge INT CHECK (knowledge BETWEEN 1 AND 5),
    overall_rating DECIMAL(3,2),
    comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
);

-- Default Admin
INSERT INTO admins (username, password, name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');
-- Default password: password

-- Sample Departments
INSERT INTO departments (name) VALUES 
('Computer Science'),
('Mathematics'),
('Physics'),
('Chemistry'),
('English');

-- Sample Staff
INSERT INTO staff (name, email, department_id, designation) VALUES
('Dr. Ramesh Kumar', 'ramesh@college.edu', 1, 'Professor'),
('Mrs. Priya Devi', 'priya@college.edu', 1, 'Associate Professor'),
('Mr. Suresh Babu', 'suresh@college.edu', 2, 'Assistant Professor'),
('Dr. Lakshmi S', 'lakshmi@college.edu', 3, 'Professor'),
('Mr. Karthik M', 'karthik@college.edu', 4, 'Lecturer');
