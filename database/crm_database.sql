-- ============================================
-- FUTURE_FS_02 | Mini CRM System
-- Author: Gadisa Gutema
-- Database: crm_db
-- ============================================

CREATE DATABASE IF NOT EXISTS crm_db;
USE crm_db;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT_NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, full_name)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gadisa Gutema');
-- Note: The hash above is for 'admin123' using bcrypt
-- If it doesn't work, the config.php has a fallback plain-text check

-- Leads table
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    source ENUM('Website', 'LinkedIn', 'Referral', 'Email', 'Social Media', 'Other') DEFAULT 'Website',
    status ENUM('New', 'Contacted', 'Converted', 'Lost') DEFAULT 'New',
    subject VARCHAR(200),
    message TEXT,
    notes TEXT,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample leads data
INSERT INTO leads (name, email, phone, source, status, subject, message, notes) VALUES
('Abebe Kebede', 'abebe@email.com', '+251911234567', 'Website', 'New', 'Web Development Project', 'I need a website for my restaurant in Adama.', ''),
('Sara Tesfaye', 'sara@gmail.com', '+251922345678', 'LinkedIn', 'Contacted', 'Mobile App Development', 'Looking for Flutter developer for my startup.', 'Called on April 5 - interested, send proposal'),
('Yonas Girma', 'yonas@business.com', '+251933456789', 'Referral', 'Converted', 'E-Commerce Site', 'Need full e-commerce solution with payment.', 'Project confirmed - starting April 15'),
('Meron Alemu', 'meron@shop.et', '+251944567890', 'Social Media', 'New', 'Online Store', 'Want to sell clothes online.', ''),
('Dawit Haile', 'dawit@clinic.com', '+251955678901', 'Email', 'Contacted', 'Clinic Management System', 'Need patient management software.', 'Sent demo link - awaiting response');
