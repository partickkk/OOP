<?php
require_once 'classes/Student.php';

$student = new Student();
$message = '';
$errors = [];

// Debug: Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Form submitted: " . print_r($_POST, true));
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                error_log("Creating student...");
                // Filter out form control fields
                $studentData = array_diff_key($_POST, array_flip(['action']));
                $errors = $student->validateStudentData($studentData);
                if (empty($errors)) {
                    try {
                        $result = $student->create($studentData);
                        error_log("Student created with ID: " . $result);
                        $message = 'Student created successfully!';
                    } catch (Exception $e) {
                        error_log("Error creating student: " . $e->getMessage());
                        $errors[] = $e->getMessage();
                    }
                } else {
                    error_log("Validation errors: " . print_r($errors, true));
                }
                break;
                
            case 'update':
                error_log("Updating student...");
                // Filter out form control fields
                $studentData = array_diff_key($_POST, array_flip(['action', 'student_id']));
                $errors = $student->validateStudentData($studentData);
                if (empty($errors)) {
                    try {
                        $result = $student->update($_POST['student_id'], $studentData);
                        error_log("Student updated: " . ($result ? 'success' : 'failed'));
                        $message = 'Student updated successfully!';
                    } catch (Exception $e) {
                        error_log("Error updating student: " . $e->getMessage());
                        $errors[] = $e->getMessage();
                    }
                } else {
                    error_log("Validation errors: " . print_r($errors, true));
                }
                break;
        }
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    try {
        $student->delete($_GET['id']);
        $message = 'Student deleted successfully!';
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}

// Get student for editing
$editStudent = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editStudent = $student->readById($_GET['id']);
}

// Get all students
$students = $student->readAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Students</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>School Management System</h1>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="students.php" class="active">Students</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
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

            <!-- Add/Edit Student Form -->
            <div class="form-section">
                <h2><?php echo $editStudent ? 'Edit Student' : 'Add New Student'; ?></h2>
                <form method="POST" class="form">
                    <input type="hidden" name="action" value="<?php echo $editStudent ? 'update' : 'create'; ?>">
                    <?php if ($editStudent): ?>
                        <input type="hidden" name="student_id" value="<?php echo $editStudent['student_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" 
                               value="<?php echo $editStudent ? htmlspecialchars($editStudent['first_name']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" 
                               value="<?php echo $editStudent ? htmlspecialchars($editStudent['last_name']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $editStudent ? htmlspecialchars($editStudent['email']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="course">Course *</label>
                        <input type="text" id="course" name="course" 
                               value="<?php echo $editStudent ? htmlspecialchars($editStudent['course']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo $editStudent ? htmlspecialchars($editStudent['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3"><?php echo $editStudent ? htmlspecialchars($editStudent['address']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editStudent ? 'Update Student' : 'Add Student'; ?>
                        </button>
                        <?php if ($editStudent): ?>
                            <a href="students.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Students List -->
            <div class="list-section">
                <h2>Students List</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $studentData): ?>
                            <tr>
                                <td><?php echo $studentData['student_id']; ?></td>
                                <td><?php echo htmlspecialchars($studentData['first_name'] . ' ' . $studentData['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($studentData['email']); ?></td>
                                <td><?php echo htmlspecialchars($studentData['course']); ?></td>
                                <td><?php echo htmlspecialchars($studentData['phone'] ?? ''); ?></td>
                                <td>
                                    <a href="students.php?action=edit&id=<?php echo $studentData['student_id']; ?>" class="btn-edit">Edit</a>
                                    <a href="students.php?action=delete&id=<?php echo $studentData['student_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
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