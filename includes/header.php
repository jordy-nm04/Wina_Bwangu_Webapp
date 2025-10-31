<?php
/**
 * Authentication check - redirect to login if not authenticated
 */
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    // Check for remember token
    if (isset($_COOKIE['remember_token'])) {
        require_once '../config.php';
        try {
            $database = new Database();
            $pdo = $database->getConnection();
            
            $tokenData = base64_decode($_COOKIE['remember_token']);
            list($userId, $token) = explode(':', $tokenData, 2);
            
            $stmt = $pdo->prepare("
                SELECT u.*, b.booth_name, b.location
                FROM users u
                LEFT JOIN booths b ON u.booth_id = b.booth_id
                INNER JOIN remember_tokens rt ON u.user_id = rt.user_id
                WHERE u.user_id = ? 
                AND rt.expires_at > NOW() 
                AND u.is_active = 1
            ");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($token, $user['token_hash'])) {
                // Restore session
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
            } else {
                // Invalid token, clear cookie and redirect
                setcookie('remember_token', '', time() - 3600, '/', '', false, true);
                header('Location: ../login.php');
                exit;
            }
        } catch (Exception $e) {
            // Error with remember token, redirect to login
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
            header('Location: ../login.php');
            exit;
        }
    } else {
        // No remember token, redirect to login
        header('Location: ../login.php');
        exit;
    }
}

// Check session timeout (24 hours)
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 86400) {
    session_destroy();
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    header('Location: ../login.php?timeout=1');
    exit;
}

$current_user = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'email' => $_SESSION['email'],
    'first_name' => $_SESSION['first_name'],
    'last_name' => $_SESSION['last_name'],
    'role' => $_SESSION['role'],
    'booth_id' => $_SESSION['booth_id'],
    'booth_name' => $_SESSION['booth_name'],
    'location' => $_SESSION['location']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Wina Bwangu'; ?> - Mobile Money Booth Management</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Toastr for notifications -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-mobile-alt me-2"></i>
                <strong>Wina Bwangu</strong>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page ?? '') === 'transaction' ? 'active' : ''; ?>" href="index.php?page=transaction">
                            <i class="fas fa-plus-circle me-1"></i>
                            New Transaction
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page ?? '') === 'dashboard' ? 'active' : ''; ?>" href="index.php?page=dashboard">
                            <i class="fas fa-tachometer-alt me-1"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page ?? '') === 'transactions' ? 'active' : ''; ?>" href="index.php?page=transactions">
                            <i class="fas fa-list me-1"></i>
                            All Transactions
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text text-light me-3">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?>
                            <small class="d-block"><?php echo ucfirst($current_user['role']); ?> - <?php echo htmlspecialchars($current_user['booth_name'] ?? 'No Booth'); ?></small>
                        </span>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            <?php echo ucfirst($current_user['role']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-header">
                                <small class="text-muted">Signed in as</small><br>
                                <strong><?php echo htmlspecialchars($current_user['username']); ?></strong>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?page=profile">
                                <i class="fas fa-user me-2"></i>Profile
                            </a></li>
                            <li><a class="dropdown-item" href="index.php?page=settings">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a></li>
                            <?php if ($current_user['role'] === 'admin'): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="showAdminPanel()">
                                <i class="fas fa-shield-alt me-2"></i>Admin Panel
                            </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="auth/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid py-4">
