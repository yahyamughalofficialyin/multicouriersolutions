-- MySQL Database Schema for Multi Courier Solutions
-- Import this file into phpMyAdmin or run it in your MySQL command line.

CREATE DATABASE IF NOT EXISTS multicourier_db;
USE multicourier_db;

-- 1. Users (Admin Authentications)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin User (Username: multicouriersolutions@shaheencodecrafters, Password: Multicourier7861)
INSERT INTO users (username, password_hash, email) VALUES 
('multicouriersolutions@shaheencodecrafters', '$2y$10$Yj6zWeD5/F8jYzCz759JAuUG/NfMeNKXqhBm/3QXM02H0X5qy8dxC', 'multicouriersolutions@shaheencodecrafters')
ON DUPLICATE KEY UPDATE id=id;


-- 2. Shipments / Bookings
CREATE TABLE IF NOT EXISTS shipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(50) NOT NULL UNIQUE,
    sender_name VARCHAR(100) NOT NULL,
    sender_phone VARCHAR(50) NOT NULL,
    sender_address TEXT NOT NULL,
    receiver_name VARCHAR(100) NOT NULL,
    receiver_phone VARCHAR(50) NOT NULL,
    receiver_address TEXT NOT NULL,
    weight DECIMAL(10,2) NOT NULL DEFAULT 1.0,
    length DECIMAL(10,2) DEFAULT 0,
    width DECIMAL(10,2) DEFAULT 0,
    height DECIMAL(10,2) DEFAULT 0,
    speed VARCHAR(50) NOT NULL DEFAULT 'standard',
    insurance TINYINT(1) DEFAULT 0,
    base_cost INT NOT NULL DEFAULT 0,
    tax INT NOT NULL DEFAULT 0,
    total_cost INT NOT NULL DEFAULT 0,
    current_status VARCHAR(50) NOT NULL DEFAULT 'booked',
    current_location VARCHAR(100) NOT NULL DEFAULT 'Karachi Hub Office',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Shipment Status Logs (Chronology Timeline)
CREATE TABLE IF NOT EXISTS shipment_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shipment_id) REFERENCES shipments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed a default tracking example (Tracking ID: MCS-5829103-PK)
INSERT INTO shipments (id, tracking_id, sender_name, sender_phone, sender_address, receiver_name, receiver_phone, receiver_address, weight, speed, insurance, base_cost, tax, total_cost, current_status, current_location) VALUES
(1, 'MCS-5829103-PK', 'Zara Malik', '+92 300 1234567', 'DHA Phase 6, Karachi', 'Sara Malik', '+92 312 9876543', 'F-7/2, Islamabad', 1.5, 'standard', 1, 285, 46, 331, 'delivered', 'Islamabad Sorting Hub')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO shipment_logs (shipment_id, status, location, description, log_time) VALUES
(1, 'booked', 'Karachi Hub Office', 'Shipment booked and airway bill generated.', '2026-06-15 11:00:00'),
(1, 'picked_up', 'Karachi Hub Office', 'Courier rider received package from sender.', '2026-06-15 14:30:00'),
(1, 'in_transit', 'Karachi Mega Hub', 'Sorted and routed to regional distribution hub.', '2026-06-15 21:45:00'),
(1, 'out_for_delivery', 'Islamabad Sorting Hub', 'Courier driver dispatched with package to receiver.', '2026-06-16 08:15:00'),
(1, 'delivered', 'Islamabad Sorting Hub', 'Package successfully handed over to receiver (Signed: Sara Malik).', '2026-06-16 10:32:00')
ON DUPLICATE KEY UPDATE id=id;

-- 4. Courier Partners
CREATE TABLE IF NOT EXISTS partners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    base_multiplier DECIMAL(5,2) NOT NULL DEFAULT 1.00,
    speed_desc VARCHAR(100) NOT NULL,
    rating DECIMAL(2,1) NOT NULL DEFAULT 4.5,
    specialties TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default partners
INSERT INTO partners (name, code, base_multiplier, speed_desc, rating, specialties) VALUES
('Multi Express', 'MCS', 1.00, 'Same Day / Next Day', 5.0, 'Priority corridors, high security, instant payments'),
('TCS Logistics', 'TCS', 1.25, '1 - 2 Business Days', 4.8, 'National reach, large regional offices presence'),
('Leopards Courier', 'LEO', 1.15, '2 - 3 Business Days', 4.7, 'Overland freight solutions, COD volume handling'),
('M&P Express', 'M&P', 1.10, '2 - 3 Business Days', 4.5, 'E-commerce integration APIs, fast customs routing'),
('TRAX Logistics', 'TRAX', 0.95, '3 - 4 Business Days', 4.2, 'Competitive bulk packaging rates, COD app support')
ON DUPLICATE KEY UPDATE code=code;

-- 5. FAQs
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default FAQs
INSERT INTO faqs (category, question, answer) VALUES
('tracking', 'How do I track my shipment?', 'Simply enter your Waybill tracking ID (e.g. MCS-5829103-PK) in the tracking widget on our Home Page or Track Shipment page. You will see a chronological layout of regional hubs scanned, dispatch logs, and proof signatures.'),
('booking', 'Can I modify delivery locations after booking?', 'Addresses can be modified before our courier rider receives the parcel from the pickup location. Once in transit, adjustments require placing a return-to-origin hold via corporate panels.'),
('payments', 'What is the cash settlement timeline for COD accounts?', 'For standard Professional merchants, COD cash collection settlements are executed twice a week (48-hour holds). Custom Enterprise pricing offers direct daily reconciliations.'),
('tracking', 'Why is my tracking ID showing "Not Found"?', 'Waybills can take up to 2 hours to sync with terminal sorting engines after generation. If your ID is still not found after 6 hours, please reach out to customer support.')
ON DUPLICATE KEY UPDATE id=id;

-- 6. Careers
CREATE TABLE IF NOT EXISTS careers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default job openings
INSERT INTO careers (title, department, location, description) VALUES
('Node.js API Engineer', 'Technology', 'Karachi (Hybrid)', 'Architecting high-throughput REST API frameworks and webhooks to synchronize sorting nodes with e-commerce databases.'),
('Terminal Hub Manager', 'Operations', 'Lahore (On-site)', 'Supervise inbound parcel sorting conveyor systems, terminal distribution trucks scheduling, and COD receipts checks.'),
('Fleet Supervisor', 'Last-Mile', 'Islamabad (On-site)', 'Coordinate metro delivery courier fleets, last-mile mapping directions routes, and mobile application scanner usage.')
ON DUPLICATE KEY UPDATE id=id;

-- 7. Applications
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    career_id INT NOT NULL,
    applicant_name VARCHAR(100) NOT NULL,
    applicant_email VARCHAR(100) NOT NULL,
    cv_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (career_id) REFERENCES careers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Contact Inquiries
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Page Text Content CMS
CREATE TABLE IF NOT EXISTS page_contents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(50) NOT NULL,
    section_key VARCHAR(50) NOT NULL,
    content_key VARCHAR(50) NOT NULL,
    content_value TEXT NOT NULL,
    UNIQUE KEY (page_key, section_key, content_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default page texts for customization through CMS
INSERT INTO page_contents (page_key, section_key, content_key, content_value) VALUES
('home', 'hero', 'badge', 'Enterprise Shipping Platform'),
('home', 'hero', 'title', 'Advanced Logistics.<br><span class="text-gradient">Simplified.</span>'),
('home', 'hero', 'desc', 'Compare live courier rates, generate dynamic booking receipts, and track all packages across our unified global shipping hub in one click.'),
('home', 'services', 'badge', 'Comprehensive Shipping'),
('home', 'services', 'title', 'Our Core Logistics Solutions'),
('home', 'services', 'desc', 'Reliable freight transportation, dynamic order fulfillment, and last-mile dispatch custom-built for scaling companies.'),
('about', 'hero', 'badge', 'Our Story'),
('about', 'hero', 'title', 'Connecting the World, <span class="text-gradient">One Package</span> at a Time.'),
('about', 'hero', 'desc', 'Founded with a mission to bridge logistical bottlenecks by introducing smart integrations, robust dispatch APIs, and a premium delivery footprint.'),
('services', 'hero', 'badge', 'Enterprise Portfolio'),
('services', 'hero', 'title', 'Flexible Logistics for <span class="text-gradient">Every Demand</span>'),
('services', 'hero', 'desc', 'Whether you are sending a critical document across the city or importing containers from overseas, we have a custom route designed for you.')
ON DUPLICATE KEY UPDATE content_value=VALUES(content_value);

-- 10. Site Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Multi Courier Solutions'),
('support_phone', '+92 21 111 222 333'),
('api_phone', '+92 21 111 222 444'),
('support_email', 'support@multicourier.com'),
('sales_email', 'sales@multicourier.com'),
('address', 'Suite 402, 4th Floor, Horizon Business Plaza, Main Shahrah-e-Faisal, Karachi, Pakistan.')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- 11. Employees
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Booking', 'Operation', 'Rider') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Alter shipments table to add new booking fields
ALTER TABLE shipments ADD COLUMN customer_type ENUM('Walking', 'Corporate') DEFAULT 'Walking';
ALTER TABLE shipments ADD COLUMN account_no VARCHAR(50) DEFAULT '0';
ALTER TABLE shipments ADD COLUMN product_type VARCHAR(50) DEFAULT 'Domestic';
ALTER TABLE shipments ADD COLUMN product_subtype VARCHAR(50) DEFAULT 'Express';
ALTER TABLE shipments ADD COLUMN sender_cnic VARCHAR(20) DEFAULT '';
ALTER TABLE shipments ADD COLUMN sender_email VARCHAR(100) DEFAULT '';
ALTER TABLE shipments ADD COLUMN receiver_cnic VARCHAR(20) DEFAULT '';
ALTER TABLE shipments ADD COLUMN receiver_email VARCHAR(100) DEFAULT '';
ALTER TABLE shipments ADD COLUMN delivery_instructions TEXT DEFAULT NULL;
ALTER TABLE shipments ADD COLUMN contents_items VARCHAR(255) DEFAULT '';
ALTER TABLE shipments ADD COLUMN contents_value INT DEFAULT 0;
ALTER TABLE shipments ADD COLUMN insurance_covered TINYINT(1) DEFAULT 0;
ALTER TABLE shipments ADD COLUMN insurance_charge INT DEFAULT 0;
ALTER TABLE shipments ADD COLUMN pieces INT DEFAULT 1;
ALTER TABLE shipments ADD COLUMN box_charge INT DEFAULT 0;
ALTER TABLE shipments ADD COLUMN cellophane_charge INT DEFAULT 0;
ALTER TABLE shipments ADD COLUMN flyer_charge INT DEFAULT 0;
ALTER TABLE shipments ADD COLUMN manifest_no VARCHAR(50) DEFAULT NULL;
ALTER TABLE shipments ADD COLUMN cash_sheet_no VARCHAR(50) DEFAULT NULL;
ALTER TABLE shipments ADD COLUMN booked_by_employee_id INT DEFAULT NULL;
ALTER TABLE shipments ADD COLUMN booking_attached VARCHAR(10) DEFAULT 'Yes';
ALTER TABLE shipments ADD COLUMN rider_manifest_no VARCHAR(50) DEFAULT NULL;

-- 12. Manifests
CREATE TABLE IF NOT EXISTS manifests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manifest_no VARCHAR(50) UNIQUE NOT NULL,
    generated_by INT NOT NULL,
    status VARCHAR(50) DEFAULT 'underoperation',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Cash Deposit Sheets
CREATE TABLE IF NOT EXISTS cash_sheets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cash_sheet_no VARCHAR(50) UNIQUE NOT NULL,
    total_cash INT NOT NULL,
    generated_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 14. Rider Manifests
CREATE TABLE IF NOT EXISTS rider_manifests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rider_manifest_no VARCHAR(50) UNIQUE NOT NULL,
    rider_id INT NOT NULL,
    operation_type ENUM('pickup', 'deliver') NOT NULL,
    assigned_by INT NOT NULL,
    status VARCHAR(50) DEFAULT 'assigned',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


