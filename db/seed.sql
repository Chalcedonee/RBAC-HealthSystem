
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


-- Insert initial Admin account
INSERT INTO users (
    role_id,
    full_name,
    username,
    email,
    password_hash
)
SELECT
    role_id,
    'System Administrator',
    'admin',
    'admin@example.com',
    'admin123'
FROM roles
WHERE role_name = 'Admin'
AND NOT EXISTS (
    SELECT 1
    FROM users
    WHERE username = 'admin'
       OR email = 'admin@example.com'
);

INSERT IGNORE INTO permissions (permission_name) VALUES
('manage_users'),
('view_patients'),
('add_patients'),
('edit_patients'),
('delete_patients'),
('view_records'),
('edit_records'),
('record_vitals'),
('prescribe');

-- Admin: everything
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r CROSS JOIN permissions p
WHERE r.role_name = 'Admin';

-- Nurse: limited
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id FROM roles r, permissions p
WHERE r.role_name = 'Nurse'
AND p.permission_name IN ('view_patients','view_records','record_vitals');

-- Doctor
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id FROM roles r, permissions p
WHERE r.role_name = 'Doctor'
AND p.permission_name IN ('view_patients','edit_patients','view_records','edit_records','prescribe');

-- Receptionist
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id FROM roles r, permissions p
WHERE r.role_name = 'Receptionist'
AND p.permission_name IN ('view_patients','add_patients');