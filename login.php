<?php
/**
 * Wina Bwangu Login Page
 * Stunning authentication interface for Zambian fintech mobile money booth management
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$error_message = '';
$success_message = '';

// Handle logout message
if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $success_message = 'You have been successfully logged out.';
}

// Handle session timeout
if (isset($_GET['timeout']) && $_GET['timeout'] === '1') {
    $error_message = 'Your session has expired. Please log in again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wina Bwangu Mobile Money</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Toastr -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    
    <!-- Custom Auth Styles -->
    <link href="assets/css/auth.css" rel="stylesheet">
</head>
<body class="auth-body">
    <!-- Animated Background -->
    <div class="auth-background">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
            <div class="shape shape-6"></div>
        </div>
        <div class="gradient-overlay"></div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid h-100">
        <div class="row h-100">
            <!-- Left Side - Branding -->
            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center auth-left">
                <div class="auth-branding text-center text-white">
                    <div class="brand-logo mb-4">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h1 class="brand-title mb-3">Wina Bwangu</h1>
                    <p class="brand-subtitle mb-4">Mobile Money Booth Management</p>
                    <div class="brand-features">
                        <div class="feature-item">
                            <i class="fas fa-shield-alt me-3"></i>
                            <span>Secure Transactions</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-line me-3"></i>
                            <span>Real-time Analytics</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users me-3"></i>
                            <span>Multi-booth Management</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center auth-right">
                <div class="auth-container">
                    <!-- Mobile Branding -->
                    <div class="d-block d-lg-none text-center mb-4">
                        <div class="mobile-brand">
                            <i class="fas fa-mobile-alt mb-2"></i>
                            <h3 class="text-white">Wina Bwangu</h3>
                        </div>
                    </div>

                    <!-- Login Card -->
                    <div class="auth-card">
                        <div class="auth-header">
                            <h2 class="auth-title">Welcome Back</h2>
                            <p class="auth-subtitle">Sign in to your account</p>
                        </div>

                        <!-- Error/Success Messages -->
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo htmlspecialchars($error_message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success_message): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success_message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Login Form -->
                        <form id="loginForm" class="auth-form" novalidate>
                            <div class="form-group mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-user me-2"></i>Username or Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           id="username" 
                                           name="username" 
                                           placeholder="Enter your username or email"
                                           required>
                                </div>
                                <div class="invalid-feedback">
                                    Please enter your username or email.
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Enter your password"
                                           required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">
                                    Please enter your password.
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Remember me for 30 days
                                    </label>
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg auth-btn" id="loginBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                    </span>
                                    <span class="btn-loading d-none">
                                        <i class="fas fa-spinner fa-spin me-2"></i>Signing In...
                                    </span>
                                </button>
                            </div>

                            <div class="text-center">
                                <a href="#" class="auth-link" onclick="showForgotPassword()">
                                    <i class="fas fa-question-circle me-1"></i>
                                    Forgot your password?
                                </a>
                            </div>
                        </form>

                        <!-- Divider -->
                        <div class="auth-divider">
                            <span>Don't have an account?</span>
                        </div>

                        <!-- Sign Up Link -->
                        <div class="text-center">
                            <a href="signup.php" class="btn btn-outline-primary auth-btn-outline">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </a>
                        </div>
                    </div>

                    <!-- Demo Credentials -->
                    <div class="demo-credentials">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>Demo Credentials
                                </h6>
                                <div class="demo-item">
                                    <strong>Admin:</strong> admin / Admin@123
                                </div>
                                <div class="demo-item">
                                    <strong>Manager:</strong> manager / Manager@123
                                </div>
                                <div class="demo-item">
                                    <strong>Agent:</strong> agent1 / Agent@123
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (required by toastr) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <!-- Custom Auth JS -->
    <script src="assets/js/auth.js"></script>

    <script>
        // Configure Toastr
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Handlers for login form submission and password toggle
        // are implemented in assets/js/auth.js (LoginForm). The inline
        // duplicates were removed to avoid double-triggering.

        function showForgotPassword() {
            toastr.info('Password reset functionality will be available soon!');
        }

        // Add animation classes on load
        document.addEventListener('DOMContentLoaded', function() {
            const authCard = document.querySelector('.auth-card');
            const shapes = document.querySelectorAll('.shape');
            
            // Animate auth card
            setTimeout(() => {
                authCard.classList.add('animate-in');
            }, 100);

            // Animate shapes
            shapes.forEach((shape, index) => {
                setTimeout(() => {
                    shape.classList.add('animate');
                }, index * 200);
            });
        });
    </script>
</body>
</html>

