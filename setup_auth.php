<?php
/**
 * Authentication Setup Script for Wina Bwangu
 * This script sets up the authentication system and creates default users
 */

require_once 'config.php';

echo "<h2>Wina Bwangu Authentication Setup</h2>";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "<p>✅ Database connection successful</p>";
    
    // Check if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Users table exists</p>";
        
        // Check if default users exist
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            echo "<p>✅ Default users already exist ({$result['count']} users)</p>";
        } else {
            echo "<p>⚠️ No users found. Creating default users...</p>";
            createDefaultUsers($pdo);
        }
    } else {
        echo "<p>❌ Users table not found. Please run the schema.sql file first.</p>";
        exit;
    }
    
    // Check authentication tables
    $tables = ['login_attempts', 'remember_tokens'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p>✅ $table table exists</p>";
        } else {
            echo "<p>⚠️ Creating $table table...</p>";
            createAuthTable($pdo, $table);
        }
    }
    
    // Test authentication endpoints
    echo "<h3>Testing Authentication Endpoints</h3>";
    testAuthEndpoints();
    
    echo "<h3>Setup Complete!</h3>";
    echo "<p><strong>Demo Credentials:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin / Admin@123</li>";
    echo "<li><strong>Manager:</strong> manager / Manager@123</li>";
    echo "<li><strong>Agent:</strong> agent1 / Agent@123</li>";
    echo "</ul>";
    echo "<p><a href='login.php' class='btn btn-primary'>Go to Login Page</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

function createDefaultUsers($pdo) {
    // Create default users with hashed passwords
    $users = [
        [
            'username' => 'admin',
            'email' => 'admin@winabwangu.co.zm',
            'password' => 'Admin@123',
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'role' => 'admin',
            'booth_id' => null
        ],
        [
            'username' => 'manager',
            'email' => 'manager@winabwangu.co.zm',
            'password' => 'Manager@123',
            'first_name' => 'Booth',
            'last_name' => 'Manager',
            'role' => 'manager',
            'booth_id' => null
        ],
        [
            'username' => 'agent1',
            'email' => 'agent1@winabwangu.co.zm',
            'password' => 'Agent@123',
            'first_name' => 'Mobile',
            'last_name' => 'Agent',
            'role' => 'agent',
            'booth_id' => 1
        ]
    ];
    
    foreach ($users as $user) {
        $passwordHash = password_hash($user['password'], PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (
                username, 
                email, 
                password_hash, 
                first_name, 
                last_name, 
                role, 
                booth_id, 
                is_active
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 1)
        ");
        
        $stmt->execute([
            $user['username'],
            $user['email'],
            $passwordHash,
            $user['first_name'],
            $user['last_name'],
            $user['role'],
            $user['booth_id']
        ]);
        
        echo "<p>✅ Created user: {$user['username']}</p>";
    }
}

function createAuthTable($pdo, $tableName) {
    switch ($tableName) {
        case 'login_attempts':
            $pdo->exec("
                CREATE TABLE login_attempts (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    user_id INT NULL,
                    ip_address VARCHAR(45) NOT NULL,
                    username VARCHAR(100) NULL,
                    success BOOLEAN NOT NULL DEFAULT 0,
                    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
                )
            ");
            $pdo->exec("CREATE INDEX idx_login_attempts_ip ON login_attempts(ip_address)");
            $pdo->exec("CREATE INDEX idx_login_attempts_user ON login_attempts(user_id)");
            $pdo->exec("CREATE INDEX idx_login_attempts_time ON login_attempts(attempt_time)");
            break;
            
        case 'remember_tokens':
            $pdo->exec("
                CREATE TABLE remember_tokens (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    user_id INT NOT NULL,
                    token_hash VARCHAR(255) NOT NULL,
                    expires_at TIMESTAMP NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                    UNIQUE KEY unique_user_token (user_id)
                )
            ");
            $pdo->exec("CREATE INDEX idx_remember_tokens_user ON remember_tokens(user_id)");
            $pdo->exec("CREATE INDEX idx_remember_tokens_expires ON remember_tokens(expires_at)");
            break;
    }
    
    echo "<p>✅ Created $tableName table</p>";
}

function testAuthEndpoints() {
    $endpoints = [
        'auth/login_process.php' => 'Login Process',
        'auth/signup_process.php' => 'Signup Process',
        'auth/logout.php' => 'Logout Handler'
    ];
    
    foreach ($endpoints as $endpoint => $name) {
        if (file_exists($endpoint)) {
            echo "<p>✅ $name endpoint exists</p>";
        } else {
            echo "<p>❌ $name endpoint missing</p>";
        }
    }
    
    // Test login page
    if (file_exists('login.php')) {
        echo "<p>✅ Login page exists</p>";
    } else {
        echo "<p>❌ Login page missing</p>";
    }
    
    // Test signup page
    if (file_exists('signup.php')) {
        echo "<p>✅ Signup page exists</p>";
    } else {
        echo "<p>❌ Signup page missing</p>";
    }
    
    // Test auth CSS
    if (file_exists('assets/css/auth.css')) {
        echo "<p>✅ Authentication CSS exists</p>";
    } else {
        echo "<p>❌ Authentication CSS missing</p>";
    }
    
    // Test auth JS
    if (file_exists('assets/js/auth.js')) {
        echo "<p>✅ Authentication JavaScript exists</p>";
    } else {
        echo "<p>❌ Authentication JavaScript missing</p>";
    }
}
?>

