
-- =========================================
-- RBAC HEALTHCARE MANAGEMENT SYSTEM
-- DATABASE STRUCTURE
-- =========================================

-- Create Roles Table
CREATE TABLE roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);
