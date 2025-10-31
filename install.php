<?php
/**
 * Installation Script for Wina Bwangu Mobile Money Booth Application
 * This script helps set up the database and initial configuration
 */

// Check if already installed
if (file_exists('installed.lock')) {
    die("Application is already installed. Delete 'installed.lock' to reinstall.");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wina Bwangu - Installation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-mobile-alt me-2"></i>
                            Wina Bwangu Installation
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $db_host = $_POST['db_host'] ?? 'localhost';
                            $db_name = $_POST['db_name'] ?? 'wina_bwangu';
                            $db_user = $_POST['db_user'] ?? 'root';
                            $db_pass = $_POST['db_pass'] ?? '';
                            $admin_email = $_POST['admin_email'] ?? '';
                            
                            try {
                                // Test database connection
                                $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
                                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                
                                // Create database if it doesn't exist
                                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                                $pdo->exec("USE `$db_name`");
                                
                                // Read and execute schema
                                $schema = file_get_contents('schema.sql');
                                $statements = explode(';', $schema);
                                
                                foreach ($statements as $statement) {
                                    $statement = trim($statement);
                                    if (!empty($statement)) {
                                        $pdo->exec($statement);
                                    }
                                }
                                
                                // Update config file
                                $config_content = file_get_contents('config.php');
                                $config_content = preg_replace("/define\('DB_HOST', '[^']*'\);/", "define('DB_HOST', '$db_host');", $config_content);
                                $config_content = preg_replace("/define\('DB_NAME', '[^']*'\);/", "define('DB_NAME', '$db_name');", $config_content);
                                $config_content = preg_replace("/define\('DB_USER', '[^']*'\);/", "define('DB_USER', '$db_user');", $config_content);
                                $config_content = preg_replace("/define\('DB_PASS', '[^']*'\);/", "define('DB_PASS', '$db_pass');", $config_content);
                                
                                file_put_contents('config.php', $config_content);
                                
                                // Populate sample data
                                echo '<div class="alert alert-info"><i class="fas fa-spinner fa-spin me-2"></i>Populating sample data...</div>';
                                
                                // Run data population
                                ob_start();
                                include 'populate_data.php';
                                $output = ob_get_clean();
                                
                                // Create installation lock file
                                file_put_contents('installed.lock', date('Y-m-d H:i:s'));
                                
                                echo '<div class="alert alert-success">
                                        <h5><i class="fas fa-check-circle me-2"></i>Installation Successful!</h5>
                                        <p>The Wina Bwangu application has been successfully installed.</p>
                                        <div class="mt-3">
                                            <a href="index.php" class="btn btn-primary">
                                                <i class="fas fa-arrow-right me-2"></i>Go to Application
                                            </a>
                                        </div>
                                      </div>';
                                
                                if ($output) {
                                    echo '<div class="alert alert-info">
                                            <h6>Installation Log:</h6>
                                            <pre class="small">' . htmlspecialchars($output) . '</pre>
                                          </div>';
                                }
                                
                            } catch (Exception $e) {
                                echo '<div class="alert alert-danger">
                                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Installation Failed</h5>
                                        <p><strong>Error:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
                                        <p>Please check your database credentials and try again.</p>
                                      </div>';
                            }
                        } else {
                        ?>
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle me-2"></i>Welcome to Wina Bwangu Setup</h5>
                            <p>This installation wizard will help you set up the mobile money booth management system.</p>
                        </div>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-database me-2"></i>Database Configuration</h5>
                                    
                                    <div class="mb-3">
                                        <label for="db_host" class="form-label">Database Host</label>
                                        <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="db_name" class="form-label">Database Name</label>
                                        <input type="text" class="form-control" id="db_name" name="db_name" value="wina_bwangu" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="db_user" class="form-label">Database Username</label>
                                        <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="db_pass" class="form-label">Database Password</label>
                                        <input type="password" class="form-control" id="db_pass" name="db_pass">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5><i class="fas fa-cog me-2"></i>Application Settings</h5>
                                    
                                    <div class="mb-3">
                                        <label for="admin_email" class="form-label">Admin Email (Optional)</label>
                                        <input type="email" class="form-control" id="admin_email" name="admin_email">
                                        <div class="form-text">For system notifications and support</div>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Requirements</h6>
                                        <ul class="mb-0 small">
                                            <li>PHP 8.0+ with PDO MySQL extension</li>
                                            <li>MySQL 5.7+ or MariaDB 10.3+</li>
                                            <li>Web server with PHP support</li>
                                            <li>Write permissions to application directory</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-play me-2"></i>Start Installation
                                </button>
                            </div>
                        </form>
                        <?php
                        }
                        ?>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <small class="text-muted">
                        Wina Bwangu Mobile Money Booth Management System<br>
                        Zambian Fintech Solutions
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
