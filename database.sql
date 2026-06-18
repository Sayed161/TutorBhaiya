-- ============================================================
-- FILE: database.sql (Complete Database Setup)
-- ============================================================
-- TutorBhaiya Database Setup for SQL Injection Lab
-- ============================================================

-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS tutorbhaiya;
USE tutorbhaiya;

-- ============================================================
-- Table: faculty
-- ============================================================
CREATE TABLE IF NOT EXISTS faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL
);

INSERT INTO faculty (name, designation) VALUES
('Dr. Ahmed Hasan', 'Professor & Head of CS'),
('Prof. Maria Khan', 'Senior Lecturer, Mathematics'),
('Mr. Rahim Uddin', 'Assistant Professor, Physics'),
('Ms. Sabrina Akter', 'Lecturer, English'),
('Dr. Shahidul Islam', 'Dean, Faculty of Science'),
('Mr. Kamal Hossain', 'Senior Instructor, Web Dev');

-- ============================================================
-- Table: students
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL
);

INSERT INTO students (name, email, course) VALUES
('Anika Rahman', 'anika@email.com', 'Web Development'),
('Rahim Khan', 'rahim@email.com', 'A Level Mathematics'),
('Sadia Akter', 'sadia@email.com', 'IELTS Preparation'),
('Kamal Hossain', 'kamal@email.com', 'O Level Science'),
('Nadia Sultana', 'nadia@email.com', 'Programming Fundamentals');

-- ============================================================
-- Table: users (for login) 
-- !!! FIXED: Ensured username column is created first !!!
-- ============================================================
DROP TABLE IF EXISTS users; -- Ensures a fresh start

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(30) DEFAULT 'student',
    email VARCHAR(100)
);

-- Password: 1234 (plain text for learning purposes)
INSERT INTO users (username, password, role, email) VALUES
('admin', '1234', 'admin', 'admin@tutorbhaiya.com'),
('student1', '1234', 'student', 'student1@email.com'),
('teacher', '1234', 'teacher', 'teacher@email.com'),
('victim', '1234', 'student', 'victim@email.com'),
('rohan', '1234', 'student', 'rohan@email.com');

-- ============================================================
-- Table: courses
-- ============================================================
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(50),
    instructor_id INT
);

INSERT INTO courses (title, category, instructor_id) VALUES
('Introduction to Programming', 'Web Dev', 1),
('Advanced Database Systems', 'O Level', 2),
('IELTS Writing Mastery', 'IELTS', 3),
('A Level Mathematics', 'A Level', 1),
('Full Stack Web Development', 'Web Dev', 6),
('Physics Fundamentals', 'O Level', 3),
('English Literature', 'A Level', 4);
