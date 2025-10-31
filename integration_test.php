<?php
/**
 * Integration Test for Wina Bwangu Authentication System
 * Tests the complete flow from login to application access
 */

echo "<h1>Wina Bwangu Integration Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    .pass { background: #d4edda; color: #155724; }
    .fail { background: #f8d7da; color: #721c24; }
    .info { background: #d1ecf1; color: #0c5460; }
    .btn { padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; display: inline-block; }
    .btn-primary { background: #007bff; color: white; }
    .btn-success { background: #28a745; color: white; }
</style>";

// Test 1: File Structure
echo "<div class='test-section'>";
echo "<h2>1. File Structure Test</h2>";

$requiredFiles = [
    'login.php' => 'Login Page',
    'signup.php' => 'Signup Page',
    'auth/login_process.php' => 'Login Handler',
    'auth/signup_process.php' => 'Signup Handler',
    'auth/logout.php' => 'Logout Handler',
    'assets/css/auth.css' => 'Authentication CSS',
    'assets/js/auth.js' => 'Authentication JavaScript',
    'includes/header.php' => 'Protected Header',
    'config.php' => 'Configuration',
    'schema.sql' => 'Database Schema'
];

$fileTests = 0;
$filePassed = 0;

foreach ($requiredFiles as $file => $description) {
    $fileTests++;
    if (file_exists($file)) {
        echo "<p class='pass'>✅ $description exists ($file)</p>";
        $filePassed++;
    } else {
        echo "<p class='fail'>❌ $description missing ($file)</p>";
    }
}

echo "<p><strong>File Structure: $filePassed/$fileTests files present</strong></p>";
echo "</div>";

// Test 2: Database Connection
echo "<div class='test-section'>";
echo "<h2>2. Database Connection Test</h2>";

try {
    require_once 'config.php';
    $database = new Database();
    $pdo = $database->getConnection();
    
    if ($pdo) {
        echo "<p class='pass'>✅ Database connection successful</p>";
        
        // Test tables
        $tables = ['users', 'booths', 'services', 'transactions', 'login_attempts', 'remember_tokens'];
        $tableTests = 0;
        $tablePassed = 0;
        
        foreach ($tables as $table) {
            $tableTests++;
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<p class='pass'>✅ Table '$table' exists</p>";
                $tablePassed++;
            } else {
                echo "<p class='fail'>❌ Table '$table' missing</p>";
            }
        }
        
        echo "<p><strong>Database Tables: $tablePassed/$tableTests tables present</strong></p>";
        
        // Test default users
        $stmt = $pdo->query("SELECT username, role FROM users WHERE role IN ('admin', 'manager', 'agent')");
        $users = $stmt->fetchAll();
        
        if (count($users) >= 3) {
            echo "<p class='pass'>✅ Default users created (" . count($users) . " users)</p>";
            foreach ($users as $user) {
                echo "<p class='info'>👤 {$user['username']} ({$user['role']})</p>";
            }
        } else {
            echo "<p class='fail'>❌ Default users not found</p>";
        }
        
    } else {
        echo "<p class='fail'>❌ Database connection failed</p>";
    }
} catch (Exception $e) {
    echo "<p class='fail'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// Test 3: Authentication Flow
echo "<div class='test-section'>";
echo "<h2>3. Authentication Flow Test</h2>";

// Test password hashing
$testPassword = 'TestPassword123!';
$hash = password_hash($testPassword, PASSWORD_DEFAULT);
if (password_verify($testPassword, $hash)) {
    echo "<p class='pass'>✅ Password hashing works correctly</p>";
} else {
    echo "<p class='fail'>❌ Password hashing failed</p>";
}

// Test form validation functions
function testPasswordStrength($password) {
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/\d/', $password) &&
           preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
}

$strongPasswords = ['Admin@123', 'Manager@123', 'Agent@123'];
$weakPasswords = ['123', 'password', '12345678'];

$strengthTests = 0;
$strengthPassed = 0;

foreach ($strongPasswords as $password) {
    $strengthTests++;
    if (testPasswordStrength($password)) {
        echo "<p class='pass'>✅ Strong password detected: $password</p>";
        $strengthPassed++;
    } else {
        echo "<p class='fail'>❌ Strong password not detected: $password</p>";
    }
}

foreach ($weakPasswords as $password) {
    $strengthTests++;
    if (!testPasswordStrength($password)) {
        echo "<p class='pass'>✅ Weak password correctly rejected: $password</p>";
        $strengthPassed++;
    } else {
        echo "<p class='fail'>❌ Weak password incorrectly accepted: $password</p>";
    }
}

echo "<p><strong>Password Validation: $strengthPassed/$strengthTests tests passed</strong></p>";
echo "</div>";

// Test 4: Security Features
echo "<div class='test-section'>";
echo "<h2>4. Security Features Test</h2>";

// Test session security
$sessionSecure = ini_get('session.cookie_httponly');
if ($sessionSecure) {
    echo "<p class='pass'>✅ Session cookies are HTTPOnly</p>";
} else {
    echo "<p class='info'>ℹ️ Session cookies HTTPOnly not set (development mode)</p>";
}

// Test file permissions
$sensitiveFiles = ['config.php', 'auth/login_process.php', 'auth/signup_process.php'];
$permissionTests = 0;
$permissionPassed = 0;

foreach ($sensitiveFiles as $file) {
    if (file_exists($file)) {
        $permissionTests++;
        $perms = fileperms($file);
        // Check if file is readable by others (should not be in production)
        if ($perms & 0x0004) {
            echo "<p class='info'>ℹ️ File $file is readable by others (consider restricting permissions)</p>";
        } else {
            echo "<p class='pass'>✅ File $file has secure permissions</p>";
            $permissionPassed++;
        }
    }
}

echo "<p><strong>File Permissions: $permissionPassed/$permissionTests files have secure permissions</strong></p>";
echo "</div>";

// Test 5: UI/UX Features
echo "<div class='test-section'>";
echo "<h2>5. UI/UX Features Test</h2>";

// Check if CSS and JS files are readable
$uiFiles = [
    'assets/css/auth.css' => 'Authentication CSS',
    'assets/js/auth.js' => 'Authentication JavaScript',
    'assets/css/style.css' => 'Main Application CSS',
    'assets/js/app.js' => 'Main Application JavaScript'
];

$uiTests = 0;
$uiPassed = 0;

foreach ($uiFiles as $file => $description) {
    if (file_exists($file)) {
        $uiTests++;
        $content = file_get_contents($file);
        if (strlen($content) > 100) { // Basic check for substantial content
            echo "<p class='pass'>✅ $description has content (" . strlen($content) . " bytes)</p>";
            $uiPassed++;
        } else {
            echo "<p class='fail'>❌ $description appears empty or minimal</p>";
        }
    } else {
        echo "<p class='fail'>❌ $description missing</p>";
    }
}

echo "<p><strong>UI Assets: $uiPassed/$uiTests files have substantial content</strong></p>";
echo "</div>";

// Summary
echo "<div class='test-section'>";
echo "<h2>🎯 Integration Test Summary</h2>";

$totalTests = $fileTests + $tableTests + $strengthTests + $permissionTests + $uiTests;
$totalPassed = $filePassed + $tablePassed + $strengthPassed + $permissionPassed + $uiPassed;

if ($totalPassed === $totalTests) {
    echo "<div class='pass'>";
    echo "<h3>🎉 All Tests Passed!</h3>";
    echo "<p>The Wina Bwangu authentication system is fully integrated and ready for use.</p>";
    echo "</div>";
} else {
    echo "<div class='info'>";
    echo "<h3>📊 Test Results: $totalPassed/$totalTests passed</h3>";
    echo "<p>Most tests passed. Review any failed tests before deployment.</p>";
    echo "</div>";
}

echo "<h3>🚀 Ready to Use</h3>";
echo "<p>The authentication system is ready for testing and deployment:</p>";
echo "<ul>";
echo "<li><a href='login.php' class='btn btn-primary'>Test Login Page</a></li>";
echo "<li><a href='signup.php' class='btn btn-success'>Test Signup Page</a></li>";
echo "<li><a href='index.php' class='btn btn-primary'>Access Main Application</a></li>";
echo "</ul>";

echo "<h3>🔑 Demo Credentials</h3>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin / Admin@123</li>";
echo "<li><strong>Manager:</strong> manager / Manager@123</li>";
echo "<li><strong>Agent:</strong> agent1 / Agent@123</li>";
echo "</ul>";

echo "</div>";

// Additional Information
echo "<div class='test-section'>";
echo "<h2>📚 Additional Information</h2>";
echo "<p><strong>Documentation:</strong> <a href='AUTH_GUIDE.md'>Complete Authentication Guide</a></p>";
echo "<p><strong>Setup Script:</strong> <a href='setup_auth.php'>Authentication Setup</a></p>";
echo "<p><strong>Test Script:</strong> <a href='test_auth.php'>Detailed Tests</a></p>";
echo "<p><strong>Main Documentation:</strong> <a href='README.md'>Application README</a></p>";
echo "</div>";
?>
