<?php
/**
 * Logout Handler for Wina Bwangu
 * Secure logout with session cleanup and remember token removal
 */

session_start();
require_once '../config.php';

try {
    // Get user ID before destroying session
    $userId = $_SESSION['user_id'] ?? null;
    
    // Remove remember token if exists
    if ($userId && isset($_COOKIE['remember_token'])) {
        removeRememberToken($userId);
        setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    }
    
    // Log logout
    if ($userId) {
        logLogout($userId, $_SERVER['REMOTE_ADDR']);
    }
    
    // Destroy session
    session_unset();
    session_destroy();
    
    // Redirect to login page
    header('Location: ../login.php?logout=1');
    exit;
    
} catch (Exception $e) {
    error_log("Logout error: " . $e->getMessage());
    // Still redirect even if logging fails
    header('Location: ../login.php?logout=1');
    exit;
}

/**
 * Remove remember token from database
 */
function removeRememberToken($userId) {
    try {
        $database = new Database();
        $pdo = $database->getConnection();
        
        $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE user_id = ?");
        $stmt->execute([$userId]);
    } catch (Exception $e) {
        error_log("Failed to remove remember token: " . $e->getMessage());
    }
}

/**
 * Log user logout
 */
function logLogout($userId, $ip) {
    try {
        $database = new Database();
        $pdo = $database->getConnection();
        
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
            INSERT INTO login_attempts (user_id, ip_address, success, attempt_time) 
            VALUES (?, ?, 2, NOW())
        ");
        $stmt->execute([$userId, $ip]);
    } catch (Exception $e) {
        error_log("Failed to log logout: " . $e->getMessage());
    }
}
?>

