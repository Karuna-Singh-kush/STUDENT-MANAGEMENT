<?php
require_once __DIR__ . '/classes/DatabaseConnection.php';
require_once __DIR__ . '/classes/Student.php';
require_once __DIR__ . '/classes/FileUploadService.php';

// Initialize variables
$error = '';
$success = '';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Collect and sanitize form data
        $studentData = [
            'full_name' => trim($_POST["full_name"] ?? ''),
            'email' => trim($_POST["email"] ?? ''),
            'phone_number' => trim($_POST["phone_number"] ?? ''),
            'gender' => trim($_POST["gender"] ?? ''),
            'date_of_birth' => trim($_POST["date_of_birth"] ?? ''),
            'country' => trim($_POST["country"] ?? ''),
            'address' => trim($_POST["address"] ?? ''),
            'skills' => isset($_POST["skills"]) && is_array($_POST["skills"]) ? $_POST["skills"] : []
        ];
        
        // Create student object
        $student = new Student();
        $student->setFullName($studentData['full_name']);
        $student->setEmail($studentData['email']);
        $student->setPhoneNumber($studentData['phone_number']);
        $student->setGender($studentData['gender']);
        $student->setDateOfBirth($studentData['date_of_birth']);
        $student->setCountry($studentData['country']);
        $student->setAddress($studentData['address']);
        $student->setSkills($studentData['skills']);
        
        // Validate student data
        $validationErrors = $student->validate();
        
        if (!empty($validationErrors)) {
            $error = implode(', ', $validationErrors);
        } elseif (Student::emailExists($student->getEmail())) {
            $error = 'Email already exists. Please use a different email.';
        } else {
            // Handle profile image upload
            $profileImagePath = '';
            if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] == 0) {
                $uploadService = new FileUploadService();
                $profileImagePath = $uploadService->upload($_FILES["profile_image"]);
                
                if ($profileImagePath === false) {
                    $uploadErrors = $uploadService->getErrors();
                    $error = implode(', ', $uploadErrors);
                }
            }
            
            // If no errors, save student
            if (empty($error)) {
                $student->setProfileImage($profileImagePath);
                $student->save();
                $success = "Student registered successfully!";
            }
        }
    } catch (RuntimeException $e) {
        $error = 'Error: ' . $e->getMessage();
    } catch (Exception $e) {
        $error = 'Unexpected error: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result - Student Management System</title>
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
                <h2>Registration Result</h2>
                
                <?php if ($success): ?>
                    <div class="message success">
                        <?php echo $success; ?>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="view_students.php" class="btn-action btn-view">View All Students</a>
                        <a href="index.php" class="btn-action btn-edit">Register Another Student</a>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="message error-message">
                        <?php echo $error; ?>
                    </div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="index.php" class="btn-action btn-edit">Go Back to Registration Form</a>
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
