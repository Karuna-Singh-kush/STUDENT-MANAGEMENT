<?php

/**
 * FileUploadService Class
 * Handles file upload operations with proper validation
 */
class FileUploadService
{
    /**
     * @var array Allowed file types
     */
    private array $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    
    /**
     * @var int Maximum file size in bytes (5MB)
     */
    private int $maxSize = 5242880;
    
    /**
     * @var string Upload directory
     */
    private string $uploadDir;
    
    /**
     * @var array Validation errors
     */
    private array $errors = [];
    
    /**
     * Constructor
     * 
     * @param string $uploadDir Directory for file uploads
     */
    public function __construct(string $uploadDir = 'uploads/')
    {
        $this->uploadDir = rtrim($uploadDir, '/') . '/';
        
        // Create upload directory if it doesn't exist
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }
    
    /**
     * Upload file
     * 
     * @param array $file $_FILES array element
     * @param string|null $oldFilePath Old file path to delete (optional)
     * @return string|false File path on success, false on failure
     */
    public function upload(array $file, ?string $oldFilePath = null)
    {
        $this->errors = [];
        
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = 'No file uploaded or upload error occurred';
            return false;
        }
        
        // Validate file
        if (!$this->validateFile($file)) {
            return false;
        }
        
        // Generate unique filename
        $fileExtension = $this->getFileExtension($file['name']);
        $fileName = time() . '_' . $this->generateRandomString(10) . '.' . $fileExtension;
        $targetPath = $this->uploadDir . $fileName;
        
        // Delete old file if provided
        if ($oldFilePath !== null && file_exists($oldFilePath)) {
            unlink($oldFilePath);
        }
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $targetPath;
        }
        
        $this->errors[] = 'Failed to move uploaded file';
        return false;
    }
    
    /**
     * Validate uploaded file
     * 
     * @param array $file File array
     * @return bool True if valid
     */
    private function validateFile(array $file): bool
    {
        // Check file size
        if ($file['size'] > $this->maxSize) {
            $this->errors[] = 'File size exceeds maximum limit of 5MB';
            return false;
        }
        
        // Check file type
        $fileType = mime_content_type($file['tmp_name']);
        if (!in_array($fileType, $this->allowedTypes)) {
            $this->errors[] = 'Invalid file type. Only JPEG, PNG, and GIF files are allowed';
            return false;
        }
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = 'File upload error: ' . $this->getUploadErrorMessage($file['error']);
            return false;
        }
        
        return true;
    }
    
    /**
     * Get file extension
     * 
     * @param string $fileName File name
     * @return string File extension
     */
    private function getFileExtension(string $fileName): string
    {
        return strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    }
    
    /**
     * Generate random string for filename
     * 
     * @param int $length String length
     * @return string Random string
     */
    private function generateRandomString(int $length = 10): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        return $randomString;
    }
    
    /**
     * Get upload error message
     * 
     * @param int $errorCode Upload error code
     * @return string Error message
     */
    private function getUploadErrorMessage(int $errorCode): string
    {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload'
        ];
        
        return $errorMessages[$errorCode] ?? 'Unknown upload error';
    }
    
    /**
     * Get validation errors
     * 
     * @return array Array of error messages
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Delete file
     * 
     * @param string $filePath Path to file
     * @return bool True on success
     */
    public function deleteFile(string $filePath): bool
    {
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        return true;
    }
    
    /**
     * Set allowed file types
     * 
     * @param array $types Array of MIME types
     * @return void
     */
    public function setAllowedTypes(array $types): void
    {
        $this->allowedTypes = $types;
    }
    
    /**
     * Set maximum file size
     * 
     * @param int $size Maximum size in bytes
     * @return void
     */
    public function setMaxSize(int $size): void
    {
        $this->maxSize = $size;
    }
}
