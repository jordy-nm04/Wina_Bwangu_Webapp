/**
 * Wina Bwangu Authentication JavaScript
 * Client-side validation and form handling for login and signup
 */

// Authentication utilities
const AuthUtils = {
    /**
     * Validate email format
     */
    isValidEmail: function(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },

    /**
     * Validate username format
     */
    isValidUsername: function(username) {
        const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
        return usernameRegex.test(username);
    },

    /**
     * Check password strength
     */
    checkPasswordStrength: function(password) {
        let strength = 0;
        let feedback = [];

        // Length check
        if (password.length >= 8) {
            strength += 1;
        } else {
            feedback.push('at least 8 characters');
        }

        // Uppercase check
        if (/[A-Z]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('uppercase letter');
        }

        // Lowercase check
        if (/[a-z]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('lowercase letter');
        }

        // Number check
        if (/\d/.test(password)) {
            strength += 1;
        } else {
            feedback.push('number');
        }

        // Special character check
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('special character');
        }

        return {
            strength: strength,
            maxStrength: 5,
            percentage: (strength / 5) * 100,
            feedback: feedback,
            isStrong: strength >= 4
        };
    },

    /**
     * Generate password strength indicator class
     */
    getStrengthClass: function(strength) {
        if (strength <= 1) return 'weak';
        if (strength <= 2) return 'fair';
        if (strength <= 3) return 'good';
        return 'strong';
    },

    /**
     * Format strength text
     */
    getStrengthText: function(passwordStrength) {
        if (passwordStrength.strength === 0) {
            return 'Enter a password';
        } else if (passwordStrength.strength < 4) {
            return 'Add: ' + passwordStrength.feedback.join(', ');
        } else {
            return 'Strong password!';
        }
    },

    /**
     * Debounce function for input validation
     */
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    /**
     * Show form validation errors
     */
    showValidationErrors: function(form, errors) {
        // Clear previous errors
        form.classList.remove('was-validated');
        
        // Remove existing error messages
        const existingErrors = form.querySelectorAll('.invalid-feedback');
        existingErrors.forEach(error => {
            error.style.display = 'none';
        });

        // Show new errors
        errors.forEach(error => {
            const field = form.querySelector(`[name="${error.field}"]`);
            if (field) {
                field.classList.add('is-invalid');
                const feedback = field.parentElement.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = error.message;
                    feedback.style.display = 'block';
                }
            }
        });

        form.classList.add('was-validated');
    },

    /**
     * Clear form validation
     */
    clearValidation: function(form) {
        form.classList.remove('was-validated');
        const invalidFields = form.querySelectorAll('.is-invalid');
        invalidFields.forEach(field => {
            field.classList.remove('is-invalid');
        });
    }
};

// Login form handler
const LoginForm = {
    init: function() {
        const form = document.getElementById('loginForm');
        if (!form) return;

        // Form submission
        form.addEventListener('submit', this.handleSubmit.bind(this));

        // Real-time validation
        const usernameField = document.getElementById('username');
        const passwordField = document.getElementById('password');

        if (usernameField) {
            usernameField.addEventListener('blur', this.validateUsername.bind(this));
        }

        if (passwordField) {
            passwordField.addEventListener('input', this.validatePassword.bind(this));
        }

        // Password toggle
        const toggleBtn = document.getElementById('togglePassword');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', this.togglePassword.bind(this));
        }
    },

    handleSubmit: function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Validate form
        const errors = this.validateForm(formData);
        if (errors.length > 0) {
            AuthUtils.showValidationErrors(form, errors);
            return;
        }

        // Show loading state
        this.setLoadingState(submitBtn, true);

        // Submit form
        fetch('auth/login_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success(data.message || 'Login successful! Redirecting...');
                setTimeout(() => {
                    window.location.href = data.redirect || 'index.php';
                }, 1500);
            } else {
                toastr.error(data.message || 'Login failed. Please try again.');
                AuthUtils.clearValidation(form);
            }
        })
        .catch(error => {
            console.error('Login error:', error);
            toastr.error('An error occurred. Please try again.');
        })
        .finally(() => {
            this.setLoadingState(submitBtn, false);
        });
    },

    validateForm: function(formData) {
        const errors = [];
        const username = formData.get('username')?.trim();
        const password = formData.get('password');

        if (!username) {
            errors.push({ field: 'username', message: 'Username or email is required' });
        }

        if (!password) {
            errors.push({ field: 'password', message: 'Password is required' });
        }

        return errors;
    },

    validateUsername: function(e) {
        const username = e.target.value.trim();
        const field = e.target;

        if (username && !AuthUtils.isValidEmail(username) && !AuthUtils.isValidUsername(username)) {
            field.setCustomValidity('Please enter a valid username or email address');
            field.classList.add('is-invalid');
        } else {
            field.setCustomValidity('');
            field.classList.remove('is-invalid');
        }
    },

    validatePassword: function(e) {
        const password = e.target.value;
        const field = e.target;

        if (password && password.length < 6) {
            field.setCustomValidity('Password must be at least 6 characters long');
            field.classList.add('is-invalid');
        } else {
            field.setCustomValidity('');
            field.classList.remove('is-invalid');
        }
    },

    togglePassword: function(e) {
        e.preventDefault();
        const button = e.target.closest('button');
        const icon = button.querySelector('i');
        const passwordField = document.getElementById('password');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    },

    setLoadingState: function(button, isLoading) {
        const btnText = button.querySelector('.btn-text');
        const btnLoading = button.querySelector('.btn-loading');

        if (isLoading) {
            button.disabled = true;
            if (btnText) btnText.classList.add('d-none');
            if (btnLoading) btnLoading.classList.remove('d-none');
        } else {
            button.disabled = false;
            if (btnText) btnText.classList.remove('d-none');
            if (btnLoading) btnLoading.classList.add('d-none');
        }
    }
};

// Signup form handler
const SignupForm = {
    init: function() {
        const form = document.getElementById('signupForm');
        if (!form) return;

        // Form submission
        form.addEventListener('submit', this.handleSubmit.bind(this));

        // Real-time validation
        this.setupValidation();

        // Password toggle
        this.setupPasswordToggles();

        // Password strength checker
        const passwordField = document.getElementById('password');
        if (passwordField) {
            passwordField.addEventListener('input', 
                AuthUtils.debounce(this.checkPasswordStrength.bind(this), 300)
            );
        }

        // Password confirmation
        const confirmPasswordField = document.getElementById('confirmPassword');
        if (confirmPasswordField) {
            confirmPasswordField.addEventListener('input', 
                AuthUtils.debounce(this.validatePasswordConfirmation.bind(this), 300)
            );
        }

        // Username availability check
        const usernameField = document.getElementById('username');
        if (usernameField) {
            usernameField.addEventListener('blur', 
                AuthUtils.debounce(this.checkUsernameAvailability.bind(this), 500)
            );
        }
    },

    setupValidation: function() {
        const fields = ['firstName', 'lastName', 'username', 'email', 'password', 'confirmPassword', 'booth'];
        
        fields.forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field) {
                field.addEventListener('blur', () => this.validateField(fieldName, field.value));
            }
        });
    },

    setupPasswordToggles: function() {
        const togglePassword = document.getElementById('togglePassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

        if (togglePassword) {
            togglePassword.addEventListener('click', (e) => {
                e.preventDefault();
                this.togglePasswordVisibility('password', e.target);
            });
        }

        if (toggleConfirmPassword) {
            toggleConfirmPassword.addEventListener('click', (e) => {
                e.preventDefault();
                this.togglePasswordVisibility('confirmPassword', e.target);
            });
        }
    },

    handleSubmit: function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Validate form
        const errors = this.validateForm(formData);
        if (errors.length > 0) {
            AuthUtils.showValidationErrors(form, errors);
            return;
        }

        // Show loading state
        this.setLoadingState(submitBtn, true);

        // Submit form
        fetch('auth/signup_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success(data.message || 'Account created successfully! Redirecting to login...');
                setTimeout(() => {
                    window.location.href = 'login.php?success=1';
                }, 2000);
            } else {
                toastr.error(data.message || 'Registration failed. Please try again.');
                AuthUtils.clearValidation(form);
            }
        })
        .catch(error => {
            console.error('Signup error:', error);
            toastr.error('An error occurred. Please try again.');
        })
        .finally(() => {
            this.setLoadingState(submitBtn, false);
        });
    },

    validateForm: function(formData) {
        const errors = [];
        const firstName = formData.get('firstName')?.trim();
        const lastName = formData.get('lastName')?.trim();
        const username = formData.get('username')?.trim();
        const email = formData.get('email')?.trim();
        const password = formData.get('password');
        const confirmPassword = formData.get('confirmPassword');
        const booth = formData.get('booth');
        const agreeTerms = formData.get('agreeTerms');

        if (!firstName) {
            errors.push({ field: 'firstName', message: 'First name is required' });
        } else if (firstName.length < 2 || firstName.length > 50) {
            errors.push({ field: 'firstName', message: 'First name must be 2-50 characters' });
        }

        if (!lastName) {
            errors.push({ field: 'lastName', message: 'Last name is required' });
        } else if (lastName.length < 2 || lastName.length > 50) {
            errors.push({ field: 'lastName', message: 'Last name must be 2-50 characters' });
        }

        if (!username) {
            errors.push({ field: 'username', message: 'Username is required' });
        } else if (!AuthUtils.isValidUsername(username)) {
            errors.push({ field: 'username', message: 'Username must be 3-20 characters (letters, numbers, underscores only)' });
        }

        if (!email) {
            errors.push({ field: 'email', message: 'Email is required' });
        } else if (!AuthUtils.isValidEmail(email)) {
            errors.push({ field: 'email', message: 'Please enter a valid email address' });
        }

        if (!password) {
            errors.push({ field: 'password', message: 'Password is required' });
        } else {
            const passwordStrength = AuthUtils.checkPasswordStrength(password);
            if (!passwordStrength.isStrong) {
                errors.push({ field: 'password', message: 'Password is not strong enough' });
            }
        }

        if (!confirmPassword) {
            errors.push({ field: 'confirmPassword', message: 'Password confirmation is required' });
        } else if (password !== confirmPassword) {
            errors.push({ field: 'confirmPassword', message: 'Passwords do not match' });
        }

        if (!booth) {
            errors.push({ field: 'booth', message: 'Please select your booth' });
        }

        if (!agreeTerms) {
            errors.push({ field: 'agreeTerms', message: 'You must agree to the terms and conditions' });
        }

        return errors;
    },

    validateField: function(fieldName, value) {
        const field = document.getElementById(fieldName);
        if (!field) return;

        let isValid = true;
        let message = '';

        switch (fieldName) {
            case 'firstName':
            case 'lastName':
                if (!value || value.length < 2 || value.length > 50) {
                    isValid = false;
                    message = 'Must be 2-50 characters';
                }
                break;
            case 'username':
                if (!value || !AuthUtils.isValidUsername(value)) {
                    isValid = false;
                    message = '3-20 characters (letters, numbers, underscores only)';
                }
                break;
            case 'email':
                if (!value || !AuthUtils.isValidEmail(value)) {
                    isValid = false;
                    message = 'Please enter a valid email address';
                }
                break;
            case 'password':
                if (!value) {
                    isValid = false;
                    message = 'Password is required';
                } else {
                    const strength = AuthUtils.checkPasswordStrength(value);
                    if (!strength.isStrong) {
                        isValid = false;
                        message = 'Password is not strong enough';
                    }
                }
                break;
            case 'confirmPassword':
                const password = document.getElementById('password').value;
                if (!value || value !== password) {
                    isValid = false;
                    message = 'Passwords do not match';
                }
                break;
            case 'booth':
                if (!value) {
                    isValid = false;
                    message = 'Please select your booth';
                }
                break;
        }

        if (isValid) {
            field.classList.remove('is-invalid');
            field.setCustomValidity('');
        } else {
            field.classList.add('is-invalid');
            field.setCustomValidity(message);
        }
    },

    checkPasswordStrength: function(e) {
        const password = e.target.value;
        const strengthBar = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');

        if (!strengthBar || !strengthText) return;

        const strength = AuthUtils.checkPasswordStrength(password);
        const percentage = strength.percentage;
        const strengthClass = AuthUtils.getStrengthClass(strength.strength);
        const strengthTextContent = AuthUtils.getStrengthText(strength);

        strengthBar.style.width = percentage + '%';
        strengthBar.className = `strength-fill ${strengthClass}`;
        strengthText.textContent = strengthTextContent;
    },

    validatePasswordConfirmation: function() {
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
    },

    checkUsernameAvailability: function(e) {
        const username = e.target.value.trim();
        const field = e.target;

        if (!username || !AuthUtils.isValidUsername(username)) {
            return;
        }

        // Show loading indicator
        field.classList.add('loading');

        // Check availability (placeholder - implement API call if needed)
        setTimeout(() => {
            field.classList.remove('loading');
            // For demo purposes, assume username is available
            field.classList.remove('is-invalid');
        }, 1000);
    },

    togglePasswordVisibility: function(fieldId, button) {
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
    },

    setLoadingState: function(button, isLoading) {
        const btnText = button.querySelector('.btn-text');
        const btnLoading = button.querySelector('.btn-loading');

        if (isLoading) {
            button.disabled = true;
            if (btnText) btnText.classList.add('d-none');
            if (btnLoading) btnLoading.classList.remove('d-none');
        } else {
            button.disabled = false;
            if (btnText) btnText.classList.remove('d-none');
            if (btnLoading) btnLoading.classList.add('d-none');
        }
    }
};

// Initialize forms when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize login form if present
    if (document.getElementById('loginForm')) {
        LoginForm.init();
    }

    // Initialize signup form if present
    if (document.getElementById('signupForm')) {
        SignupForm.init();
    }

    // Configure Toastr
    if (typeof toastr !== 'undefined') {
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
    }
});

// Export for global access
window.AuthUtils = AuthUtils;
window.LoginForm = LoginForm;
window.SignupForm = SignupForm;

