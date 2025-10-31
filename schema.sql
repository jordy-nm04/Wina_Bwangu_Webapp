-- Wina Bwangu Mobile Money Booth Database Schema
-- Created for Zambian fintech company operating mobile money booths in Lusaka

-- Drop existing tables if they exist (for fresh installation)
DROP TABLE IF EXISTS remember_tokens;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS booth_services;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS booths;
DROP TABLE IF EXISTS users;

-- Create booths table
CREATE TABLE booths (
    booth_id INT PRIMARY KEY AUTO_INCREMENT,
    booth_name VARCHAR(50) NOT NULL UNIQUE,
    location VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create services table
CREATE TABLE services (
    service_id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(50) NOT NULL UNIQUE,
    monthly_limit DECIMAL(15,2) NOT NULL,
    revenue_per_kwacha DECIMAL(10,4) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create booth_services junction table (many-to-many relationship)
CREATE TABLE booth_services (
    booth_service_id INT PRIMARY KEY AUTO_INCREMENT,
    booth_id INT NOT NULL,
    service_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booth_id) REFERENCES booths(booth_id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE CASCADE,
    UNIQUE KEY unique_booth_service (booth_id, service_id)
);

-- Create users table for authentication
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
    last_login TIMESTAMP NULL,
    failed_login_attempts INT DEFAULT 0,
    locked_until TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booth_id) REFERENCES booths(booth_id) ON DELETE SET NULL
);

-- Create transactions table
CREATE TABLE transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    transaction_code VARCHAR(10) NOT NULL UNIQUE, -- Format: WB0000001
    booth_id INT NOT NULL,
    service_id INT NOT NULL,
    user_id INT NULL, -- Track which user created the transaction
    transaction_amount DECIMAL(15,2) NOT NULL,
    revenue_generated DECIMAL(15,2) NOT NULL,
    tax_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booth_id) REFERENCES booths(booth_id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Insert booth data based on case study
INSERT INTO booths (booth_name, location) VALUES
('Wina1', 'Lusaka CBD'),
('Wina2', 'Libala'),
('Wina3', 'Kabwata'),
('Wina4', 'Mandevu'),
('Wina5', 'Woodlands'),
('Wina6', 'Matero East');

-- Insert services data based on case study Table 2
INSERT INTO services (service_name, monthly_limit, revenue_per_kwacha) VALUES
('Airtel Money', 350000.00, 0.05),
('MTN Money', 250000.00, 0.04),
('Zamtel Money', 200000.00, 0.03),
('Zanaco', 300000.00, 0.06),
('FNB', 150000.00, 0.07);

-- Insert booth-service relationships based on case study
-- Wina1 offers all services
INSERT INTO booth_services (booth_id, service_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5); -- Wina1: All services

-- Wina2 offers all services
INSERT INTO booth_services (booth_id, service_id) VALUES
(2, 1), (2, 2), (2, 3), (2, 4), (2, 5); -- Wina2: All services

-- Wina3 offers all services
INSERT INTO booth_services (booth_id, service_id) VALUES
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5); -- Wina3: All services

-- Wina4 offers only Airtel, MTN, and Zamtel
INSERT INTO booth_services (booth_id, service_id) VALUES
(4, 1), (4, 2), (4, 3); -- Wina4: Airtel, MTN, Zamtel

-- Wina5 offers all services
INSERT INTO booth_services (booth_id, service_id) VALUES
(5, 1), (5, 2), (5, 3), (5, 4), (5, 5); -- Wina5: All services

-- Wina6 offers all services
INSERT INTO booth_services (booth_id, service_id) VALUES
(6, 1), (6, 2), (6, 3), (6, 4), (6, 5); -- Wina6: All services

-- Insert default admin users
-- Password for admin: Admin@123
-- Password for manager: Manager@123
-- Password for agent: Agent@123
INSERT INTO users (username, email, password_hash, first_name, last_name, role, booth_id) VALUES
('admin', 'admin@winabwangu.co.zm', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Administrator', 'admin', NULL),
('manager', 'manager@winabwangu.co.zm', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Booth', 'Manager', 'manager', NULL),
('agent1', 'agent1@winabwangu.co.zm', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mobile', 'Agent', 'agent', 1);

-- Create indexes for better performance
CREATE INDEX idx_transactions_date ON transactions(transaction_date);
CREATE INDEX idx_transactions_booth ON transactions(booth_id);
CREATE INDEX idx_transactions_service ON transactions(service_id);
CREATE INDEX idx_transactions_code ON transactions(transaction_code);
CREATE INDEX idx_transactions_user ON transactions(user_id);

-- User table indexes
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_booth ON users(booth_id);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_active ON users(is_active);

-- Create login_attempts table for security tracking
CREATE TABLE login_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    ip_address VARCHAR(45) NOT NULL,
    username VARCHAR(100) NULL,
    success BOOLEAN NOT NULL DEFAULT 0, -- 0: failed, 1: success, 2: logout
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Create remember_tokens table for "Remember Me" functionality
CREATE TABLE remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_token (user_id)
);

-- Authentication table indexes
CREATE INDEX idx_login_attempts_ip ON login_attempts(ip_address);
CREATE INDEX idx_login_attempts_user ON login_attempts(user_id);
CREATE INDEX idx_login_attempts_time ON login_attempts(attempt_time);
CREATE INDEX idx_login_attempts_success ON login_attempts(success);

CREATE INDEX idx_remember_tokens_user ON remember_tokens(user_id);
CREATE INDEX idx_remember_tokens_expires ON remember_tokens(expires_at);

-- Create views for dashboard calculations
CREATE VIEW dashboard_service_totals AS
SELECT 
    s.service_name,
    s.monthly_limit,
    COALESCE(SUM(t.transaction_amount), 0) as total_transactions,
    COALESCE(SUM(t.revenue_generated), 0) as total_revenue,
    (s.monthly_limit - COALESCE(SUM(t.transaction_amount), 0)) as remaining_limit
FROM services s
LEFT JOIN transactions t ON s.service_id = t.service_id 
    AND YEAR(t.transaction_date) = YEAR(CURDATE()) 
    AND MONTH(t.transaction_date) = MONTH(CURDATE())
GROUP BY s.service_id, s.service_name, s.monthly_limit;

CREATE VIEW dashboard_booth_revenue AS
SELECT 
    b.booth_name,
    b.location,
    COALESCE(SUM(t.revenue_generated), 0) as total_revenue,
    COUNT(t.transaction_id) as transaction_count
FROM booths b
LEFT JOIN transactions t ON b.booth_id = t.booth_id 
    AND YEAR(t.transaction_date) = YEAR(CURDATE()) 
    AND MONTH(t.transaction_date) = MONTH(CURDATE())
GROUP BY b.booth_id, b.booth_name, b.location;

CREATE VIEW dashboard_service_frequency AS
SELECT 
    b.booth_name,
    s.service_name,
    COUNT(t.transaction_id) as service_count
FROM booths b
CROSS JOIN services s
LEFT JOIN transactions t ON b.booth_id = t.booth_id 
    AND s.service_id = t.service_id
    AND YEAR(t.transaction_date) = YEAR(CURDATE()) 
    AND MONTH(t.transaction_date) = MONTH(CURDATE())
GROUP BY b.booth_id, b.booth_name, s.service_id, s.service_name;

-- Seed transactions from provided dataset (initial batch)
-- Note: revenue_generated = transaction_amount * service.revenue_per_kwacha
--       tax_amount = revenue_generated * 0.15
INSERT INTO transactions (
    transaction_code,
    booth_id,
    service_id,
    user_id,
    transaction_amount,
    revenue_generated,
    tax_amount,
    transaction_date
)
SELECT 'WB0000001', (SELECT booth_id FROM booths WHERE booth_name='Wina1'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 964, 964 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (964 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000002', (SELECT booth_id FROM booths WHERE booth_name='Wina1'), (SELECT service_id FROM services WHERE service_name='MTN Money'), NULL, 220, 220 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money'), (220 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000003', (SELECT booth_id FROM booths WHERE booth_name='Wina2'), (SELECT service_id FROM services WHERE service_name='MTN Money'), NULL, 582, 582 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money'), (582 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000004', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Zamtel Money'), NULL, 349, 349 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money'), (349 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000005', (SELECT booth_id FROM booths WHERE booth_name='Wina4'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 328, 328 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (328 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000006', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='MTN Money'), NULL, 192, 192 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money'), (192 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000007', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Zanaco'), NULL, 1519, 1519 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zanaco'), (1519 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zanaco')) * 0.15, NOW()
UNION ALL SELECT 'WB0000008', (SELECT booth_id FROM booths WHERE booth_name='Wina4'), (SELECT service_id FROM services WHERE service_name='Zamtel Money'), NULL, 1113, 1113 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money'), (1113 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000009', (SELECT booth_id FROM booths WHERE booth_name='Wina1'), (SELECT service_id FROM services WHERE service_name='FNB'), NULL, 1999, 1999 * (SELECT revenue_per_kwacha FROM services WHERE service_name='FNB'), (1999 * (SELECT revenue_per_kwacha FROM services WHERE service_name='FNB')) * 0.15, NOW()
UNION ALL SELECT 'WB0000010', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 3810, 3810 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (3810 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000011', (SELECT booth_id FROM booths WHERE booth_name='Wina6'), (SELECT service_id FROM services WHERE service_name='Zamtel Money'), NULL, 3270, 3270 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money'), (3270 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000012', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Zanaco'), NULL, 1092, 1092 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zanaco'), (1092 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zanaco')) * 0.15, NOW()
UNION ALL SELECT 'WB0000013', (SELECT booth_id FROM booths WHERE booth_name='Wina2'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 1056, 1056 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (1056 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000014', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 509, 509 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (509 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000015', (SELECT booth_id FROM booths WHERE booth_name='Wina5'), (SELECT service_id FROM services WHERE service_name='FNB'), NULL, 34, 34 * (SELECT revenue_per_kwacha FROM services WHERE service_name='FNB'), (34 * (SELECT revenue_per_kwacha FROM services WHERE service_name='FNB')) * 0.15, NOW()
UNION ALL SELECT 'WB0000016', (SELECT booth_id FROM booths WHERE booth_name='Wina2'), (SELECT service_id FROM services WHERE service_name='MTN Money'), NULL, 1658, 1658 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money'), (1658 * (SELECT revenue_per_kwacha FROM services WHERE service_name='MTN Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000017', (SELECT booth_id FROM booths WHERE booth_name='Wina5'), (SELECT service_id FROM services WHERE service_name='Zamtel Money'), NULL, 2167, 2167 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money'), (2167 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Zamtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000018', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 2564, 2564 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (2564 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW()
UNION ALL SELECT 'WB0000019', (SELECT booth_id FROM booths WHERE booth_name='Wina4'), (SELECT service_id FROM services WHERE service_name='FNB'), NULL, 3656, 3656 * (SELECT revenue_per_kwacha FROM services WHERE service_name='FNB'), (3656 * (SELECT revenue_per_kwacha FROM services WHERE service_name='FNB')) * 0.15, NOW()
UNION ALL SELECT 'WB0000020', (SELECT booth_id FROM booths WHERE booth_name='Wina3'), (SELECT service_id FROM services WHERE service_name='Airtel Money'), NULL, 4030, 4030 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money'), (4030 * (SELECT revenue_per_kwacha FROM services WHERE service_name='Airtel Money')) * 0.15, NOW();

-- You can append more rows using the same INSERT ... SELECT with UNION ALL pattern above.

-- Optional bulk loader for additional seed transactions
-- Paste your remaining dataset into seed_transactions_raw, then run the import below
DROP TABLE IF EXISTS seed_transactions_raw;
CREATE TABLE seed_transactions_raw (
    transaction_code VARCHAR(10) PRIMARY KEY,
    booth_name VARCHAR(50) NOT NULL,
    location VARCHAR(100) NOT NULL,
    service_name VARCHAR(50) NOT NULL,
    transaction_amount DECIMAL(15,2) NOT NULL
);

INSERT INTO seed_transactions_raw (transaction_code, booth_name, location, service_name, transaction_amount) VALUES
('WB0000021', 'Wina3', 'Kabwata', 'Zanaco', 989),
('WB0000022', 'Wina3', 'Kabwata', 'Airtel Money', 4081),
('WB0000023', 'Wina4', 'Mandevu', 'Airtel Money', 925),
('WB0000024', 'Wina2', 'Libala', 'MTN Money', 2312),
('WB0000025', 'Wina3', 'Kabwata', 'Zanaco', 3280),
('WB0000026', 'Wina4', 'Mandevu', 'Airtel Money', 90),
('WB0000027', 'Wina5', 'Woodlands', 'FNB', 2556),
('WB0000028', 'Wina3', 'Kabwata', 'Zanaco', 673),
('WB0000029', 'Wina4', 'Mandevu', 'MTN Money', 4185),
('WB0000030', 'Wina1', 'Lusaka CBD', 'Zanaco', 412),
('WB0000031', 'Wina1', 'Lusaka CBD', 'MTN Money', 310),
('WB0000032', 'Wina2', 'Libala', 'MTN Money', 4248),
('WB0000033', 'Wina3', 'Kabwata', 'Airtel Money', 4105),
('WB0000034', 'Wina4', 'Mandevu', 'Airtel Money', 1147),
('WB0000035', 'Wina3', 'Kabwata', 'Zamtel Money', 1815),
('WB0000036', 'Wina3', 'Kabwata', 'Zanaco', 1653),
('WB0000037', 'Wina4', 'Mandevu', 'Airtel Money', 1045),
('WB0000038', 'Wina1', 'Lusaka CBD', 'FNB', 4364),
('WB0000039', 'Wina3', 'Kabwata', 'MTN Money', 2822),
('WB0000040', 'Wina6', 'Matero East', 'Airtel Money', 2046),
('WB0000041', 'Wina3', 'Kabwata', 'Zamtel Money', 1985),
('WB0000042', 'Wina2', 'Libala', 'MTN Money', 3023),
('WB0000043', 'Wina3', 'Kabwata', 'Airtel Money', 3728),
('WB0000044', 'Wina5', 'Woodlands', 'MTN Money', 58),
('WB0000045', 'Wina2', 'Libala', 'Airtel Money', 2744),
('WB0000046', 'Wina5', 'Woodlands', 'FNB', 1654),
('WB0000047', 'Wina3', 'Kabwata', 'Airtel Money', 1331),
('WB0000048', 'Wina4', 'Mandevu', 'Airtel Money', 801),
('WB0000049', 'Wina3', 'Kabwata', 'MTN Money', 967),
('WB0000050', 'Wina3', 'Kabwata', 'MTN Money', 1988),
('WB0000051', 'Wina3', 'Kabwata', 'Airtel Money', 3646),
('WB0000052', 'Wina4', 'Mandevu', 'Airtel Money', 54),
('WB0000053', 'Wina2', 'Libala', 'Zamtel Money', 2121),
('WB0000054', 'Wina3', 'Kabwata', 'Zanaco', 564),
('WB0000055', 'Wina4', 'Mandevu', 'Airtel Money', 1011),
('WB0000056', 'Wina5', 'Woodlands', 'FNB', 2950),
('WB0000057', 'Wina3', 'Kabwata', 'Zanaco', 57),
('WB0000058', 'Wina4', 'Mandevu', 'Airtel Money', 2382),
('WB0000059', 'Wina1', 'Lusaka CBD', 'MTN Money', 349),
('WB0000060', 'Wina1', 'Lusaka CBD', 'Airtel Money', 2479),
('WB0000061', 'Wina2', 'Libala', 'Airtel Money', 1537),
('WB0000062', 'Wina3', 'Kabwata', 'Zamtel Money', 2802),
('WB0000063', 'Wina4', 'Mandevu', 'Airtel Money', 1290),
('WB0000064', 'Wina3', 'Kabwata', 'MTN Money', 4331),
('WB0000065', 'Wina3', 'Kabwata', 'Zanaco', 1338),
('WB0000066', 'Wina4', 'Mandevu', 'Airtel Money', 1477),
('WB0000067', 'Wina1', 'Lusaka CBD', 'Airtel Money', 3430),
('WB0000068', 'Wina3', 'Kabwata', 'MTN Money', 451),
('WB0000069', 'Wina6', 'Matero East', 'Airtel Money', 80),
('WB0000070', 'Wina3', 'Kabwata', 'Zanaco', 2002),
('WB0000071', 'Wina2', 'Libala', 'Airtel Money', 3235),
('WB0000072', 'Wina3', 'Kabwata', 'MTN Money', 4156),
('WB0000073', 'Wina5', 'Woodlands', 'Airtel Money', 22),
('WB0000074', 'Wina2', 'Libala', 'Airtel Money', 2156),
('WB0000075', 'Wina5', 'Woodlands', 'MTN Money', 2267),
('WB0000076', 'Wina3', 'Kabwata', 'Zamtel Money', 2419),
('WB0000077', 'Wina4', 'Mandevu', 'Airtel Money', 1691),
('WB0000078', 'Wina3', 'Kabwata', 'Airtel Money', 2736),
('WB0000079', 'Wina3', 'Kabwata', 'MTN Money', 4282),
('WB0000080', 'Wina3', 'Kabwata', 'Zamtel Money', 2331),
('WB0000081', 'Wina4', 'Mandevu', 'Airtel Money', 1405),
('WB0000082', 'Wina2', 'Libala', 'Airtel Money', 945),
('WB0000083', 'Wina3', 'Kabwata', 'Zanaco', 688),
('WB0000084', 'Wina4', 'Mandevu', 'Airtel Money', 189),
('WB0000085', 'Wina5', 'Woodlands', 'FNB', 3787),
('WB0000086', 'Wina3', 'Kabwata', 'Zanaco', 3407),
('WB0000087', 'Wina4', 'Mandevu', 'Airtel Money', 1105),
('WB0000088', 'Wina6', 'Matero East', 'Airtel Money', 174),
('WB0000089', 'Wina2', 'Libala', 'MTN Money', 1440),
('WB0000090', 'Wina6', 'Matero East', 'Airtel Money', 3344),
('WB0000091', 'Wina2', 'Libala', 'Airtel Money', 2676),
('WB0000092', 'Wina2', 'Libala', 'Airtel Money', 812),
('WB0000093', 'Wina3', 'Kabwata', 'Zanaco', 4224),
('WB0000094', 'Wina3', 'Kabwata', 'Airtel Money', 592),
('WB0000095', 'Wina3', 'Kabwata', 'Airtel Money', 1662),
('WB0000096', 'Wina2', 'Libala', 'Airtel Money', 1915),
('WB0000097', 'Wina3', 'Kabwata', 'Airtel Money', 1866),
('WB0000098', 'Wina6', 'Matero East', 'MTN Money', 4320),
('WB0000099', 'Wina2', 'Libala', 'Airtel Money', 228),
('WB0000100', 'Wina6', 'Matero East', 'Airtel Money', 3318),
('WB0000101', 'Wina2', 'Libala', 'Airtel Money', 3615),
('WB0000102', 'Wina2', 'Libala', 'Airtel Money', 4156),
('WB0000103', 'Wina3', 'Kabwata', 'Zamtel Money', 1401),
('WB0000104', 'Wina3', 'Kabwata', 'Airtel Money', 2014),
('WB0000105', 'Wina3', 'Kabwata', 'MTN Money', 3475),
('WB0000106', 'Wina2', 'Libala', 'MTN Money', 2452),
('WB0000107', 'Wina3', 'Kabwata', 'Zanaco', 1720),
('WB0000108', 'Wina2', 'Libala', 'Airtel Money', 118),
('WB0000109', 'Wina3', 'Kabwata', 'MTN Money', 779),
('WB0000110', 'Wina4', 'Mandevu', 'Airtel Money', 1623),
('WB0000111', 'Wina3', 'Kabwata', 'Airtel Money', 2679),
('WB0000112', 'Wina3', 'Kabwata', 'Zanaco', 1976),
('WB0000113', 'Wina4', 'Mandevu', 'Airtel Money', 974),
('WB0000114', 'Wina1', 'Lusaka CBD', 'Airtel Money', 2911),
('WB0000115', 'Wina3', 'Kabwata', 'Zanaco', 279),
('WB0000116', 'Wina6', 'Matero East', 'Airtel Money', 3646),
('WB0000117', 'Wina3', 'Kabwata', 'MTN Money', 855),
('WB0000118', 'Wina2', 'Libala', 'Airtel Money', 1412),
('WB0000119', 'Wina3', 'Kabwata', 'Airtel Money', 2137),
('WB0000120', 'Wina5', 'Woodlands', 'FNB', 1800),
('WB0000121', 'Wina2', 'Libala', 'Airtel Money', 1219),
('WB0000122', 'Wina5', 'Woodlands', 'FNB', 3582),
('WB0000123', 'Wina3', 'Kabwata', 'Airtel Money', 760),
('WB0000124', 'Wina4', 'Mandevu', 'MTN Money', 2308),
('WB0000125', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 1941),
('WB0000126', 'Wina3', 'Kabwata', 'Airtel Money', 2068),
('WB0000127', 'Wina6', 'Matero East', 'MTN Money', 4242),
('WB0000128', 'Wina3', 'Kabwata', 'Airtel Money', 2587),
('WB0000129', 'Wina2', 'Libala', 'Zamtel Money', 4196),
('WB0000130', 'Wina3', 'Kabwata', 'Airtel Money', 1463),
('WB0000131', 'Wina5', 'Woodlands', 'FNB', 2199),
('WB0000132', 'Wina2', 'Libala', 'Airtel Money', 2956),
('WB0000133', 'Wina5', 'Woodlands', 'FNB', 1663),
('WB0000134', 'Wina3', 'Kabwata', 'Airtel Money', 2525),
('WB0000135', 'Wina4', 'Mandevu', 'Airtel Money', 4404),
('WB0000136', 'Wina3', 'Kabwata', 'MTN Money', 1012),
('WB0000137', 'Wina3', 'Kabwata', 'Airtel Money', 69),
('WB0000138', 'Wina3', 'Kabwata', 'Airtel Money', 4241),
('WB0000139', 'Wina4', 'Mandevu', 'MTN Money', 3379),
('WB0000140', 'Wina2', 'Libala', 'MTN Money', 3255),
('WB0000141', 'Wina3', 'Kabwata', 'Zanaco', 1705),
('WB0000142', 'Wina4', 'Mandevu', 'Airtel Money', 1039),
('WB0000143', 'Wina5', 'Woodlands', 'FNB', 254),
('WB0000144', 'Wina3', 'Kabwata', 'MTN Money', 870),
('WB0000145', 'Wina4', 'Mandevu', 'MTN Money', 772),
('WB0000146', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 1791),
('WB0000147', 'Wina3', 'Kabwata', 'Airtel Money', 3320),
('WB0000148', 'Wina4', 'Mandevu', 'Airtel Money', 4185),
('WB0000149', 'Wina1', 'Lusaka CBD', 'MTN Money', 100),
('WB0000150', 'Wina3', 'Kabwata', 'MTN Money', 3794),
('WB0000151', 'Wina6', 'Matero East', 'Airtel Money', 498),
('WB0000152', 'Wina3', 'Kabwata', 'Airtel Money', 2566),
('WB0000153', 'Wina2', 'Libala', 'Airtel Money', 4459),
('WB0000154', 'Wina3', 'Kabwata', 'Airtel Money', 3916),
('WB0000155', 'Wina5', 'Woodlands', 'FNB', 528),
('WB0000156', 'Wina2', 'Libala', 'FNB', 2067),
('WB0000157', 'Wina5', 'Woodlands', 'FNB', 1119),
('WB0000158', 'Wina3', 'Kabwata', 'Airtel Money', 1209),
('WB0000159', 'Wina4', 'Mandevu', 'Airtel Money', 1950),
('WB0000160', 'Wina3', 'Kabwata', 'MTN Money', 1268),
('WB0000161', 'Wina3', 'Kabwata', 'Zanaco', 1066),
('WB0000162', 'Wina3', 'Kabwata', 'Airtel Money', 4419),
('WB0000163', 'Wina4', 'Mandevu', 'Airtel Money', 2065),
('WB0000164', 'Wina2', 'Libala', 'FNB', 2663),
('WB0000165', 'Wina3', 'Kabwata', 'Airtel Money', 2075),
('WB0000166', 'Wina4', 'Mandevu', 'Zamtel Money', 3284),
('WB0000167', 'Wina5', 'Woodlands', 'Airtel Money', 425),
('WB0000168', 'Wina3', 'Kabwata', 'Zanaco', 1856),
('WB0000169', 'Wina4', 'Mandevu', 'Airtel Money', 405),
('WB0000170', 'Wina1', 'Lusaka CBD', 'FNB', 608),
('WB0000171', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 4143),
('WB0000172', 'Wina3', 'Kabwata', 'Airtel Money', 681),
('WB0000173', 'Wina6', 'Matero East', 'MTN Money', 4405),
('WB0000174', 'Wina3', 'Kabwata', 'Airtel Money', 3980),
('WB0000175', 'Wina2', 'Libala', 'Zamtel Money', 2510),
('WB0000176', 'Wina3', 'Kabwata', 'Airtel Money', 2807),
('WB0000177', 'Wina5', 'Woodlands', 'FNB', 474),
('WB0000178', 'Wina2', 'Libala', 'Airtel Money', 75),
('WB0000179', 'Wina5', 'Woodlands', 'FNB', 2581),
('WB0000180', 'Wina3', 'Kabwata', 'Airtel Money', 3938),
('WB0000181', 'Wina4', 'Mandevu', 'Airtel Money', 3419),
('WB0000182', 'Wina3', 'Kabwata', 'MTN Money', 1047),
('WB0000183', 'Wina3', 'Kabwata', 'Airtel Money', 205),
('WB0000184', 'Wina3', 'Kabwata', 'Airtel Money', 495),
('WB0000185', 'Wina4', 'Mandevu', 'MTN Money', 3107),
('WB0000186', 'Wina2', 'Libala', 'MTN Money', 2597),
('WB0000187', 'Wina3', 'Kabwata', 'Zanaco', 3049),
('WB0000188', 'Wina4', 'Mandevu', 'Airtel Money', 2713),
('WB0000189', 'Wina5', 'Woodlands', 'FNB', 1727),
('WB0000190', 'Wina3', 'Kabwata', 'MTN Money', 2060),
('WB0000191', 'Wina4', 'Mandevu', 'MTN Money', 268),
('WB0000192', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 2327),
('WB0000193', 'Wina3', 'Kabwata', 'Airtel Money', 3027),
('WB0000194', 'Wina4', 'Mandevu', 'Airtel Money', 897),
('WB0000195', 'Wina1', 'Lusaka CBD', 'MTN Money', 2275),
('WB0000196', 'Wina3', 'Kabwata', 'MTN Money', 1246),
('WB0000197', 'Wina6', 'Matero East', 'Airtel Money', 2768),
('WB0000198', 'Wina3', 'Kabwata', 'Airtel Money', 3082),
('WB0000199', 'Wina2', 'Libala', 'Airtel Money', 4307),
('WB0000200', 'Wina3', 'Kabwata', 'Airtel Money', 3664),
('WB0000201', 'Wina5', 'Woodlands', 'FNB', 3274),
('WB0000202', 'Wina2', 'Libala', 'FNB', 2854),
('WB0000203', 'Wina5', 'Woodlands', 'FNB', 1253),
('WB0000204', 'Wina3', 'Kabwata', 'Airtel Money', 812),
('WB0000205', 'Wina4', 'Mandevu', 'Airtel Money', 962),
('WB0000206', 'Wina3', 'Kabwata', 'MTN Money', 2219),
('WB0000207', 'Wina3', 'Kabwata', 'Zanaco', 4407),
('WB0000208', 'Wina3', 'Kabwata', 'Airtel Money', 3825),
('WB0000209', 'Wina4', 'Mandevu', 'Airtel Money', 2162),
('WB0000210', 'Wina2', 'Libala', 'FNB', 883),
('WB0000211', 'Wina3', 'Kabwata', 'Airtel Money', 1506),
('WB0000212', 'Wina4', 'Mandevu', 'Zamtel Money', 394),
('WB0000213', 'Wina5', 'Woodlands', 'Airtel Money', 4272),
('WB0000214', 'Wina3', 'Kabwata', 'Zanaco', 4187),
('WB0000215', 'Wina4', 'Mandevu', 'Airtel Money', 913),
('WB0000216', 'Wina1', 'Lusaka CBD', 'FNB', 3651),
('WB0000217', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 1000),
('WB0000218', 'Wina3', 'Kabwata', 'Airtel Money', 839),
('WB0000219', 'Wina6', 'Matero East', 'MTN Money', 1851),
('WB0000220', 'Wina3', 'Kabwata', 'Airtel Money', 1341),
('WB0000221', 'Wina2', 'Libala', 'Zamtel Money', 3150),
('WB0000222', 'Wina3', 'Kabwata', 'Airtel Money', 3050),
('WB0000223', 'Wina5', 'Woodlands', 'FNB', 4489),
('WB0000224', 'Wina2', 'Libala', 'Airtel Money', 3432),
('WB0000225', 'Wina5', 'Woodlands', 'FNB', 136),
('WB0000226', 'Wina3', 'Kabwata', 'Airtel Money', 2318),
('WB0000227', 'Wina4', 'Mandevu', 'Airtel Money', 4327),
('WB0000228', 'Wina3', 'Kabwata', 'MTN Money', 1653),
('WB0000229', 'Wina3', 'Kabwata', 'Airtel Money', 20),
('WB0000230', 'Wina3', 'Kabwata', 'Airtel Money', 1219),
('WB0000231', 'Wina4', 'Mandevu', 'MTN Money', 1508),
('WB0000232', 'Wina2', 'Libala', 'MTN Money', 1205),
('WB0000233', 'Wina3', 'Kabwata', 'Zanaco', 1589),
('WB0000234', 'Wina4', 'Mandevu', 'Airtel Money', 1280),
('WB0000235', 'Wina5', 'Woodlands', 'FNB', 335),
('WB0000236', 'Wina3', 'Kabwata', 'MTN Money', 2268),
('WB0000237', 'Wina4', 'Mandevu', 'MTN Money', 2815),
('WB0000238', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 4414),
('WB0000239', 'Wina3', 'Kabwata', 'Airtel Money', 654),
('WB0000240', 'Wina4', 'Mandevu', 'Airtel Money', 2180),
('WB0000241', 'Wina1', 'Lusaka CBD', 'MTN Money', 2869),
('WB0000242', 'Wina3', 'Kabwata', 'MTN Money', 3757),
('WB0000243', 'Wina6', 'Matero East', 'Airtel Money', 2038),
('WB0000244', 'Wina3', 'Kabwata', 'Airtel Money', 1344),
('WB0000245', 'Wina2', 'Libala', 'Airtel Money', 526),
('WB0000246', 'Wina3', 'Kabwata', 'Airtel Money', 192),
('WB0000247', 'Wina5', 'Woodlands', 'FNB', 866),
('WB0000248', 'Wina2', 'Libala', 'FNB', 3568),
('WB0000249', 'Wina5', 'Woodlands', 'FNB', 729),
('WB0000250', 'Wina3', 'Kabwata', 'Airtel Money', 3331),
('WB0000251', 'Wina4', 'Mandevu', 'Airtel Money', 336),
('WB0000252', 'Wina3', 'Kabwata', 'MTN Money', 976),
('WB0000253', 'Wina3', 'Kabwata', 'Zanaco', 89),
('WB0000254', 'Wina3', 'Kabwata', 'Airtel Money', 630),
('WB0000255', 'Wina4', 'Mandevu', 'Airtel Money', 3161),
('WB0000256', 'Wina2', 'Libala', 'FNB', 4200),
('WB0000257', 'Wina3', 'Kabwata', 'Airtel Money', 3887),
('WB0000258', 'Wina4', 'Mandevu', 'Zamtel Money', 4421),
('WB0000259', 'Wina5', 'Woodlands', 'Airtel Money', 1863),
('WB0000260', 'Wina3', 'Kabwata', 'Zanaco', 2465),
('WB0000261', 'Wina4', 'Mandevu', 'Airtel Money', 3775),
('WB0000262', 'Wina1', 'Lusaka CBD', 'FNB', 2897),
('WB0000263', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 3994),
('WB0000264', 'Wina3', 'Kabwata', 'Airtel Money', 586),
('WB0000265', 'Wina6', 'Matero East', 'MTN Money', 2562),
('WB0000266', 'Wina3', 'Kabwata', 'Airtel Money', 3867),
('WB0000267', 'Wina2', 'Libala', 'Zamtel Money', 4208),
('WB0000268', 'Wina3', 'Kabwata', 'Airtel Money', 4471),
('WB0000269', 'Wina5', 'Woodlands', 'FNB', 303),
('WB0000270', 'Wina2', 'Libala', 'Airtel Money', 4261),
('WB0000271', 'Wina5', 'Woodlands', 'FNB', 1122),
('WB0000272', 'Wina3', 'Kabwata', 'Airtel Money', 1396),
('WB0000273', 'Wina4', 'Mandevu', 'Airtel Money', 905),
('WB0000274', 'Wina3', 'Kabwata', 'MTN Money', 4002),
('WB0000275', 'Wina3', 'Kabwata', 'Airtel Money', 1591),
('WB0000276', 'Wina3', 'Kabwata', 'Airtel Money', 3353),
('WB0000277', 'Wina4', 'Mandevu', 'MTN Money', 3364),
('WB0000278', 'Wina2', 'Libala', 'MTN Money', 4129),
('WB0000279', 'Wina3', 'Kabwata', 'Zanaco', 1003),
('WB0000280', 'Wina4', 'Mandevu', 'Airtel Money', 2475),
('WB0000281', 'Wina5', 'Woodlands', 'FNB', 3597),
('WB0000282', 'Wina3', 'Kabwata', 'MTN Money', 1659),
('WB0000283', 'Wina4', 'Mandevu', 'MTN Money', 4163),
('WB0000284', 'Wina1', 'Lusaka CBD', 'Zamtel Money', 487),
('WB0000285', 'Wina3', 'Kabwata', 'Airtel Money', 3790),
('WB0000286', 'Wina4', 'Mandevu', 'Airtel Money', 2186),
('WB0000287', 'Wina1', 'Lusaka CBD', 'MTN Money', 1894),
('WB0000288', 'Wina3', 'Kabwata', 'MTN Money', 1458),
('WB0000289', 'Wina6', 'Matero East', 'Airtel Money', 875),
('WB0000290', 'Wina3', 'Kabwata', 'Airtel Money', 189),
('WB0000291', 'Wina2', 'Libala', 'Airtel Money', 4479),
('WB0000292', 'Wina3', 'Kabwata', 'Airtel Money', 3733),
('WB0000293', 'Wina5', 'Woodlands', 'FNB', 640),
('WB0000294', 'Wina2', 'Libala', 'FNB', 413),
('WB0000295', 'Wina5', 'Woodlands', 'FNB', 880),
('WB0000296', 'Wina3', 'Kabwata', 'Airtel Money', 2921),
('WB0000297', 'Wina4', 'Mandevu', 'Airtel Money', 3428),
('WB0000298', 'Wina3', 'Kabwata', 'MTN Money', 4103),
('WB0000299', 'Wina3', 'Kabwata', 'Zanaco', 2610),
('WB0000300', 'Wina3', 'Kabwata', 'Airtel Money', 3813),
('WB0000301', 'Wina4', 'Mandevu', 'Airtel Money', 1899),
('WB0000302', 'Wina2', 'Libala', 'FNB', 1284),
('WB0000303', 'Wina3', 'Kabwata', 'Airtel Money', 2928),
('WB0000304', 'Wina4', 'Mandevu', 'Zamtel Money', 301),
('WB0000305', 'Wina5', 'Woodlands', 'Airtel Money', 3672),
('WB0000306', 'Wina3', 'Kabwata', 'Zanaco', 1542),
('WB0000307', 'Wina4', 'Mandevu', 'Airtel Money', 2001),
('WB0000308', 'Wina1', 'Lusaka CBD', 'FNB', 3166);

-- Import from raw table into transactions (id lookups + computed revenue/tax)
INSERT INTO transactions (
    transaction_code,
    booth_id,
    service_id,
    user_id,
    transaction_amount,
    revenue_generated,
    tax_amount,
    transaction_date
)
SELECT r.transaction_code,
       b.booth_id,
       s.service_id,
       NULL,
       r.transaction_amount,
       r.transaction_amount * s.revenue_per_kwacha AS revenue_generated,
       (r.transaction_amount * s.revenue_per_kwacha) * 0.15 AS tax_amount,
       NOW()
FROM seed_transactions_raw r
JOIN booths b ON b.booth_name = r.booth_name
JOIN services s ON s.service_name = r.service_name
ON DUPLICATE KEY UPDATE
    transactions.transaction_amount = VALUES(transaction_amount),
    transactions.revenue_generated = VALUES(revenue_generated),
    transactions.tax_amount = VALUES(tax_amount);
