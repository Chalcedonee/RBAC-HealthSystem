
-- =========================================
-- RBAC HEALTHCARE MANAGEMENT SYSTEM
-- INITIAL DATABASE DATA
-- =========================================

-- 1. Insert default system roles
INSERT IGNORE INTO roles (role_name)
VALUES
    ('Admin'),
    ('Doctor'),
    ('Receptionist'),
    ('Nurse');


-- 2. Insert system permissions
INSERT IGNORE INTO permissions (permission_name)
VALUES
    ('manage_users'),
    ('register_patients'),
    ('create_records'),
    ('view_records'),
    ('edit_records'),
    ('mark_records_done');


-- 3. Admin: Full access
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r
CROSS JOIN permissions p
WHERE r.role_name = 'Admin';


-- 4. Doctor: View, edit and complete patient records
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r
CROSS JOIN permissions p
WHERE r.role_name = 'Doctor'
AND p.permission_name IN (
    'view_records',
    'edit_records',
    'mark_records_done'
);


-- 5. Nurse: Create and view patient records
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r
CROSS JOIN permissions p
WHERE r.role_name = 'Nurse'
AND p.permission_name IN (
    'create_records',
    'view_records'
);


-- 6. Receptionist: Register patients
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r
CROSS JOIN permissions p
WHERE r.role_name = 'Receptionist'
AND p.permission_name = 'register_patients';
