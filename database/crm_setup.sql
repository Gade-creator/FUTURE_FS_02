-- ============================================================
-- FUTURE_FS_02 | Mini CRM System — Gadisa Gutema
-- Run this file first in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS future_crm;
USE future_crm;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin: admin / admin123
-- Password is hashed with PHP password_hash()
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Note: The hash above = 'admin123' (bcrypt)
-- To change password, generate a new hash with: password_hash('yourpassword', PASSWORD_DEFAULT)

-- Leads table
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    company VARCHAR(100),
    source ENUM('website','referral','social_media','email','cold_call','other') DEFAULT 'website',
    status ENUM('new','contacted','qualified','converted','lost') DEFAULT 'new',
    priority ENUM('low','medium','high') DEFAULT 'medium',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Follow-ups table
CREATE TABLE IF NOT EXISTS followups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lead_id INT NOT NULL,
    note TEXT NOT NULL,
    follow_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
);

-- Sample leads data
INSERT INTO leads (name, email, phone, company, source, status, priority, notes) VALUES
('Abebe Bekele', 'abebe@example.com', '+251911234567', 'Bekele Trading', 'website', 'new', 'high', 'Interested in web development services'),
('Sara Tesfaye', 'sara@techcorp.com', '+251922345678', 'TechCorp ET', 'referral', 'contacted', 'medium', 'Needs a mobile app for their business'),
('Dawit Haile', 'dawit@startup.io', '+251933456789', 'StartupHub', 'social_media', 'qualified', 'high', 'Looking for full-stack developer for 3-month project'),
('Meron Alemu', 'meron@shop.com', '+251944567890', 'Meron Shop', 'email', 'converted', 'low', 'Completed e-commerce website project'),
('Yonas Girma', 'yonas@gmail.com', NULL, NULL, 'cold_call', 'lost', 'low', 'Not interested at this time');
