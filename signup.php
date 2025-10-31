<?php
/**
 * Wina Bwangu Signup Page
 * Stunning registration interface for Zambian fintech mobile money booth management
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$error_message = '';
$success_message = '';

// Handle registration success message
if (isset($_GET['success']) && $_GET['success'] === '1') {
    $success_message = 'Registration successful! You can now log in with your credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Wina Bwangu Mobile Money</title>
    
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
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h1 class="brand-title mb-3">Join Wina Bwangu</h1>
                    <p class="brand-subtitle mb-4">Start managing mobile money transactions</p>
                    <div class="brand-features">
                        <div class="feature-item">
                            <i class="fas fa-shield-alt me-3"></i>
                            <span>Bank-level Security</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-mobile-alt me-3"></i>
                            <span>Mobile-first Design</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-line me-3"></i>
                            <span>Real-time Analytics</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-headset me-3"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Signup Form -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center auth-right">
                <div class="auth-container">
                    <!-- Mobile Branding -->
                    <div class="d-block d-lg-none text-center mb-4">
                        <div class="mobile-brand">
                            <i class="fas fa-user-plus mb-2"></i>
                            <h3 class="text-white">Join Wina Bwangu</h3>
                        </div>
                    </div>

                    <!-- Signup Card -->
                    <div class="auth-card">
                        <div class="auth-header">
                            <h2 class="auth-title">Create Account</h2>
                            <p class="auth-subtitle">Join our mobile money platform</p>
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

                        <!-- Signup Form -->
                        <form id="signupForm" class="auth-form" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="firstName" class="form-label">
                                            <i class="fas fa-user me-2"></i>First Name
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="firstName" 
                                                   name="firstName" 
                                                   placeholder="Enter first name"
                                                   required>
                                        </div>
                                        <div class="invalid-feedback">
                                            Please enter your first name.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="lastName" class="form-label">
                                            <i class="fas fa-user me-2"></i>Last Name
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="lastName" 
                                                   name="lastName" 
                                                   placeholder="Enter last name"
                                                   required>
                                        </div>
                                        <div class="invalid-feedback">
                                            Please enter your last name.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-at me-2"></i>Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-at"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           id="username" 
                                           name="username" 
                                           placeholder="Choose a username"
                                           pattern="^[a-zA-Z0-9_]{3,20}$"
                                           required>
                                </div>
                                <div class="form-text">3-20 characters, letters, numbers, and underscores only</div>
                                <div class="invalid-feedback">
                                    Username must be 3-20 characters and contain only letters, numbers, and underscores.
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email Address
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           placeholder="Enter your email address"
                                           required>
                                </div>
                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="booth" class="form-label">
                                    <i class="fas fa-store me-2"></i>Assigned Booth
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-store"></i>
                                    </span>
                                    <select class="form-control" id="booth" name="booth" required>
                                        <option value="">Select your booth</option>
                                        <option value="1">Wina1 - Lusaka CBD</option>
                                        <option value="2">Wina2 - Libala</option>
                                        <option value="3">Wina3 - Kabwata</option>
                                        <option value="4">Wina4 - Mandevu</option>
                                        <option value="5">Wina5 - Woodlands</option>
                                        <option value="6">Wina6 - Matero East</option>
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Please select your assigned booth.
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
                                           placeholder="Create a strong password"
                                           minlength="8"
                                           required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength" id="passwordStrength">
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="strengthFill"></div>
                                    </div>
                                    <div class="strength-text" id="strengthText">Enter a password</div>
                                </div>
                                <div class="form-text">Minimum 8 characters with uppercase, lowercase, number, and special character</div>
                                <div class="invalid-feedback">
                                    Password must be at least 8 characters with uppercase, lowercase, number, and special character.
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="confirmPassword" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Confirm Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control" 
                                           id="confirmPassword" 
                                           name="confirmPassword" 
                                           placeholder="Confirm your password"
                                           required>
                                    <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">
                                    Passwords do not match.
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="agreeTerms" name="agreeTerms" required>
                                    <label class="form-check-label" for="agreeTerms">
                                        I agree to the <a href="#" class="auth-link">Terms of Service</a> and <a href="#" class="auth-link">Privacy Policy</a>
                                    </label>
                                </div>
                                <div class="invalid-feedback">
                                    You must agree to the terms and conditions.
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg auth-btn" id="signupBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-user-plus me-2"></i>Create Account
                                    </span>
                                    <span class="btn-loading d-none">
                                        <i class="fas fa-spinner fa-spin me-2"></i>Creating Account...
                                    </span>
                                </button>
                            </div>
                        </form>

                        <!-- Divider -->
                        <div class="auth-divider">
                            <span>Already have an account?</span>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center">
                            <a href="login.php" class="btn btn-outline-primary auth-btn-outline">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </a>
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

        // Form submission handling
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitSignupForm();
        });

        // Password toggle functionality
        document.getElementById('togglePassword').addEventListener('click', function() {
            togglePasswordVisibility('password', this);
        });

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            togglePasswordVisibility('confirmPassword', this);
        });

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });

        // Real-time password confirmation
        document.getElementById('confirmPassword').addEventListener('input', function() {
            validatePasswordConfirmation();
        });

        // Real-time username validation
        document.getElementById('username').addEventListener('blur', function() {
            validateUsername(this.value);
        });

        function togglePasswordVisibility(fieldId, button) {
            const passwordField = document.getElementById(fieldId);
            const icon = button.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let feedback = [];
            
            // Length check
            if (password.length >= 8) strength += 1;
            else feedback.push('at least 8 characters');
            
            // Uppercase check
            if (/[A-Z]/.test(password)) strength += 1;
            else feedback.push('uppercase letter');
            
            // Lowercase check
            if (/[a-z]/.test(password)) strength += 1;
            else feedback.push('lowercase letter');
            
            // Number check
            if (/\d/.test(password)) strength += 1;
            else feedback.push('number');
            
            // Special character check
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 1;
            else feedback.push('special character');
            
            // Update UI
            const percentage = (strength / 5) * 100;
            strengthBar.style.width = percentage + '%';
            
            if (strength === 0) {
                strengthBar.className = 'strength-fill';
                strengthText.textContent = 'Enter a password';
            } else if (strength <= 2) {
                strengthBar.className = 'strength-fill weak';
                strengthText.textContent = 'Weak - Add: ' + feedback.join(', ');
            } else if (strength <= 3) {
                strengthBar.className = 'strength-fill fair';
                strengthText.textContent = 'Fair - Add: ' + feedback.join(', ');
            } else if (strength <= 4) {
                strengthBar.className = 'strength-fill good';
                strengthText.textContent = 'Good - Add: ' + feedback.join(', ');
            } else {
                strengthBar.className = 'strength-fill strong';
                strengthText.textContent = 'Strong password!';
            }
        }

        function validatePasswordConfirmation() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const confirmField = document.getElementById('confirmPassword');
            
            if (confirmPassword && password !== confirmPassword) {
                confirmField.setCustomValidity('Passwords do not match');
                confirmField.classList.add('is-invalid');
            } else {
                confirmField.setCustomValidity('');
                confirmField.classList.remove('is-invalid');
            }
        }

        function validateUsername(username) {
            if (username.length > 0 && !/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
                document.getElementById('username').setCustomValidity('Username must be 3-20 characters and contain only letters, numbers, and underscores');
            } else {
                document.getElementById('username').setCustomValidity('');
            }
        }

        function submitSignupForm() {
            const form = document.getElementById('signupForm');
            const formData = new FormData(form);
            const signupBtn = document.getElementById('signupBtn');
            const btnText = signupBtn.querySelector('.btn-text');
            const btnLoading = signupBtn.querySelector('.btn-loading');

            // Validate form
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            // Additional validation
            const password = formData.get('password');
            const confirmPassword = formData.get('confirmPassword');
            
            if (password !== confirmPassword) {
                toastr.error('Passwords do not match');
                return;
            }

            // Check password strength
            if (!isPasswordStrong(password)) {
                toastr.error('Password is not strong enough. Please use a stronger password.');
                return;
            }

            // Show loading state
            signupBtn.disabled = true;
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');

            // Submit form with robust handling
            fetch('auth/signup_process.php', {
                method: 'POST',
                body: formData
            })
            .then(async (response) => {
                const contentType = response.headers.get('content-type') || '';
                if (!response.ok) {
                    const text = await response.text();
                    console.error('Signup HTTP error', response.status, text);
                    throw new Error(`HTTP ${response.status}`);
                }
                if (contentType.includes('application/json')) {
                    return response.json();
                } else {
                    const text = await response.text();
                    console.error('Expected JSON, got:', text);
                    throw new Error('Non-JSON response from server');
                }
            })
            .then(data => {
                console.log('Signup response JSON:', data);
                if (data && data.success) {
                    toastr.success(data.message || 'Account created successfully! Redirecting to login...');
                    setTimeout(() => {
                        window.location.href = 'login.php?success=1';
                    }, 2000);
                } else {
                    const message = (data && data.message) ? data.message : 'Registration failed. Please try again.';
                    toastr.error(message);
                    form.classList.add('was-validated');
                }
            })
            .catch(error => {
                console.error('Signup error (catch):', error);
                toastr.error('Signup failed. Check console for details.');
            })
            .finally(() => {
                // Reset button state
                signupBtn.disabled = false;
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
            });
        }

        function isPasswordStrong(password) {
            return password.length >= 8 &&
                   /[A-Z]/.test(password) &&
                   /[a-z]/.test(password) &&
                   /\d/.test(password) &&
                   /[!@#$%^&*(),.?":{}|<>]/.test(password);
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

    <style>
        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
        }

        .strength-bar {
            width: 100%;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 0.25rem;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-fill.weak {
            background: #dc3545;
        }

        .strength-fill.fair {
            background: #ffc107;
        }

        .strength-fill.good {
            background: #17a2b8;
        }

        .strength-fill.strong {
            background: #28a745;
        }

        .strength-text {
            font-size: 0.75rem;
            color: var(--text-light);
        }
    </style>
</body>
</html>

