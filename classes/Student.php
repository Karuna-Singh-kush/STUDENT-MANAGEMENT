<?php

require_once __DIR__ . '/DatabaseConnection.php';

/**
 * Student Class
 * Handles student data operations using OOP principles
 */
class Student
{
    /**
     * @var int Student ID
     */
    private int $id;
    
    /**
     * @var string Full name
     */
    private string $fullName;
    
    /**
     * @var string Email address
     */
    private string $email;
    
    /**
     * @var string Phone number
     */
    private string $phoneNumber;
    
    /**
     * @var string Gender
     */
    private string $gender;
    
    /**
     * @var string Date of birth
     */
    private string $dateOfBirth;
    
    /**
     * @var string Country
     */
    private string $country;
    
    /**
     * @var array Skills
     */
    private array $skills;
    
    /**
     * @var string Address
     */
    private string $address;
    
    /**
     * @var string Profile image path
     */
    private string $profileImage;
    
    /**
     * @var string Created timestamp
     */
    private string $createdAt;
    
    /**
     * @var string Updated timestamp
     */
    private string $updatedAt;
    
    /**
     * @var mysqli Database connection
     */
    private mysqli $db;
    
    /**
     * Constructor
     * 
     * @param array $data Student data array
     * @throws RuntimeException If database connection fails
     */
    public function __construct(array $data = [])
    {
        $dbConnection = DatabaseConnection::getInstance();
        $this->db = $dbConnection->getConnection();
        
        if (!empty($data)) {
            $this->hydrate($data);
        }
    }
    
    /**
     * Hydrate object with data
     * 
     * @param array $data Student data
     * @return void
     */
    private function hydrate(array $data): void
    {
        $this->id = (int)($data['id'] ?? 0);
        $this->fullName = $this->sanitizeString($data['full_name'] ?? '');
        $this->email = $this->sanitizeString($data['email'] ?? '');
        $this->phoneNumber = $this->sanitizeString($data['phone_number'] ?? '');
        $this->gender = $this->sanitizeString($data['gender'] ?? '');
        $this->dateOfBirth = $this->sanitizeString($data['date_of_birth'] ?? '');
        $this->country = $this->sanitizeString($data['country'] ?? '');
        $this->address = $this->sanitizeString($data['address'] ?? '');
        $this->profileImage = $this->sanitizeString($data['profile_image'] ?? '');
        $this->createdAt = $data['created_at'] ?? '';
        $this->updatedAt = $data['updated_at'] ?? '';
        
        // Parse skills string to array
        if (isset($data['skills']) && !empty($data['skills'])) {
            $this->skills = array_map('trim', explode(', ', $data['skills']));
        } else {
            $this->skills = [];
        }
    }
    
    /**
     * Sanitize string input
     * 
     * @param string $input Input string
     * @return string Sanitized string
     */
    private function sanitizeString(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Get student by ID
     * 
     * @param int $id Student ID
     * @return Student|null Student object or null if not found
     * @throws RuntimeException If query fails
     */
    public static function findById(int $id): ?self
    {
        $dbConnection = DatabaseConnection::getInstance();
        $db = $dbConnection->getConnection();
        
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $db->prepare($sql);
        
        if (!$stmt) {
            throw new RuntimeException("Failed to prepare statement: " . $db->error);
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            return null;
        }
        
        $studentData = $result->fetch_assoc();
        $stmt->close();
        
        return new self($studentData);
    }
    
    /**
     * Get all students
     * 
     * @param string $orderBy Order by column
     * @param string $order Order direction (ASC/DESC)
     * @return array Array of Student objects
     * @throws RuntimeException If query fails
     */
    public static function getAll(string $orderBy = 'created_at', string $order = 'DESC'): array
    {
        $dbConnection = DatabaseConnection::getInstance();
        $db = $dbConnection->getConnection();
        
        $allowedColumns = ['id', 'full_name', 'email', 'country', 'created_at'];
        $allowedOrders = ['ASC', 'DESC'];
        
        if (!in_array($orderBy, $allowedColumns)) {
            $orderBy = 'created_at';
        }
        
        if (!in_array(strtoupper($order), $allowedOrders)) {
            $order = 'DESC';
        }
        
        $sql = "SELECT * FROM students ORDER BY $orderBy $order";
        $result = $db->query($sql);
        
        if (!$result) {
            throw new RuntimeException("Query failed: " . $db->error);
        }
        
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = new self($row);
        }
        
        $result->free();
        
        return $students;
    }
    
    /**
     * Search students by multiple criteria
     * 
     * @param array $criteria Search criteria (name, email, phone, country)
     * @return array Array of Student objects
     * @throws RuntimeException If query fails
     */
    public static function search(array $criteria): array
    {
        $dbConnection = DatabaseConnection::getInstance();
        $db = $dbConnection->getConnection();
        
        $conditions = [];
        $params = [];
        $types = '';
        
        // Build search conditions
        if (!empty($criteria['name'])) {
            $conditions[] = "full_name LIKE ?";
            $params[] = '%' . $criteria['name'] . '%';
            $types .= 's';
        }
        
        if (!empty($criteria['email'])) {
            $conditions[] = "email LIKE ?";
            $params[] = '%' . $criteria['email'] . '%';
            $types .= 's';
        }
        
        if (!empty($criteria['phone'])) {
            $conditions[] = "phone_number LIKE ?";
            $params[] = '%' . $criteria['phone'] . '%';
            $types .= 's';
        }
        
        if (!empty($criteria['country'])) {
            $conditions[] = "country LIKE ?";
            $params[] = '%' . $criteria['country'] . '%';
            $types .= 's';
        }
        
        // If no criteria, return all students
        if (empty($conditions)) {
            return self::getAll();
        }
        
        $whereClause = implode(' OR ', $conditions);
        $sql = "SELECT * FROM students WHERE $whereClause ORDER BY created_at DESC";
        
        $stmt = $db->prepare($sql);
        
        if (!$stmt) {
            throw new RuntimeException("Failed to prepare statement: " . $db->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = new self($row);
        }
        
        $stmt->close();
        
        return $students;
    }
    
    /**
     * Save student to database
     * 
     * @return bool True if successful
     * @throws RuntimeException If save fails
     */
    public function save(): bool
    {
        $skillsString = implode(', ', $this->skills);
        
        if ($this->id > 0) {
            // Update existing student
            $sql = "UPDATE students SET 
                    full_name = ?, 
                    email = ?, 
                    phone_number = ?, 
                    gender = ?, 
                    date_of_birth = ?, 
                    country = ?, 
                    skills = ?, 
                    address = ?, 
                    profile_image = ? 
                    WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            
            if (!$stmt) {
                throw new RuntimeException("Failed to prepare statement: " . $this->db->error);
            }
            
            $stmt->bind_param(
                "sssssssssi",
                $this->fullName,
                $this->email,
                $this->phoneNumber,
                $this->gender,
                $this->dateOfBirth,
                $this->country,
                $skillsString,
                $this->address,
                $this->profileImage,
                $this->id
            );
        } else {
            // Insert new student
            $sql = "INSERT INTO students (full_name, email, phone_number, gender, date_of_birth, country, skills, address, profile_image) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            
            if (!$stmt) {
                throw new RuntimeException("Failed to prepare statement: " . $this->db->error);
            }
            
            $stmt->bind_param(
                "sssssssss",
                $this->fullName,
                $this->email,
                $this->phoneNumber,
                $this->gender,
                $this->dateOfBirth,
                $this->country,
                $skillsString,
                $this->address,
                $this->profileImage
            );
        }
        
        $result = $stmt->execute();
        $stmt->close();
        
        if (!$result) {
            throw new RuntimeException("Failed to save student: " . $this->db->error);
        }
        
        if ($this->id === 0) {
            $this->id = (int)$this->db->insert_id;
        }
        
        return true;
    }
    
    /**
     * Delete student from database
     * 
     * @return bool True if successful
     * @throws RuntimeException If delete fails
     */
    public function delete(): bool
    {
        // Delete profile image if exists
        if (!empty($this->profileImage) && file_exists($this->profileImage)) {
            unlink($this->profileImage);
        }
        
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if (!$stmt) {
            throw new RuntimeException("Failed to prepare statement: " . $this->db->error);
        }
        
        $stmt->bind_param("i", $this->id);
        $result = $stmt->execute();
        $stmt->close();
        
        if (!$result) {
            throw new RuntimeException("Failed to delete student: " . $this->db->error);
        }
        
        return true;
    }
    
    /**
     * Validate student data
     * 
     * @return array Array of validation errors (empty if valid)
     */
    public function validate(): array
    {
        $errors = [];
        
        // Validate full name
        if (empty($this->fullName)) {
            $errors['full_name'] = 'Full name is required';
        } elseif (strlen($this->fullName) < 2) {
            $errors['full_name'] = 'Full name must be at least 2 characters';
        }
        
        // Validate email
        if (empty($this->email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        // Validate phone number
        if (empty($this->phoneNumber)) {
            $errors['phone_number'] = 'Phone number is required';
        } elseif (!preg_match('/^\d{10}$/', $this->phoneNumber)) {
            $errors['phone_number'] = 'Phone number must contain 10 digits';
        }
        
        // Validate gender
        if (empty($this->gender)) {
            $errors['gender'] = 'Gender is required';
        } elseif (!in_array($this->gender, ['Male', 'Female', 'Other'])) {
            $errors['gender'] = 'Invalid gender value';
        }
        
        // Validate date of birth
        if (empty($this->dateOfBirth)) {
            $errors['date_of_birth'] = 'Date of birth is required';
        } else {
            $dob = new DateTime($this->dateOfBirth);
            $today = new DateTime();
            if ($dob > $today) {
                $errors['date_of_birth'] = 'Date of birth cannot be in the future';
            }
        }
        
        // Validate country
        if (empty($this->country)) {
            $errors['country'] = 'Country is required';
        }
        
        return $errors;
    }
    
    /**
     * Check if email already exists (for unique validation)
     * 
     * @param string $email Email to check
     * @param int|null $excludeId Student ID to exclude from check
     * @return bool True if email exists
     */
    public static function emailExists(string $email, ?int $excludeId = null): bool
    {
        $dbConnection = DatabaseConnection::getInstance();
        $db = $dbConnection->getConnection();
        
        if ($excludeId !== null) {
            $sql = "SELECT id FROM students WHERE email = ? AND id != ?";
            $stmt = $db->prepare($sql);
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $sql = "SELECT id FROM students WHERE email = ?";
            $stmt = $db->prepare($sql);
            $stmt->bind_param("s", $email);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }
    
    // Getters
    public function getId(): int
    {
        return $this->id;
    }
    
    public function getFullName(): string
    {
        return $this->fullName;
    }
    
    public function getEmail(): string
    {
        return $this->email;
    }
    
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    
    public function getGender(): string
    {
        return $this->gender;
    }
    
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    
    public function getCountry(): string
    {
        return $this->country;
    }
    
    public function getSkills(): array
    {
        return $this->skills;
    }
    
    public function getSkillsString(): string
    {
        return implode(', ', $this->skills);
    }
    
    public function getAddress(): string
    {
        return $this->address;
    }
    
    public function getProfileImage(): string
    {
        return $this->profileImage;
    }
    
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    
    // Setters
    public function setFullName(string $fullName): void
    {
        $this->fullName = $this->sanitizeString($fullName);
    }
    
    public function setEmail(string $email): void
    {
        $this->email = $this->sanitizeString($email);
    }
    
    public function setPhoneNumber(string $phoneNumber): void
    {
        $this->phoneNumber = $this->sanitizeString($phoneNumber);
    }
    
    public function setGender(string $gender): void
    {
        $this->gender = $this->sanitizeString($gender);
    }
    
    public function setDateOfBirth(string $dateOfBirth): void
    {
        $this->dateOfBirth = $this->sanitizeString($dateOfBirth);
    }
    
    public function setCountry(string $country): void
    {
        $this->country = $this->sanitizeString($country);
    }
    
    public function setSkills(array $skills): void
    {
        $this->skills = array_map('trim', $skills);
    }
    
    public function setAddress(string $address): void
    {
        $this->address = $this->sanitizeString($address);
    }
    
    public function setProfileImage(string $profileImage): void
    {
        $this->profileImage = $this->sanitizeString($profileImage);
    }
    
    /**
     * Convert student to array
     * 
     * @return array Student data as array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->fullName,
            'email' => $this->email,
            'phone_number' => $this->phoneNumber,
            'gender' => $this->gender,
            'date_of_birth' => $this->dateOfBirth,
            'country' => $this->country,
            'skills' => $this->getSkillsString(),
            'address' => $this->address,
            'profile_image' => $this->profileImage,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt
        ];
    }
}
