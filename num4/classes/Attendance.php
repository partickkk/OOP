<?php
require_once 'Database.php';

class Attendance extends Database {
    public function __construct() {
        parent::__construct('attendance', 'attendance_id');
    }

    // Get attendance with student details
    public function getAttendanceWithStudentDetails() {
        $sql = "SELECT a.*, s.first_name, s.last_name, s.course 
                FROM attendance a 
                JOIN students s ON a.student_id = s.student_id 
                ORDER BY a.date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get attendance by student ID
    public function getAttendanceByStudent($studentId) {
        $sql = "SELECT * FROM attendance WHERE student_id = :student_id ORDER BY date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    // Get attendance by date range
    public function getAttendanceByDateRange($startDate, $endDate) {
        $sql = "SELECT a.*, s.first_name, s.last_name, s.course 
                FROM attendance a 
                JOIN students s ON a.student_id = s.student_id 
                WHERE a.date BETWEEN :start_date AND :end_date 
                ORDER BY a.date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        return $stmt->fetchAll();
    }

    // Mark attendance for multiple students
    public function markMultipleAttendance($attendanceData) {
        $this->pdo->beginTransaction();
        
        try {
            foreach ($attendanceData as $data) {
                $this->create($data);
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // Validate attendance data
    public function validateAttendanceData($data) {
        $errors = [];
        
        if (empty($data['student_id'])) {
            $errors[] = "Student ID is required";
        }
        
        if (empty($data['date'])) {
            $errors[] = "Date is required";
        }
        
        if (!in_array($data['status'], ['present', 'absent', 'late'])) {
            $errors[] = "Invalid status. Must be present, absent, or late";
        }
        
        return $errors;
    }
}
?>