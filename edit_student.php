<?php
require_once __DIR__ . '/classes/DatabaseConnection.php';
require_once __DIR__ . '/classes/Student.php';
require_once __DIR__ . '/classes/FileUploadService.php';

// Initialize variables
$student = null;
$error = '';
$success = '';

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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error) && $student !== null) {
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
        
        // Update student object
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
        } elseif (Student::emailExists($student->getEmail(), $student->getId())) {
            $error = 'Email already exists. Please use a different email.';
        } else {
            // Handle profile image upload
            if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] == 0) {
                $uploadService = new FileUploadService();
                $newProfileImagePath = $uploadService->upload($_FILES["profile_image"], $student->getProfileImage());
                
                if ($newProfileImagePath === false) {
                    $uploadErrors = $uploadService->getErrors();
                    $error = implode(', ', $uploadErrors);
                } else {
                    $student->setProfileImage($newProfileImagePath);
                }
            }
            
            // If no errors, save student
            if (empty($error)) {
                $student->save();
                $success = "Student information updated successfully!";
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
    <title>Edit Student - Student Management System</title>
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
                <h2>Edit Student Information</h2>
                
                <?php if ($error): ?>
                    <div class="message error-message">
                        <?php echo $error; ?>
                        <div style="text-align: center; margin-top: 10px;">
                            <a href="view_students.php" class="btn-action btn-edit">Back to Student List</a>
                        </div>
                    </div>
                <?php elseif ($success): ?>
                    <div class="message success">
                        <?php echo $success; ?>
                        <div style="text-align: center; margin-top: 10px;">
                            <a href="view_students.php" class="btn-action btn-view">View All Students</a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($error) && empty($success) && $student !== null): ?>
                    <form id="editForm" action="edit_student.php?id=<?php echo $student->getId(); ?>" method="POST" enctype="multipart/form-data">
                        
                        <!-- Full Name -->
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo $student->getFullName(); ?>" required>
                            <span class="error" id="full_name_error"></span>
                        </div>

                        <!-- Email Address -->
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" value="<?php echo $student->getEmail(); ?>" required>
                            <span class="error" id="email_error"></span>
                        </div>

                        <!-- Phone Number -->
                        <div class="form-group">
                            <label for="phone_number">Phone Number *</label>
                            <input type="number" id="phone_number" name="phone_number" value="<?php echo $student->getPhoneNumber(); ?>" required>
                            <span class="error" id="phone_number_error"></span>
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label>Gender *</label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Male" <?php echo ($student->getGender() == 'Male') ? 'checked' : ''; ?> required> Male
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Female" <?php echo ($student->getGender() == 'Female') ? 'checked' : ''; ?>> Female
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Other" <?php echo ($student->getGender() == 'Other') ? 'checked' : ''; ?>> Other
                                </label>
                            </div>
                            <span class="error" id="gender_error"></span>
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth *</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo $student->getDateOfBirth(); ?>" required>
                            <span class="error" id="date_of_birth_error"></span>
                        </div>

                        <!-- Country -->
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <select id="country" name="country" required>
                                <option value="">Select Country</option>
                                <option value="USA" <?php echo ($student->getCountry() == 'USA') ? 'selected' : ''; ?>>USA</option>
                                <option value="UK" <?php echo ($student->getCountry() == 'UK') ? 'selected' : ''; ?>>UK</option>
                                <option value="Canada" <?php echo ($student->getCountry() == 'Canada') ? 'selected' : ''; ?>>Canada</option>
                                <option value="Australia" <?php echo ($student->getCountry() == 'Australia') ? 'selected' : ''; ?>>Australia</option>
                                <option value="India" <?php echo ($student->getCountry() == 'India') ? 'selected' : ''; ?>>India</option>
                                <option value="Germany" <?php echo ($student->getCountry() == 'Germany') ? 'selected' : ''; ?>>Germany</option>
                                <option value="France" <?php echo ($student->getCountry() == 'France') ? 'selected' : ''; ?>>France</option>
                                <option value="Japan" <?php echo ($student->getCountry() == 'Japan') ? 'selected' : ''; ?>>Japan</option>
                                <option value="China" <?php echo ($student->getCountry() == 'China') ? 'selected' : ''; ?>>China</option>
                                <option value="Other" <?php echo ($student->getCountry() == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                            <span class="error" id="country_error"></span>
                        </div>

                        <!-- Skills -->
                        <div class="form-group">
                            <label>Skills</label>
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skills[]" value="Programming" <?php echo (in_array('Programming', $student->getSkills())) ? 'checked' : ''; ?>> Programming
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skills[]" value="Design" <?php echo (in_array('Design', $student->getSkills())) ? 'checked' : ''; ?>> Design
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skills[]" value="Communication" <?php echo (in_array('Communication', $student->getSkills())) ? 'checked' : ''; ?>> Communication
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skills[]" value="Leadership" <?php echo (in_array('Leadership', $student->getSkills())) ? 'checked' : ''; ?>> Leadership
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skills[]" value="Problem Solving" <?php echo (in_array('Problem Solving', $student->getSkills())) ? 'checked' : ''; ?>> Problem Solving
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skills[]" value="Team Work" <?php echo (in_array('Team Work', $student->getSkills())) ? 'checked' : ''; ?>> Team Work
                                </label>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" rows="4"><?php echo $student->getAddress(); ?></textarea>
                        </div>

                        <!-- Profile Image -->
                        <div class="form-group">
                            <label for="profile_image">Profile Image</label>
                            <?php if (!empty($student->getProfileImage())): ?>
                                <div style="margin-bottom: 10px;">
                                    <img src="<?php echo $student->getProfileImage(); ?>" alt="Current Profile" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #667eea;">
                                    <p style="font-size: 0.875rem; color: #666;">Current profile image</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" id="profile_image" name="profile_image" accept="image/*">
                            <span class="error" id="profile_image_error"></span>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group">
                            <button type="submit" class="btn-submit">Update Student</button>
                        </div>

                    </form>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="view_students.php" class="btn-action btn-delete">Cancel</a>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Student Registration Management System</p>
        </footer>
    </div>

    <script src="js/validation.js"></script>
</body>
</html>
