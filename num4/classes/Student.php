<?php
require_once 'Database.php';

class Student extends Database {
    public function __construct() {
        parent::__construct('students', 'student_id');
    }

    // Get students with attendance count
    public function getStudentsWithAttendance() {
        $sql = "SELECT s.*, COUNT(a.attendance_id) as attendance_count 
                FROM students s 
                LEFT JOIN attendance a ON s.student_id = a.student_id 
                GROUP BY s.student_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get student by email
    public function getStudentByEmail($email) {
        $sql = "SELECT * FROM students WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    // Validate student data
    public function validateStudentData($data) {
        $errors = [];
        
        if (empty($data['first_name'])) {
            $errors[] = "First name is required";
        }
        
        if (empty($data['last_name'])) {
            $errors[] = "Last name is required";
        }
        
        if (empty($data['email'])) {
            $errors[] = "Email is required";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
        
        if (empty($data['course'])) {
            $errors[] = "Course is required";
        }
        
        return $errors;
    }
}
?>