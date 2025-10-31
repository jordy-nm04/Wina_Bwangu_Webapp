<?php
/**
 * Login Process Handler for Wina Bwangu
 * Secure authentication with brute force protection and session management
 */

session_start();
require_once '../config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Get form data
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['rememberMe']) && $_POST['rememberMe'] === 'on';
    
    // Validate input
    if (empty($username) || empty($password)) {
        throw new Exception('Username and password are required');
    }
    
    // Rate limiting check
    if (!checkRateLimit($pdo, $_SERVER['REMOTE_ADDR'])) {
        throw new Exception('Too many login attempts. Please try again later.');
    }
    
    // Find user by username or email
    $stmt = $pdo->prepare("
        SELECT 
            u.user_id, 
            u.username, 
            u.email, 
            u.password_hash, 
            u.first_name, 
            u.last_name, 
            u.role, 
            u.booth_id, 
            u.is_active,
            u.failed_login_attempts,
            u.locked_until,
            b.booth_name,
            b.location
        FROM users u
        LEFT JOIN booths b ON u.booth_id = b.booth_id
        WHERE (u.username = ? OR u.email = ?) 
        AND u.is_active = 1
    ");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if (!$user) {
        // Log failed attempt
        logFailedAttempt($pdo, $_SERVER['REMOTE_ADDR'], $username);
        throw new Exception('Invalid username or password');
    }
    
    // Check if account is locked
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $lockTime = date('Y-m-d H:i:s', strtotime($user['locked_until']));
        throw new Exception("Account is locked until {$lockTime}. Please try again later.");
    }
    
    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        // Increment failed login attempts
        incrementFailedAttempts($pdo, $user['user_id'], $user['failed_login_attempts']);
        logFailedAttempt($pdo, $_SERVER['REMOTE_ADDR'], $username);
        throw new Exception('Invalid username or password');
    }
    
    // Reset failed login attempts on successful login
    resetFailedAttempts($pdo, $user['user_id']);
    
    // Update last login
    updateLastLogin($pdo, $user['user_id']);
    
    // Create session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['booth_id'] = $user['booth_id'];
    $_SESSION['booth_name'] = $user['booth_name'];
    $_SESSION['location'] = $user['location'];
    $_SESSION['login_time'] = time();
    
    // Set remember me cookie if requested
    if ($rememberMe) {
        $token = generateRememberToken();
        setRememberToken($pdo, $user['user_id'], $token);
        
        $cookieValue = base64_encode($user['user_id'] . ':' . $token);
        setcookie('remember_token', $cookieValue, time() + (30 * 24 * 60 * 60), '/', '', false, true); // 30 days
    }
    
    // Log successful login
    logSuccessfulLogin($pdo, $user['user_id'], $_SERVER['REMOTE_ADDR']);
    
    // Determine redirect URL based on role
    $redirectUrl = getRedirectUrl($user['role']);
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful!',
        'redirect' => $redirectUrl,
        'user' => [
            'username' => $user['username'],
            'role' => $user['role'],
            'booth_name' => $user['booth_name']
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Check rate limiting for IP address
 */
function checkRateLimit($pdo, $ip) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as attempt_count 
        FROM login_attempts 
        WHERE ip_address = ? 
        AND attempt_time > DATE_SUB(NOW(), INTERVAL 10 MINUTE)
        AND success = 0
    ");
    $stmt->execute([$ip]);
    $result = $stmt->fetch();
    
    return $result['attempt_count'] < 10; // Max 10 attempts per 10 minutes
}

/**
 * Log failed login attempt
 */
function logFailedAttempt($pdo, $ip, $username) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO login_attempts (ip_address, username, success, attempt_time) 
            VALUES (?, ?, 0, NOW())
        ");
        $stmt->execute([$ip, $username]);
    } catch (Exception $e) {
        error_log("Failed to log login attempt: " . $e->getMessage());
    }
}

/**
 * Log successful login
 */
function logSuccessfulLogin($pdo, $userId, $ip) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO login_attempts (user_id, ip_address, success, attempt_time) 
            VALUES (?, ?, 1, NOW())
        ");
        $stmt->execute([$userId, $ip]);
    } catch (Exception $e) {
        error_log("Failed to log successful login: " . $e->getMessage());
    }
}

/**
 * Increment failed login attempts and lock account if necessary
 */
function incrementFailedAttempts($pdo, $userId, $currentAttempts) {
    $newAttempts = $currentAttempts + 1;
    $lockedUntil = null;
    
    // Lock account after 5 failed attempts for 30 minutes
    if ($newAttempts >= 5) {
        $lockedUntil = date('Y-m-d H:i:s', time() + (30 * 60));
    }
    
    $stmt = $pdo->prepare("
        UPDATE users 
        SET failed_login_attempts = ?, locked_until = ? 
        WHERE user_id = ?
    ");
    $stmt->execute([$newAttempts, $lockedUntil, $userId]);
}

/**
 * Reset failed login attempts
 */
function resetFailedAttempts($pdo, $userId) {
    $stmt = $pdo->prepare("
        UPDATE users 
        SET failed_login_attempts = 0, locked_until = NULL 
        WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
}

/**
 * Update last login timestamp
 */
function updateLastLogin($pdo, $userId) {
    $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
    $stmt->execute([$userId]);
}

/**
 * Generate remember token
 */
function generateRememberToken() {
    return bin2hex(random_bytes(32));
}

/**
 * Set remember token in database
 */
function setRememberToken($pdo, $userId, $token) {
    $tokenHash = password_hash($token, PASSWORD_DEFAULT);
    $expiresAt = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // 30 days
    
    $stmt = $pdo->prepare("
        INSERT INTO remember_tokens (user_id, token_hash, expires_at) 
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        token_hash = VALUES(token_hash), 
        expires_at = VALUES(expires_at)
    ");
    $stmt->execute([$userId, $tokenHash, $expiresAt]);
}

/**
 * Get redirect URL based on user role
 */
function getRedirectUrl($role) {
    switch ($role) {
        case 'admin':
            return 'index.php?page=dashboard';
        case 'manager':
            return 'index.php?page=dashboard';
        case 'agent':
        default:
            return 'index.php?page=transaction';
    }
}
?>

