
# Wina Bwangu Mobile Money Booth Management System

A comprehensive web application for managing mobile money booth operations for Wina Bwangu, a Zambian fintech company operating mobile money booths in Lusaka.

## 🏢 Company Overview

**Wina Bwangu** operates several mobile booths across Lusaka District:
- **Wina1** - Lusaka CBD
- **Wina2** - Libala  
- **Wina3** - Kabwata
- **Wina4** - Mandevu
- **Wina5** - Woodlands
- **Wina6** - Matero East

## 💳 Services Offered

The application manages transactions for the following services:
- **Airtel Money** (350,000 limit, 0.05 K/transaction)
- **MTN Money** (250,000 limit, 0.04 K/transaction)
- **Zamtel Money** (200,000 limit, 0.03 K/transaction)
- **Zanaco** (300,000 limit, 0.06 K/transaction)
- **FNB** (150,000 limit, 0.07 K/transaction)

## 🚀 Features

### 🔐 Secure Authentication System
- ✅ **Stunning Login/Signup Pages**: Modern UI with Zambian theme
- ✅ **Role-Based Access Control**: Admin, Manager, and Agent roles
- ✅ **Password Security**: Strong password requirements with visual feedback
- ✅ **Session Management**: Secure sessions with timeout and remember me
- ✅ **Brute Force Protection**: Account locking and rate limiting
- ✅ **Multi-Factor Security**: Login attempts tracking and audit logs

### 💳 Transaction Management
- ✅ Auto-generated transaction codes (WB0000001 format)
- ✅ Dynamic booth and service selection
- ✅ Real-time revenue calculations
- ✅ Tax calculation (15% on revenue)
- ✅ Monthly limit tracking and validation
- ✅ Form validation and user feedback
- ✅ User-specific transaction tracking

### 📊 Dashboard Analytics
- ✅ Company-wide revenue summaries
- ✅ Service limit monitoring with remaining credits
- ✅ Booth performance comparison
- ✅ Service frequency analysis
- ✅ Interactive pie charts (Chart.js)
- ✅ Recent transactions overview
- ✅ Role-based dashboard access

### 📱 Data Management
- ✅ Complete transaction history
- ✅ Advanced filtering and pagination
- ✅ Real-time data updates
- ✅ Responsive design for all devices
- ✅ User activity tracking
- ✅ Secure data access controls

## 🛠 Technical Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+), Bootstrap 5
- **Backend**: PHP 8+
- **Database**: MySQL
- **Libraries**: Chart.js, Toastr, Font Awesome
- **Architecture**: RESTful API with client-server separation

## 📋 Prerequisites

Before setting up the application, ensure you have:

- **PHP 8.0+** with PDO MySQL extension
- **MySQL 5.7+** or **MariaDB 10.3+**
- **Web Server** (Apache/Nginx) with PHP support
- **Modern Web Browser** with JavaScript enabled

## 🔧 Installation

### 1. Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE wina_bwangu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import schema and data
mysql -u root -p wina_bwangu < schema.sql
```

### 2. Configuration

Update the database configuration in `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'wina_bwangu');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 3. Setup Authentication System

```bash
# Run the authentication setup script
php setup_auth.php

# Run comprehensive tests
php test_auth.php

# Run integration tests
php integration_test.php
```

### 4. Populate Sample Data

Run the data population script to add 308 sample transactions:

```bash
php populate_data.php
```

### 4. Web Server Setup

#### Apache Configuration
Ensure your web server points to the application directory and enable URL rewriting:

```apache
<Directory "/path/to/wina_bwangu">
    AllowOverride All
    Require all granted
</Directory>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/wina_bwangu;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 📁 Project Structure

```
wina_bwangu/
├── api/                    # API endpoints
│   ├── booths.php         # Booth management
│   ├── services.php       # Service management
│   ├── transactions.php   # Transaction operations
│   └── dashboard.php      # Dashboard data
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css     # Custom styles
│   └── js/
│       └── app.js        # Main JavaScript
├── includes/              # Shared components
│   ├── header.php        # Page header
│   └── footer.php        # Page footer
├── pages/                 # Page templates
│   ├── transaction.php   # Transaction entry
│   ├── dashboard.php     # Analytics dashboard
│   └── transactions.php  # Transaction listing
├── config.php            # Configuration
├── index.php             # Main entry point
├── schema.sql            # Database schema
├── populate_data.php     # Sample data script
└── README.md             # This file
```

## 🎯 Usage

### 🔐 Authentication
1. **Login**: Use demo credentials or create new account
   - Admin: `admin` / `Admin@123`
   - Manager: `manager` / `Manager@123`
   - Agent: `agent1` / `Agent@123`
2. **Registration**: Create new user accounts with role assignment
3. **Security**: Enjoy secure sessions with automatic timeout

### 💳 Transaction Entry
1. Navigate to "New Transaction"
2. Select a mobile booth from the dropdown
3. Choose an available service for that booth
4. Enter the transaction amount
5. Review calculations and submit
6. All transactions are tracked by user

### 📊 Dashboard Monitoring
1. Access the dashboard for real-time analytics
2. Monitor service limits and remaining credits
3. View booth performance comparisons
4. Analyze revenue distribution by service
5. Role-based access to different dashboard sections

### 📱 Transaction Management
1. View all transactions with filtering options
2. Filter by booth, service, or date range
3. Track user-specific transaction history
4. Export data for reporting purposes

## 🔒 Security Features

- **Input Validation**: All user inputs are validated server-side
- **SQL Injection Protection**: Prepared statements used throughout
- **XSS Prevention**: Output escaping and content security policies
- **CSRF Protection**: Form tokens for state-changing operations
- **Rate Limiting**: API request throttling (configurable)

## 📊 Database Schema

### Tables
- **booths**: Mobile booth information
- **services**: Available services and their limits
- **booth_services**: Many-to-many relationship between booths and services
- **transactions**: Transaction records with auto-generated codes

### Views
- **dashboard_service_totals**: Aggregated service statistics
- **dashboard_booth_revenue**: Booth performance metrics
- **dashboard_service_frequency**: Service usage patterns

## 🧪 Testing

### Manual Testing Checklist
- [ ] Transaction creation with valid data
- [ ] Form validation with invalid inputs
- [ ] Dashboard data accuracy
- [ ] Service limit enforcement
- [ ] Responsive design on mobile devices
- [ ] Cross-browser compatibility

### API Testing
```bash
# Test booth endpoint
curl -X GET http://localhost/wina_bwangu/api/booths.php

# Test transaction creation
curl -X POST http://localhost/wina_bwangu/api/transactions.php \
  -H "Content-Type: application/json" \
  -d '{"booth_id":1,"service_id":1,"transaction_amount":100.00}'
```

## 🚀 Deployment

### Production Checklist
- [ ] Update database credentials
- [ ] Set `error_reporting(0)` in config.php
- [ ] Enable HTTPS
- [ ] Configure proper file permissions
- [ ] Set up database backups
- [ ] Monitor application logs

### Performance Optimization
- Enable MySQL query caching
- Use CDN for static assets
- Implement browser caching headers
- Optimize database indexes
- Use PHP OPcache

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📝 License

This project is developed for educational purposes as part of a web development framework case study.

## 📞 Support

For technical support or questions:
- Review the documentation
- Check the issue tracker
- Contact the development team

## 🔄 Version History

- **v1.0.0** - Initial release with core functionality
  - Transaction management
  - Dashboard analytics
  - Data population script
  - Responsive design

---

**Wina Bwangu Mobile Money Booth Management System**  
*Empowering Zambian fintech operations through technology*

