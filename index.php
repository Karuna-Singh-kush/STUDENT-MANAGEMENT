<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Registration Management System</h1>
        </header>

        <nav>
            <ul>
                <li><a href="index.php" class="active">Register Student</a></li>
                <li><a href="view_students.php">View Students</a></li>
            </ul>
        </nav>

        <main>
            <section class="form-section">
                <h2>Student Registration Form</h2>
                <form id="registrationForm" action="register.php" method="POST" enctype="multipart/form-data">
                    
                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required>
                        <span class="error" id="full_name_error"></span>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                        <span class="error" id="email_error"></span>
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone_number">Phone Number *</label>
                        <input type="number" id="phone_number" name="phone_number" required>
                        <span class="error" id="phone_number_error"></span>
                    </div>

                    <!-- Gender -->
                    <div class="form-group">
                        <label>Gender *</label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="gender" value="Male" required> Male
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="gender" value="Female"> Female
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="gender" value="Other"> Other
                            </label>
                        </div>
                        <span class="error" id="gender_error"></span>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth *</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" required>
                        <span class="error" id="date_of_birth_error"></span>
                    </div>

                    <!-- Country -->
                    <div class="form-group">
                        <label for="country">Country *</label>
                        <select id="country" name="country" required>
                            <option value="">Select Country</option>
                            <option value="USA">USA</option>
                            <option value="UK">UK</option>
                            <option value="Canada">Canada</option>
                            <option value="Australia">Australia</option>
                            <option value="India">India</option>
                            <option value="Germany">Germany</option>
                            <option value="France">France</option>
                            <option value="Japan">Japan</option>
                            <option value="China">China</option>
                            <option value="Other">Other</option>
                        </select>
                        <span class="error" id="country_error"></span>
                    </div>

                    <!-- Skills -->
                    <div class="form-group">
                        <label>Skills</label>
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="skills[]" value="Programming"> Programming
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="skills[]" value="Design"> Design
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="skills[]" value="Communication"> Communication
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="skills[]" value="Leadership"> Leadership
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="skills[]" value="Problem Solving"> Problem Solving
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="skills[]" value="Team Work"> Team Work
                            </label>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="4"></textarea>
                    </div>

                    <!-- Profile Image -->
                    <div class="form-group">
                        <label for="profile_image">Profile Image</label>
                        <input type="file" id="profile_image" name="profile_image" accept="image/*">
                        <span class="error" id="profile_image_error"></span>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group">
                        <button type="submit" class="btn-submit">Register Student</button>
                    </div>

                </form>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Student Registration Management System</p>
        </footer>
    </div>

    <script src="js/validation.js"></script>
</body>
</html>
