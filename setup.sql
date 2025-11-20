CREATE DATABASE IF NOT EXISTS attendance_db;
USE attendance_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(150) NOT NULL,
  role ENUM('admin','teacher','student') NOT NULL
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  roll VARCHAR(50) NOT NULL UNIQUE,
  class VARCHAR(50) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Present','Absent') NOT NULL,
  recorded_by INT,
  recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY (student_id, attendance_date)
);

INSERT IGNORE INTO users (full_name, email, password, role) VALUES
('Rajesh Sharma','admin@example.com','admin123','admin'),
('Sunita Verma','teacher1@example.com','teacher123','teacher'),
('Aisha Khan','aisha@example.com','aisha123','student'),
('Rohan Singh','rohan@example.com','rohan123','student'),
('Priya Gupta','priya@example.com','priya123','student');

INSERT IGNORE INTO students (user_id, roll, class)
SELECT id,'R001','10-A' FROM users WHERE email='aisha@example.com';
INSERT IGNORE INTO students (user_id, roll, class)
SELECT id,'R002','10-A' FROM users WHERE email='rohan@example.com';
INSERT IGNORE INTO students (user_id, roll, class)
SELECT id,'R003','10-A' FROM users WHERE email='priya@example.com';