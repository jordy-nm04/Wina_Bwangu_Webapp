<?php
/**
 * Signup Process Handler for Wina Bwangu
 * Secure user registration with validation and security measures
 */

session_start();
require_once '../config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Method not allowed']);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Get form data
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $boothId = $_POST['booth'] ?? '';
    $agreeTerms = isset($_POST['agreeTerms']) && $_POST['agreeTerms'] === 'on';
    
    // Validate input
    $errors = [];
    
    if (empty($firstName)) {
        $errors[] = 'First name is required';
    } elseif (strlen($firstName) < 2 || strlen($firstName) > 50) {
        $errors[] = 'First name must be between 2 and 50 characters';
    }
    
    if (empty($lastName)) {
        $errors[] = 'Last name is required';
    } elseif (strlen($lastName) < 2 || strlen($lastName) > 50) {
        $errors[] = 'Last name must be between 2 and 50 characters';
    }
    
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $errors[] = 'Username must be 3-20 characters and contain only letters, numbers, and underscores';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (!isPasswordStrong($password)) {
        $errors[] = 'Password must be at least 8 characters with uppercase, lowercase, number, and special character';
    }
    
    if (empty($confirmPassword)) {
        $errors[] = 'Password confirmation is required';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($boothId)) {
        $errors[] = 'Booth assignment is required';
    }
    
    if (!$agreeTerms) {
        $errors[] = 'You must agree to the terms and conditions';
    }
    
    if (!empty($errors)) {
        throw new Exception(implode('. ', $errors));
    }
    
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        throw new Exception('Username already exists. Please choose a different username.');
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        throw new Exception('Email address already exists. Please use a different email.');
    }
    
    // Validate booth exists
    $stmt = $pdo->prepare("SELECT booth_id FROM booths WHERE booth_id = ?");
    $stmt->execute([$boothId]);
    if (!$stmt->fetch()) {
        throw new Exception('Invalid booth selected.');
    }
    
    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (
                username, 
                email, 
                password_hash, 
                first_name, 
                last_name, 
                role, 
                booth_id, 
                is_active,
                created_at
            ) VALUES (?, ?, ?, ?, ?, 'agent', ?, 1, NOW())
        ");
        
        $stmt->execute([
            $username,
            $email,
            $passwordHash,
            $firstName,
            $lastName,
            $boothId
        ]);
        
        $userId = $pdo->lastInsertId();
        
        // Log registration
        logRegistration($pdo, $userId, $username, $email, $_SERVER['REMOTE_ADDR']);
        
        $pdo->commit();
        
        // Send welcome email (optional - implement if needed)
        // sendWelcomeEmail($email, $firstName);
        
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully! You can now log in.',
            'user_id' => $userId
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    error_log("Signup error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Check if password meets strength requirements
 */
function isPasswordStrong($password) {
    // At least 8 characters
    if (strlen($password) < 8) {
        return false;
    }
    
    // Contains uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    
    // Contains lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }
    
    // Contains number
    if (!preg_match('/\d/', $password)) {
        return false;
    }
    
    // Contains special character
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        return false;
    }
    
    return true;
}

/**
 * Log user registration
 */
function logRegistration($pdo, $userId, $username, $email, $ip) {
    try {
        // Create login_attempts table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS login_attempts (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NULL,
                ip_address VARCHAR(45) NOT NULL,
                username VARCHAR(100) NULL,
                success BOOLEAN NOT NULL DEFAULT 0,
                attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
            )
        ");
        
        $stmt = $pdo->prepare("
            INSERT INTO login_attempts (user_id, ip_address, username, success, attempt_time) 
            VALUES (?, ?, ?, 1, NOW())
        ");
        $stmt->execute([$userId, $ip, $username]);
    } catch (Exception $e) {
        error_log("Failed to log registration: " . $e->getMessage());
    }
}

/**
 * Send welcome email (placeholder for future implementation)
 */
function sendWelcomeEmail($email, $firstName) {
    // Implementation would go here
    // For now, just log the action
    error_log("Welcome email would be sent to: {$email} for user: {$firstName}");
}
?>

