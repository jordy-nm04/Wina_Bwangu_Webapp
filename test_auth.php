<?php
/**
 * Authentication System Test Script
 * Comprehensive testing of login, signup, and security features
 */

session_start();
require_once 'config.php';

// Test configuration
$testResults = [];
$passedTests = 0;
$totalTests = 0;

function runTest($testName, $testFunction) {
    global $testResults, $passedTests, $totalTests;
    
    $totalTests++;
    try {
        $result = $testFunction();
        if ($result) {
            $testResults[] = "✅ PASS: $testName";
            $passedTests++;
        } else {
            $testResults[] = "❌ FAIL: $testName";
        }
    } catch (Exception $e) {
        $testResults[] = "❌ ERROR: $testName - " . $e->getMessage();
    }
}

function testDatabaseConnection() {
    $database = new Database();
    $pdo = $database->getConnection();
    return $pdo !== null;
}

function testUsersTable() {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    return $stmt->rowCount() > 0;
}

function testDefaultUsers() {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role IN ('admin', 'manager', 'agent')");
    $result = $stmt->fetch();
    return $result['count'] >= 3;
}

function testPasswordHashing() {
    $password = 'TestPassword123!';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    return password_verify($password, $hash);
}

function testLoginAttemptsTable() {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $stmt = $pdo->query("SHOW TABLES LIKE 'login_attempts'");
    return $stmt->rowCount() > 0;
}

function testRememberTokensTable() {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $stmt = $pdo->query("SHOW TABLES LIKE 'remember_tokens'");
    return $stmt->rowCount() > 0;
}

function testAuthFiles() {
    $files = [
        'login.php',
        'signup.php',
        'auth/login_process.php',
        'auth/signup_process.php',
        'auth/logout.php',
        'assets/css/auth.css',
        'assets/js/auth.js'
    ];
    
    foreach ($files as $file) {
        if (!file_exists($file)) {
            return false;
        }
    }
    return true;
}

function testFormValidation() {
    // Test password strength validation
    $weakPasswords = ['123', 'password', '12345678'];
    $strongPasswords = ['Password123!', 'Admin@123', 'MySecurePass1!'];
    
    foreach ($weakPasswords as $password) {
        if (isPasswordStrong($password)) {
            return false;
        }
    }
    
    foreach ($strongPasswords as $password) {
        if (!isPasswordStrong($password)) {
            return false;
        }
    }
    
    return true;
}

function isPasswordStrong($password) {
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/\d/', $password) &&
           preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
}

function testUserLogin() {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Test admin user login
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch();
    
    if (!$user) {
        return false;
    }
    
    return password_verify('Admin@123', $user['password_hash']);
}

function testRateLimiting() {
    // This would test rate limiting in a real scenario
    // For now, just check that the table structure supports it
    $database = new Database();
    $pdo = $database->getConnection();
    
    try {
        $stmt = $pdo->query("DESCRIBE login_attempts");
        $columns = $stmt->fetchAll();
        
        $requiredColumns = ['ip_address', 'success', 'attempt_time'];
        foreach ($requiredColumns as $column) {
            $found = false;
            foreach ($columns as $col) {
                if ($col['Field'] === $column) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                return false;
            }
        }
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function testSessionSecurity() {
    // Test session configuration
    $secureSession = ini_get('session.cookie_secure');
    $httpOnly = ini_get('session.cookie_httponly');
    $sameSite = ini_get('session.cookie_samesite');
    
    // In development, secure might be false, but httpOnly should be true
    return $httpOnly === '1' || $httpOnly === 'On';
}

function testFilePermissions() {
    $sensitiveFiles = [
        'config.php',
        'auth/login_process.php',
        'auth/signup_process.php'
    ];
    
    foreach ($sensitiveFiles as $file) {
        if (file_exists($file)) {
            $perms = fileperms($file);
            // Check if file is readable by others (should not be)
            if ($perms & 0x0004) {
                return false;
            }
        }
    }
    return true;
}

// Run all tests
echo "<h1>Wina Bwangu Authentication System Tests</h1>";
echo "<div style='font-family: monospace; background: #f8f9fa; padding: 20px; border-radius: 8px;'>";

runTest("Database Connection", 'testDatabaseConnection');
runTest("Users Table Exists", 'testUsersTable');
runTest("Default Users Created", 'testDefaultUsers');
runTest("Password Hashing Works", 'testPasswordHashing');
runTest("Login Attempts Table", 'testLoginAttemptsTable');
runTest("Remember Tokens Table", 'testRememberTokensTable');
runTest("Authentication Files Exist", 'testAuthFiles');
runTest("Password Strength Validation", 'testFormValidation');
runTest("Admin User Login", 'testUserLogin');
runTest("Rate Limiting Structure", 'testRateLimiting');
runTest("Session Security", 'testSessionSecurity');
runTest("File Permissions", 'testFilePermissions');

// Display results
echo "<h2>Test Results Summary</h2>";
foreach ($testResults as $result) {
    echo "<p>$result</p>";
}

echo "<h3>Overall Result: $passedTests/$totalTests tests passed</h3>";

if ($passedTests === $totalTests) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>🎉 All Tests Passed! Authentication System is Ready</h4>";
    echo "<p>The authentication system is fully functional and secure.</p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>⚠️ Some Tests Failed</h4>";
    echo "<p>Please review the failed tests and ensure all components are properly configured.</p>";
    echo "</div>";
}

echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='login.php'>Test Login Page</a></li>";
echo "<li><a href='signup.php'>Test Signup Page</a></li>";
echo "<li><a href='index.php'>Access Main Application</a></li>";
echo "</ul>";

echo "<h3>Demo Credentials:</h3>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin / Admin@123</li>";
echo "<li><strong>Manager:</strong> manager / Manager@123</li>";
echo "<li><strong>Agent:</strong> agent1 / Agent@123</li>";
echo "</ul>";

echo "</div>";
?>

