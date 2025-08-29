<?php
require_once 'classes/Student.php';
require_once 'classes/Attendance.php';

$student = new Student();
$attendance = new Attendance();

// Get counts for dashboard
$totalStudents = count($student->readAll());
$totalAttendance = count($attendance->readAll());
$recentStudents = array_slice($student->readAll(), 0, 5);
$recentAttendance = array_slice($attendance->getAttendanceWithStudentDetails(), 0, 5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>School Management System</h1>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="students.php">Students</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="dashboard">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Students</h3>
                        <p class="stat-number"><?php echo $totalStudents; ?></p>
                        <a href="students.php" class="stat-link">View All</a>
                    </div>
                    <div class="stat-card">
                        <h3>Total Attendance Records</h3>
                        <p class="stat-number"><?php echo $totalAttendance; ?></p>
                        <a href="attendance.php" class="stat-link">View All</a>
                    </div>
                </div>

                <div class="recent-section">
                    <div class="recent-students">
                        <h3>Recent Students</h3>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Course</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentStudents as $studentData): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($studentData['first_name'] . ' ' . $studentData['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($studentData['email']); ?></td>
                                        <td><?php echo htmlspecialchars($studentData['course']); ?></td>
                                        <td>
                                            <a href="students.php?action=edit&id=<?php echo $studentData['student_id']; ?>" class="btn-edit">Edit</a>
                                            <a href="students.php?action=delete&id=<?php echo $studentData['student_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="recent-attendance">
                        <h3>Recent Attendance</h3>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentAttendance as $attendanceData): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($attendanceData['first_name'] . ' ' . $attendanceData['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($attendanceData['date']); ?></td>
                                        <td><span class="status-<?php echo $attendanceData['status']; ?>"><?php echo ucfirst($attendanceData['status']); ?></span></td>
                                        <td>
                                            <a href="attendance.php?action=edit&id=<?php echo $attendanceData['attendance_id']; ?>" class="btn-edit">Edit</a>
                                            <a href="attendance.php?action=delete&id=<?php echo $attendanceData['attendance_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>