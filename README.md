# Student Registration Management System

A complete Student Registration Management System built with PHP, HTML, CSS, JavaScript, and MySQL Database.

## Features

- **Student Registration**: Register new students with comprehensive information
- **CRUD Operations**: Create, Read, Update, and Delete student records
- **Advanced Search**: Search students by name, email, phone number, or country with multiple criteria support
- **Form Validation**: Client-side and server-side validation for all fields
- **Image Upload**: Secure profile image upload with file validation
- **Responsive Design**: Mobile-friendly interface with modern styling
- **Object-Oriented Architecture**: Clean OOP design following PHP coding standards (PSR-12)
- **Error Handling**: Comprehensive exception handling and validation

## Requirements

- PHP 7.0 or higher
- MySQL 5.6 or higher
- Apache/Nginx web server
- Web browser (Chrome, Firefox, Safari, Edge)

## Installation

### 1. Setup Database

1. Open your MySQL database management tool (phpMyAdmin, MySQL Workbench, or command line)
2. Create a new database named `student_registration`
3. Import the `database.sql` file to create the required table structure

**Using Command Line:**
```bash
mysql -u root -p < database.sql
```

**Using phpMyAdmin:**
- Open phpMyAdmin
- Create a new database named `student_registration`
- Select the database
- Click on "Import" tab
- Choose the `database.sql` file
- Click "Go"

### 2. Configure Database Connection

Open `classes/DatabaseConnection.php` and update the database credentials if needed:

```php
private string $host = 'localhost';
private string $username = 'root';
private string $password = ''; // Your MySQL password
private string $database = 'student_registration';
```

### 3. Setup File Permissions

Ensure the `uploads` directory has write permissions:

```bash
chmod 777 uploads
```

On Windows, this is typically not required as permissions are handled differently.

### 4. Deploy to Web Server

Place all files in your web server's document root:
- XAMPP: `C:\xampp\htdocs\student\`
- WAMP: `C:\wamp64\www\student\`
- Linux Apache: `/var/www/html/student/`

## Project Structure

```
STUDENT/
├── classes/
│   ├── DatabaseConnection.php    # Database connection (Singleton pattern)
│   ├── Student.php                # Student model class
│   ├── SearchService.php          # Search functionality service
│   └── FileUploadService.php      # File upload handling service
├── config.php              # Legacy database configuration (deprecated)
├── database.sql            # Database schema
├── index.php               # Registration form
├── register.php            # Form submission handler (OOP)
├── view_students.php       # View all students with advanced search (OOP)
├── view_student.php        # View individual student details (OOP)
├── edit_student.php        # Edit student information (OOP)
├── delete_student.php      # Delete student record (OOP)
├── css/
│   └── style.css          # Stylesheet
├── js/
│   └── validation.js      # JavaScript validation
├── uploads/               # Profile image uploads directory
└── README.md              # This file
```

## Usage

### Register a Student

1. Navigate to `index.php` in your browser
2. Fill in the registration form with student details
3. Upload a profile image (optional)
4. Click "Register Student"
5. The form will validate all fields before submission

### View Students

1. Click "View Students" in the navigation
2. All registered students will be displayed in a table
3. Use the advanced search form to filter students by:
   - Name
   - Email
   - Phone Number
   - Country
4. You can combine multiple search criteria for precise results

### Edit Student

1. From the student list, click "Edit" on any student record
2. Modify the student information
3. Click "Update Student" to save changes

### Delete Student

1. From the student list, click "Delete" on any student record
2. Confirm the deletion action
3. The student record and associated profile image will be removed

## Form Fields

| Field Name | Input Type | Required |
|------------|------------|----------|
| Full Name | Text | Yes |
| Email Address | Email | Yes |
| Phone Number | Number | Yes |
| Gender | Radio Button | Yes |
| Date of Birth | Date | Yes |
| Country | Dropdown | Yes |
| Skills | Checkbox | No |
| Address | Textarea | No |
| Profile Image | File Upload | No |

## Validation Rules

### JavaScript Validation (Client-side)

- **Full Name**: Cannot be empty, minimum 2 characters
- **Email**: Must be valid email format
- **Phone Number**: Must contain exactly 10 digits
- **Country**: Must be selected
- **Gender**: Must be selected
- **Date of Birth**: Cannot be in the future
- **Profile Image**: Must be valid image file (JPEG, PNG, GIF), max 5MB

### PHP Validation (Server-side)

All client-side validations are repeated on the server for security.

## Security Features

- **SQL Injection Prevention**: Uses prepared statements for all database operations
- **XSS Prevention**: Output is escaped using `htmlspecialchars()`
- **File Upload Security**: 
  - File type validation
  - File size limit (5MB)
  - Secure file naming with timestamps
- **Input Sanitization**: All inputs are trimmed and validated

## OOP Architecture

The system follows Object-Oriented Programming principles with clean, maintainable code:

### Classes

#### DatabaseConnection (Singleton Pattern)
- Manages database connections using Singleton pattern
- Ensures only one database connection exists throughout the application
- Handles connection errors with proper exception handling

#### Student (Model Class)
- Represents a student entity with properties and methods
- Handles CRUD operations (Create, Read, Update, Delete)
- Includes data validation methods
- Provides getter and setter methods for encapsulation
- Static methods for finding students by ID, email, or search criteria

#### SearchService (Service Class)
- Handles search operations with multiple criteria
- Validates search parameters
- Provides flexible search by name, email, phone, or country
- Returns search results as Student objects

#### FileUploadService (Service Class)
- Manages file upload operations
- Validates file types and sizes
- Handles secure file naming
- Manages file deletion when updating/deleting records

### Design Patterns Used

- **Singleton Pattern**: DatabaseConnection class ensures single instance
- **Service Layer Pattern**: SearchService and FileUploadService separate business logic
- **Model Pattern**: Student class represents data entity
- **Dependency Injection**: Classes receive dependencies through constructors

### PHP Coding Standards

- Follows PSR-12 coding standards
- Uses type hints for parameters and return types
- Implements proper exception handling
- Uses PHPDoc comments for documentation
- Follows SOLID principles

### Error Handling

- Comprehensive try-catch blocks for exception handling
- Custom error messages for user feedback
- Proper logging of errors (can be extended)
- Graceful degradation on errors

## Browser Compatibility

- Chrome (latest version)
- Firefox (latest version)
- Safari (latest version)
- Edge (latest version)
- Mobile browsers

## Troubleshooting

### Database Connection Error

If you see "Connection failed", check:
1. MySQL server is running
2. Database credentials in `config.php` are correct
3. Database `student_registration` exists

### File Upload Error

If image upload fails:
1. Check `uploads` directory exists and has write permissions
2. Verify PHP upload settings in `php.ini`:
   - `upload_max_filesize`
   - `post_max_size`
3. Ensure image file is valid (JPEG, PNG, GIF)

### Blank Page

If you see a blank page:
1. Enable PHP error reporting in `config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
2. Check web server error logs

## License

This project is open source and available for educational purposes.

## Author

Student Registration Management System - 2024
