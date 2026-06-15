<?php

/**
 * DatabaseConnection Class
 * Handles database connection using Singleton pattern
 */
class DatabaseConnection
{
    /**
     * @var DatabaseConnection|null Singleton instance
     */
    private static ?DatabaseConnection $instance = null;
    
    /**
     * @var mysqli Database connection object
     */
    private mysqli $connection;
    
    /**
     * @var string Database host
     */
    private string $host;
    
    /**
     * @var string Database username
     */
    private string $username;
    
    /**
     * @var string Database password
     */
    private string $password;
    
    /**
     * @var string Database name
     */
    private string $database;
    
    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct()
    {
        $this->host = 'localhost';
        $this->username = 'root';
        $this->password = '';
        $this->database = 'student_registration';
        
        $this->connect();
    }
    
    /**
     * Get singleton instance
     * 
     * @return DatabaseConnection
     */
    public static function getInstance(): DatabaseConnection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }
    
    /**
     * Establish database connection
     * 
     * @throws RuntimeException If connection fails
     * @return void
     */
    private function connect(): void
    {
        try {
            $this->connection = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );
            
            if ($this->connection->connect_error) {
                throw new RuntimeException(
                    "Database connection failed: " . $this->connection->connect_error
                );
            }
            
            $this->connection->set_charset("utf8mb4");
        } catch (Exception $e) {
            throw new RuntimeException(
                "Database connection error: " . $e->getMessage()
            );
        }
    }
    
    /**
     * Get database connection
     * 
     * @return mysqli
     */
    public function getConnection(): mysqli
    {
        return $this->connection;
    }
    
    /**
     * Close database connection
     * 
     * @return void
     */
    public function closeConnection(): void
    {
        if (isset($this->connection)) {
            $this->connection->close();
        }
    }
    
    /**
     * Prevent cloning of instance
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization of instance
     */
    public function __wakeup()
    {
        throw new RuntimeException("Cannot unserialize singleton");
    }
}
