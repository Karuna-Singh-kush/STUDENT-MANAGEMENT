<?php
require_once __DIR__ . '/classes/DatabaseConnection.php';
require_once __DIR__ . '/classes/Student.php';

// Initialize variables
$error = '';
$success = '';

// Check if student ID is provided
if (isset($_GET["id"]) && !empty($_GET["id"])) {
    $id = (int)$_GET["id"];
    
    try {
        $student = Student::findById($id);
        
        if ($student === null) {
            $error = "Student not found.";
        } else {
            // Delete the student (this also handles profile image deletion)
            $student->delete();
            $success = "Student deleted successfully!";
        }
    } catch (RuntimeException $e) {
        $error = 'Error: ' . $e->getMessage();
    } catch (Exception $e) {
        $error = 'Unexpected error: ' . $e->getMessage();
    }
} else {
    $error = "Invalid student ID.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Registration Management System</h1>
        </header>

        <nav>
            <ul>
                <li><a href="index.php">Register Student</a></li>
                <li><a href="view_students.php" class="active">View Students</a></li>
            </ul>
        </nav>

        <main>
            <section class="form-section">
                <h2>Delete Student</h2>
                
                <?php if ($success): ?>
                    <div class="message success">
                        <?php echo $success; ?>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="view_students.php" class="btn-action btn-view">View All Students</a>
                        <a href="index.php" class="btn-action btn-edit">Register New Student</a>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="message error-message">
                        <?php echo $error; ?>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="view_students.php" class="btn-action btn-edit">Back to Student List</a>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Student Registration Management System</p>
        </footer>
    </div>
</body>
</html>
