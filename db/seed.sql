
-- =========================================
-- RBAC HEALTHCARE MANAGEMENT SYSTEM
-- INITIAL DATABASE DATA
-- =========================================

-- Insert default system roles
INSERT IGNORE INTO roles (role_name)
VALUES
    ('Admin'),
    ('Doctor'),
    ('Receptionist'),
    ('Nurse');
