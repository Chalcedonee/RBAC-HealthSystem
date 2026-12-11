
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
