<?php
require_once 'classes/Student.php';
require_once 'classes/Attendance.php';

$student = new Student();
$attendance = new Attendance();
$message = '';
$errors = [];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                // Filter out form control fields
                $attendanceData = array_diff_key($_POST, array_flip(['action']));
                $errors = $attendance->validateAttendanceData($attendanceData);
                if (empty($errors)) {
                    try {
                        $attendance->create($attendanceData);
                        $message = 'Attendance recorded successfully!';
                    } catch (Exception $e) {
                        $errors[] = $e->getMessage();
                    }
                }
                break;
                
            case 'update':
                // Filter out form control fields
                $attendanceData = array_diff_key($_POST, array_flip(['action', 'attendance_id']));
                $errors = $attendance->validateAttendanceData($attendanceData);
                if (empty($errors)) {
                    try {
                        $attendance->update($_POST['attendance_id'], $attendanceData);
                        $message = 'Attendance updated successfully!';
                    } catch (Exception $e) {
                        $errors[] = $e->getMessage();
                    }
                }
                break;
        }
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    try {
        $attendance->delete($_GET['id']);
        $message = 'Attendance record deleted successfully!';
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}

// Get attendance for editing
$editAttendance = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editAttendance = $attendance->readById($_GET['id']);
}

// Get all students for dropdown
$students = $student->readAll();

// Get all attendance records with student details
$attendanceRecords = $attendance->getAttendanceWithStudentDetails();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Attendance</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>School Management System</h1>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="students.php">Students</a></li>
                    <li><a href="attendance.php" class="active">Attendance</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <?php if (!empty($message)): ?>
                <div class="message success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="message error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Add/Edit Attendance Form -->
            <div class="form-section">
                <h2><?php echo $editAttendance ? 'Edit Attendance' : 'Record New Attendance'; ?></h2>
                <form method="POST" class="form">
                    <input type="hidden" name="action" value="<?php echo $editAttendance ? 'update' : 'create'; ?>">
                    <?php if ($editAttendance): ?>
                        <input type="hidden" name="attendance_id" value="<?php echo $editAttendance['attendance_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="student_id">Student *</label>
                        <select id="student_id" name="student_id" required>
                            <option value="">Select Student</option>
                            <?php foreach ($students as $studentData): ?>
                                <option value="<?php echo $studentData['student_id']; ?>" 
                                        <?php echo ($editAttendance && $editAttendance['student_id'] == $studentData['student_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($studentData['first_name'] . ' ' . $studentData['last_name'] . ' (' . $studentData['course'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Date *</label>
                        <input type="date" id="date" name="date" 
                               value="<?php echo $editAttendance ? $editAttendance['date'] : date('Y-m-d'); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="present" <?php echo ($editAttendance && $editAttendance['status'] === 'present') ? 'selected' : ''; ?>>Present</option>
                            <option value="absent" <?php echo ($editAttendance && $editAttendance['status'] === 'absent') ? 'selected' : ''; ?>>Absent</option>
                            <option value="late" <?php echo ($editAttendance && $editAttendance['status'] === 'late') ? 'selected' : ''; ?>>Late</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea id="remarks" name="remarks" rows="3"><?php echo $editAttendance ? htmlspecialchars($editAttendance['remarks']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editAttendance ? 'Update Attendance' : 'Record Attendance'; ?>
                        </button>
                        <?php if ($editAttendance): ?>
                            <a href="attendance.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Attendance List -->
            <div class="list-section">
                <h2>Attendance Records</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceRecords as $record): ?>
                            <tr>
                                <td><?php echo $record['attendance_id']; ?></td>
                                <td><?php echo htmlspecialchars($record['first_name'] . ' ' . $record['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['course']); ?></td>
                                <td><?php echo htmlspecialchars($record['date']); ?></td>
                                <td><span class="status-<?php echo $record['status']; ?>"><?php echo ucfirst($record['status']); ?></span></td>
                                <td><?php echo htmlspecialchars($record['remarks'] ?? ''); ?></td>
                                <td>
                                    <a href="attendance.php?action=edit&id=<?php echo $record['attendance_id']; ?>" class="btn-edit">Edit</a>
                                    <a href="attendance.php?action=delete&id=<?php echo $record['attendance_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this attendance record?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>