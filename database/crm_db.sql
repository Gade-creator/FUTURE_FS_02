-- ============================================================
-- Future Interns Task 2: Mini CRM System
-- Author: Gadisa Gutema | CIN: FIT/MAR26/FS13520
-- Database: crm_db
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

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- ^ This is bcrypt hash of 'admin123'. If bcrypt fails, see config.php for plain text fallback.

-- Leads table
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    source ENUM('Website','Referral','Social Media','Email Campaign','Walk-in','Other') DEFAULT 'Website',
    status ENUM('New','Contacted','Qualified','Converted','Lost') DEFAULT 'New',
    notes TEXT,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample leads data
INSERT INTO leads (name, email, phone, source, status, notes, follow_up_date) VALUES
('Abebe Kebede',   'abebe@gmail.com',   '+251911234567', 'Website',       'New',       'Interested in web development services.',        '2026-04-15'),
('Tigist Haile',   'tigist@email.com',  '+251922345678', 'Referral',      'Contacted', 'Called on April 5. Will follow up next week.',   '2026-04-20'),
('Yonas Tadesse',  'yonas@yahoo.com',   '+251933456789', 'Social Media',  'Qualified', 'Budget confirmed. Needs proposal by April 12.',  '2026-04-12'),
('Meron Alemu',    'meron@gmail.com',   '+251944567890', 'Email Campaign','Converted', 'Signed contract. Project starts April 22.',      NULL),
('Dawit Girma',    'dawit@outlook.com', '+251955678901', 'Walk-in',       'Lost',      'Budget too low. May return next quarter.',       NULL);
