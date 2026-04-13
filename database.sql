-- ============================================================
-- FUTURE_FS_02: Mini CRM System
-- Author: Gadisa Gutema
-- Run this in phpMyAdmin or MySQL CLI before using the app
-- ============================================================

CREATE DATABASE IF NOT EXISTS crm_db;
USE crm_db;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin: admin / admin123
INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Note: above hash = 'admin123' via bcrypt. If bcrypt fails, see config.php for plain fallback.

-- Leads table
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    source ENUM('website','referral','social_media','email_campaign','cold_call','other') DEFAULT 'website',
    status ENUM('new','contacted','converted','lost') DEFAULT 'new',
    notes TEXT,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample leads data
INSERT INTO leads (name, email, phone, source, status, notes, follow_up_date) VALUES
('Abebe Girma',    'abebe@gmail.com',   '+251911000001', 'website',       'new',       'Interested in web development services.',          '2026-04-15'),
('Tigist Alemu',   'tigist@yahoo.com',  '+251922000002', 'referral',      'contacted', 'Called twice. Waiting for budget confirmation.',   '2026-04-18'),
('Dawit Bekele',   'dawit@outlook.com', '+251933000003', 'social_media',  'converted', 'Signed contract for e-commerce project.',          NULL),
('Sara Haile',     'sara@gmail.com',    '+251944000004', 'email_campaign','new',        'No response yet. Send follow-up email.',           '2026-04-20'),
('Yonas Tesfaye',  'yonas@gmail.com',   '+251955000005', 'cold_call',     'lost',      'Not interested at this time.',                     NULL);
