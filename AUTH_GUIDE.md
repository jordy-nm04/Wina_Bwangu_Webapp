# Wina Bwangu Authentication System Guide

## 🔐 Complete Authentication System Documentation

### Overview
The Wina Bwangu authentication system provides secure, role-based access control for the mobile money booth management application. It features stunning UI design, robust security measures, and seamless integration with the existing application.

## 🚀 Quick Start

### 1. Setup Authentication
```bash
# Run the setup script
php setup_auth.php

# Run tests to verify everything works
php test_auth.php
```

### 2. Access the Application
- **Login Page**: `http://your-domain/login.php`
- **Signup Page**: `http://your-domain/signup.php`
- **Main App**: `http://your-domain/index.php` (redirects to login if not authenticated)

### 3. Demo Credentials
| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `Admin@123` |
| Manager | `manager` | `Manager@123` |
| Agent | `agent1` | `Agent@123` |

## 🎨 Design Features

### Visual Design
- **Modern Aesthetics**: Glass morphism effects with gradient backgrounds
- **Zambian Theme**: Deep blues, gold accents, and professional styling
- **Responsive Layout**: Perfect on desktop, tablet, and mobile devices
- **Smooth Animations**: CSS transitions and floating elements
- **High-Quality Icons**: Font Awesome integration throughout

### Color Scheme
```css
Primary: #667eea (Deep Blue)
Secondary: #764ba2 (Purple)
Accent: #ffd700 (Gold)
Success: #4CAF50 (Zambia Green)
Warning: #FF9800 (Orange)
```

## 🔒 Security Features

### Password Security
- **Strong Password Requirements**:
  - Minimum 8 characters
  - At least 1 uppercase letter
  - At least 1 lowercase letter
  - At least 1 number
  - At least 1 special character
- **Bcrypt Hashing**: Industry-standard password encryption
- **Password Strength Indicator**: Real-time visual feedback

### Account Protection
- **Brute Force Protection**: Account locks after 5 failed attempts
- **Rate Limiting**: Max 5 login attempts per 15 minutes per IP
- **Session Timeout**: Automatic logout after 24 hours
- **Remember Me**: Secure 30-day persistent login tokens

### Data Protection
- **SQL Injection Prevention**: Prepared statements throughout
- **XSS Protection**: Input sanitization and output escaping
- **Secure Cookies**: HTTPOnly and secure flags
- **HTTPS Ready**: Production-ready security headers

## 👥 User Roles & Permissions

### Admin Role
- Full system access
- User management capabilities
- All transaction operations
- Dashboard analytics
- System configuration

### Manager Role
- Booth oversight
- Transaction management
- Dashboard access
- Reporting capabilities

### Agent Role
- Transaction entry
- Booth-specific operations
- Limited dashboard access
- Personal transaction history

## 📱 User Interface

### Login Page Features
- **Username/Email Login**: Flexible login options
- **Password Toggle**: Show/hide password functionality
- **Remember Me**: 30-day persistent login
- **Forgot Password**: Placeholder for future implementation
- **Demo Credentials**: Easy access for testing

### Signup Page Features
- **Complete Registration Form**: All required user information
- **Real-time Validation**: Instant feedback on form inputs
- **Password Strength Meter**: Visual password strength indicator
- **Booth Assignment**: Role-based booth selection
- **Terms Agreement**: Required compliance checkbox

### Navigation Integration
- **User Information Display**: Current user name and role
- **Booth Information**: Assigned booth display
- **Role-based Menu**: Different options based on user role
- **Secure Logout**: Complete session cleanup

## 🛠 Technical Implementation

### Database Schema
```sql
-- Users table with role-based access
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('admin', 'manager', 'agent') DEFAULT 'agent',
    booth_id INT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    failed_login_attempts INT DEFAULT 0,
    locked_until TIMESTAMP NULL
);

-- Security tracking
CREATE TABLE login_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    ip_address VARCHAR(45) NOT NULL,
    username VARCHAR(100) NULL,
    success BOOLEAN NOT NULL DEFAULT 0,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Remember me functionality
CREATE TABLE remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL
);
```

### File Structure
```
├── login.php                 # Login page
├── signup.php                # Registration page
├── auth/
│   ├── login_process.php     # Login handler
│   ├── signup_process.php    # Registration handler
│   └── logout.php            # Logout handler
├── assets/
│   ├── css/
│   │   └── auth.css          # Authentication styles
│   └── js/
│       └── auth.js           # Client-side validation
├── includes/
│   └── header.php            # Protected navigation
└── setup_auth.php            # Setup script
```

## 🔧 Configuration

### Environment Variables
```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'wina_bwangu');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Security Settings
define('TAX_RATE', 0.15);
define('TRANSACTION_CODE_PREFIX', 'WB');
define('TRANSACTION_CODE_LENGTH', 7);
```

### Session Configuration
```php
// Secure session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // Enable in production
ini_set('session.use_strict_mode', 1);
```

## 🧪 Testing

### Automated Tests
The system includes comprehensive testing:

```bash
# Run authentication tests
php test_auth.php
```

### Manual Testing Checklist
- [ ] Login with valid credentials
- [ ] Login with invalid credentials
- [ ] Registration with valid data
- [ ] Registration with invalid data
- [ ] Password strength validation
- [ ] Remember me functionality
- [ ] Session timeout
- [ ] Logout functionality
- [ ] Role-based access control
- [ ] Mobile responsiveness

### Security Testing
- [ ] Brute force protection
- [ ] SQL injection attempts
- [ ] XSS prevention
- [ ] Session hijacking protection
- [ ] CSRF protection

## 🚀 Deployment

### Production Checklist
- [ ] Update database credentials
- [ ] Enable HTTPS
- [ ] Set secure session cookies
- [ ] Configure proper file permissions
- [ ] Set up SSL certificates
- [ ] Enable error logging
- [ ] Configure backup procedures

### Performance Optimization
- [ ] Enable MySQL query caching
- [ ] Use CDN for static assets
- [ ] Implement browser caching
- [ ] Optimize database indexes
- [ ] Enable PHP OPcache

## 📞 Support & Troubleshooting

### Common Issues

#### Login Not Working
1. Check database connection
2. Verify user exists in database
3. Check password hash format
4. Review session configuration

#### Registration Failing
1. Check form validation
2. Verify database permissions
3. Review password requirements
4. Check email format validation

#### Session Issues
1. Check session configuration
2. Verify cookie settings
3. Review server time settings
4. Check remember token functionality

### Debug Mode
Enable debug mode for troubleshooting:
```php
// In config.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🔄 Updates & Maintenance

### Regular Maintenance
- Monitor failed login attempts
- Review user activity logs
- Update security patches
- Backup user data
- Clean expired tokens

### User Management
- Deactivate inactive users
- Reset passwords when needed
- Update user roles as required
- Monitor booth assignments

## 📊 Analytics & Monitoring

### Login Analytics
- Track successful/failed logins
- Monitor user activity patterns
- Identify security threats
- Generate usage reports

### Performance Metrics
- Login response times
- Registration completion rates
- User engagement metrics
- Security incident tracking

---

## 🎯 Quick Reference

### URLs
- **Login**: `/login.php`
- **Signup**: `/signup.php`
- **Logout**: `/auth/logout.php`
- **Main App**: `/index.php`

### Default Users
- **Admin**: admin / Admin@123
- **Manager**: manager / Manager@123
- **Agent**: agent1 / Agent@123

### Key Files
- **Setup**: `setup_auth.php`
- **Tests**: `test_auth.php`
- **Config**: `config.php`
- **Schema**: `schema.sql`

The Wina Bwangu authentication system provides enterprise-level security with a stunning user interface, making it the perfect entry point for your mobile money booth management application.
