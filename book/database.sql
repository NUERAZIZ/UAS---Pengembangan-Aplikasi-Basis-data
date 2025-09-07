-- Database schema for booking system
CREATE DATABASE IF NOT EXISTS appointment_booking;
USE appointment_booking;

-- Branches table
CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'branch') NOT NULL,
    branch_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL
);

-- Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    no_telp VARCHAR(20) NOT NULL,
    description TEXT,
    appointment_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    branch_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO branches (name, address) VALUES 
('Main Branch', '123 Main Street, City Center'),
('North Branch', '456 North Avenue, North District'),
('South Branch', '789 South Road, South District');

INSERT INTO users (username, password, role, branch_id) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL),
('branch1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'branch', 1),
('branch2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'branch', 2),
('branch3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'branch', 3);

-- Sample appointments
INSERT INTO appointments (name, no_telp, description, appointment_date, start_time, end_time, branch_id, status) VALUES 
('John Doe', '081234567890', 'Regular checkup appointment', '2025-01-20', '09:00:00', '10:00:00', 1, 'pending'),
('Jane Smith', '081234567891', 'Consultation meeting', '2025-01-21', '10:30:00', '11:30:00', 1, 'approved'),
('Bob Johnson', '081234567892', 'Follow-up appointment', '2025-01-22', '14:00:00', '15:00:00', 2, 'pending'),
('Alice Brown', '081234567893', 'Initial consultation', '2025-01-23', '11:00:00', '12:00:00', 3, 'approved');