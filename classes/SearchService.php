<?php

require_once __DIR__ . '/Student.php';

/**
 * SearchService Class
 * Handles search operations for student records
 */
class SearchService
{
    /**
     * @var array Search criteria
     */
    private array $criteria;
    
    /**
     * @var array Validation errors
     */
    private array $errors;
    
    /**
     * Constructor
     * 
     * @param array $criteria Search criteria
     */
    public function __construct(array $criteria = [])
    {
        $this->criteria = $this->sanitizeCriteria($criteria);
        $this->errors = [];
    }
    
    /**
     * Sanitize search criteria
     * 
     * @param array $criteria Raw criteria
     * @return array Sanitized criteria
     */
    private function sanitizeCriteria(array $criteria): array
    {
        $sanitized = [];
        
        if (isset($criteria['name'])) {
            $sanitized['name'] = $this->sanitizeInput($criteria['name']);
        }
        
        if (isset($criteria['email'])) {
            $sanitized['email'] = $this->sanitizeInput($criteria['email']);
        }
        
        if (isset($criteria['phone'])) {
            $sanitized['phone'] = $this->sanitizeInput($criteria['phone']);
        }
        
        if (isset($criteria['country'])) {
            $sanitized['country'] = $this->sanitizeInput($criteria['country']);
        }
        
        return $sanitized;
    }
    
    /**
     * Sanitize input string
     * 
     * @param string $input Input string
     * @return string Sanitized string
     */
    private function sanitizeInput(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate search criteria
     * 
     * @return bool True if valid
     */
    public function validate(): bool
    {
        $this->errors = [];
        
        // Validate email format if provided
        if (!empty($this->criteria['email'])) {
            if (!filter_var($this->criteria['email'], FILTER_VALIDATE_EMAIL)) {
                $this->errors['email'] = 'Invalid email format';
            }
        }
        
        // Validate phone number format if provided
        if (!empty($this->criteria['phone'])) {
            if (!preg_match('/^\d{10}$/', $this->criteria['phone'])) {
                $this->errors['phone'] = 'Phone number must contain 10 digits';
            }
        }
        
        // Validate name length if provided
        if (!empty($this->criteria['name'])) {
            if (strlen($this->criteria['name']) < 2) {
                $this->errors['name'] = 'Name must be at least 2 characters';
            }
        }
        
        return empty($this->errors);
    }
    
    /**
     * Get validation errors
     * 
     * @return array Array of errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Perform search
     * 
     * @return array Array of Student objects
     * @throws RuntimeException If search fails
     */
    public function search(): array
    {
        if (!$this->validate()) {
            throw new RuntimeException('Invalid search criteria: ' . implode(', ', $this->errors));
        }
        
        try {
            return Student::search($this->criteria);
        } catch (Exception $e) {
            throw new RuntimeException('Search failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Search by name only
     * 
     * @param string $name Student name
     * @return array Array of Student objects
     * @throws RuntimeException If search fails
     */
    public static function searchByName(string $name): array
    {
        $service = new self(['name' => $name]);
        return $service->search();
    }
    
    /**
     * Search by email only
     * 
     * @param string $email Student email
     * @return array Array of Student objects
     * @throws RuntimeException If search fails
     */
    public static function searchByEmail(string $email): array
    {
        $service = new self(['email' => $email]);
        return $service->search();
    }
    
    /**
     * Search by phone number only
     * 
     * @param string $phone Student phone number
     * @return array Array of Student objects
     * @throws RuntimeException If search fails
     */
    public static function searchByPhone(string $phone): array
    {
        $service = new self(['phone' => $phone]);
        return $service->search();
    }
    
    /**
     * Search by country only
     * 
     * @param string $country Student country
     * @return array Array of Student objects
     * @throws RuntimeException If search fails
     */
    public static function searchByCountry(string $country): array
    {
        $service = new self(['country' => $country]);
        return $service->search();
    }
    
    /**
     * Advanced search with multiple criteria
     * 
     * @param array $criteria Search criteria array
     * @return array Array of Student objects
     * @throws RuntimeException If search fails
     */
    public static function advancedSearch(array $criteria): array
    {
        $service = new self($criteria);
        return $service->search();
    }
    
    /**
     * Get search criteria
     * 
     * @return array Current search criteria
     */
    public function getCriteria(): array
    {
        return $this->criteria;
    }
    
    /**
     * Set search criteria
     * 
     * @param array $criteria New criteria
     * @return void
     */
    public function setCriteria(array $criteria): void
    {
        $this->criteria = $this->sanitizeCriteria($criteria);
        $this->errors = [];
    }
    
    /**
     * Check if any criteria is set
     * 
     * @return bool True if criteria is not empty
     */
    public function hasCriteria(): bool
    {
        return !empty($this->criteria);
    }
    
    /**
     * Get search summary
     * 
     * @return string Human-readable search summary
     */
    public function getSearchSummary(): string
    {
        $parts = [];
        
        if (!empty($this->criteria['name'])) {
            $parts[] = "name: '{$this->criteria['name']}'";
        }
        
        if (!empty($this->criteria['email'])) {
            $parts[] = "email: '{$this->criteria['email']}'";
        }
        
        if (!empty($this->criteria['phone'])) {
            $parts[] = "phone: '{$this->criteria['phone']}'";
        }
        
        if (!empty($this->criteria['country'])) {
            $parts[] = "country: '{$this->criteria['country']}'";
        }
        
        if (empty($parts)) {
            return 'No search criteria';
        }
        
        return implode(', ', $parts);
    }
}
