<?php
require_once __DIR__ . '/classes/DatabaseConnection.php';
require_once __DIR__ . '/classes/Student.php';
require_once __DIR__ . '/classes/SearchService.php';

// Initialize variables
$students = [];
$error = '';
$searchCriteria = [];
$searchSummary = '';

try {
    // Collect search criteria from GET parameters
    if (isset($_GET['search_name']) && !empty(trim($_GET['search_name']))) {
        $searchCriteria['name'] = trim($_GET['search_name']);
    }
    
    if (isset($_GET['search_email']) && !empty(trim($_GET['search_email']))) {
        $searchCriteria['email'] = trim($_GET['search_email']);
    }
    
    if (isset($_GET['search_phone']) && !empty(trim($_GET['search_phone']))) {
        $searchCriteria['phone'] = trim($_GET['search_phone']);
    }
    
    if (isset($_GET['search_country']) && !empty(trim($_GET['search_country']))) {
        $searchCriteria['country'] = trim($_GET['search_country']);
    }
    
    // Perform search or get all students
    if (!empty($searchCriteria)) {
        $searchService = new SearchService($searchCriteria);
        
        if ($searchService->validate()) {
            $students = $searchService->search();
            $searchSummary = $searchService->getSearchSummary();
        } else {
            $errors = $searchService->getErrors();
            $error = implode(', ', $errors);
        }
    } else {
        $students = Student::getAll();
    }
} catch (RuntimeException $e) {
    $error = 'Error: ' . $e->getMessage();
    $students = [];
} catch (Exception $e) {
    $error = 'Unexpected error: ' . $e->getMessage();
    $students = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - Student Management System</title>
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
                <h2>Student Records</h2>
                
                <!-- Search Form -->
                <form action="view_students.php" method="GET" class="search-form">
                    <div class="form-group">
                        <label for="search_name">Search by Name:</label>
                        <input type="text" id="search_name" name="search_name" placeholder="Enter student name..." value="<?php echo isset($searchCriteria['name']) ? htmlspecialchars($searchCriteria['name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="search_email">Search by Email:</label>
                        <input type="email" id="search_email" name="search_email" placeholder="Enter email address..." value="<?php echo isset($searchCriteria['email']) ? htmlspecialchars($searchCriteria['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="search_phone">Search by Phone:</label>
                        <input type="text" id="search_phone" name="search_phone" placeholder="Enter 10-digit phone number..." value="<?php echo isset($searchCriteria['phone']) ? htmlspecialchars($searchCriteria['phone']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="search_country">Search by Country:</label>
                        <input type="text" id="search_country" name="search_country" placeholder="Enter country..." value="<?php echo isset($searchCriteria['country']) ? htmlspecialchars($searchCriteria['country']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn-submit" style="width: auto; padding: 12px 30px;">Search</button>
                        <?php if (!empty($searchCriteria)): ?>
                            <a href="view_students.php" class="btn-action btn-edit" style="margin-left: 10px;">Clear Search</a>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if (!empty($error)): ?>
                    <div class="message error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($searchSummary)): ?>
                    <div class="message success">
                        Search results for: <?php echo htmlspecialchars($searchSummary); ?>
                    </div>
                <?php endif; ?>

                <!-- Student Records Table -->
                <?php if (!empty($students)): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Profile</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Gender</th>
                                    <th>DOB</th>
                                    <th>Country</th>
                                    <th>Skills</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo $student->getId(); ?></td>
                                        <td>
                                            <?php if (!empty($student->getProfileImage())): ?>
                                                <img src="<?php echo $student->getProfileImage(); ?>" alt="Profile" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #ddd; display: flex; align-items: center; justify-content: center;">N/A</div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $student->getFullName(); ?></td>
                                        <td><?php echo $student->getEmail(); ?></td>
                                        <td><?php echo $student->getPhoneNumber(); ?></td>
                                        <td><?php echo $student->getGender(); ?></td>
                                        <td><?php echo $student->getDateOfBirth(); ?></td>
                                        <td><?php echo $student->getCountry(); ?></td>
                                        <td><?php echo $student->getSkillsString(); ?></td>
                                        <td>
                                            <a href="edit_student.php?id=<?php echo $student->getId(); ?>" class="btn-action btn-edit">Edit</a>
                                            <a href="delete_student.php?id=<?php echo $student->getId(); ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                                            <a href="view_student.php?id=<?php echo $student->getId(); ?>" class="btn-action btn-view">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 20px; text-align: center;">
                        <p>Total Records: <?php echo count($students); ?></p>
                    </div>
                <?php else: ?>
                    <div class="message error-message">
                        <?php if (!empty($searchCriteria)): ?>
                            No students found matching your search criteria.
                        <?php else: ?>
                            No student records found. <a href="index.php">Register a student</a> to get started.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <div style="text-align: center; margin-top: 30px;">
                    <a href="index.php" class="btn-action btn-edit">Register New Student</a>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Student Registration Management System</p>
        </footer>
    </div>
</body>
</html>
