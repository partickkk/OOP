
CREATE DATABASE IF NOT EXISTS attendance_DB;
USE attendance_DB;


CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    course VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);


INSERT INTO students (first_name, last_name, email, course, phone, address) VALUES
('Emily', 'Clark', 'emily.clark@email.com', 'Information Technology', '678-901-2345', '101 Cedar St'),
('Robert', 'Miller', 'robert.miller@email.com', 'Engineering', '789-012-3456', '202 Birch Ave'),
('Olivia', 'Davis', 'olivia.davis@email.com', 'Business Administration', '890-123-4567', '303 Walnut Rd'),
('James', 'Wilson', 'james.wilson@email.com', 'Architecture', '901-234-5678', '404 Spruce Dr'),
('Sophia', 'Taylor', 'sophia.taylor@email.com', 'Nursing', '012-345-6789', '505 Willow Ln');


INSERT INTO attendance (student_id, date, status, remarks) VALUES
(1,1, '2024-01-17', 'present', 'On time'),
(2,2, '2024-01-17', 'absent', 'Family emergency'),
(3,3, '2024-01-17', 'late', 'Traffic delay'),
(4,4, '2024-01-17', 'present', 'On time'),
(5,5, '2024-01-17', 'present', 'On time'),
(1,1, '2024-01-18', 'late', 'Arrived 5 minutes late'),
(2,2,'2024-01-18', 'present', 'On time'),
(3,3,'2024-01-18', 'present', 'On time'),
(4,4,'2024-01-18', 'absent', 'Not feeling well'),
(5,5,'2024-01-18', 'present', 'On time');
