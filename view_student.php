<?php
require_once __DIR__ . '/classes/DatabaseConnection.php';
require_once __DIR__ . '/classes/Student.php';

// Initialize variables
$student = null;
$error = '';

// Check if student ID is provided
if (isset($_GET["id"]) && !empty($_GET["id"])) {
    $id = (int)$_GET["id"];
    
    try {
        $student = Student::findById($id);
        
        if ($student === null) {
            $error = "Student not found.";
        }
    } catch (RuntimeException $e) {
        $error = 'Error: ' . $e->getMessage();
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
    <title>View Student - Student Management System</title>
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
                <h2>Student Details</h2>
                
                <?php if ($error): ?>
                    <div class="message error-message">
                        <?php echo $error; ?>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="view_students.php" class="btn-action btn-edit">Back to Student List</a>
                    </div>
                <?php elseif ($student !== null): ?>
                    <div class="student-card" style="max-width: 600px; margin: 0 auto;">
                        <?php if (!empty($student->getProfileImage())): ?>
                            <img src="<?php echo $student->getProfileImage(); ?>" alt="Profile" class="profile-image">
                        <?php else: ?>
                            <div class="profile-image" style="background: #ddd; display: flex; align-items: center; justify-content: center; color: #666;">N/A</div>
                        <?php endif; ?>
                        
                        <h3><?php echo $student->getFullName(); ?></h3>
                        
                        <p><strong>ID:</strong> <?php echo $student->getId(); ?></p>
                        <p><strong>Email:</strong> <?php echo $student->getEmail(); ?></p>
                        <p><strong>Phone:</strong> <?php echo $student->getPhoneNumber(); ?></p>
                        <p><strong>Gender:</strong> <?php echo $student->getGender(); ?></p>
                        <p><strong>Date of Birth:</strong> <?php echo $student->getDateOfBirth(); ?></p>
                        <p><strong>Country:</strong> <?php echo $student->getCountry(); ?></p>
                        <p><strong>Skills:</strong> <?php echo $student->getSkillsString(); ?></p>
                        <p><strong>Address:</strong> <?php echo $student->getAddress(); ?></p>
                        <p><strong>Registered On:</strong> <?php echo date("F j, Y, g:i a", strtotime($student->getCreatedAt())); ?></p>
                        
                        <div class="card-actions">
                            <a href="edit_student.php?id=<?php echo $student->getId(); ?>" class="btn-action btn-edit">Edit</a>
                            <a href="delete_student.php?id=<?php echo $student->getId(); ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            <a href="view_students.php" class="btn-action btn-view">Back to List</a>
                        </div>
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
