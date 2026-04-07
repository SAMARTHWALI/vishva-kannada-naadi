-- FIX_ADMIN_USER.sql
-- Run this in phpMyAdmin SQL tab to create/fix the admin user

-- First, delete any existing admin user to avoid duplicates
DELETE FROM staff_users WHERE email = 'admin@vishwakkannada.com';

-- Insert the admin user with correct password hash for 'admin123'
INSERT INTO staff_users (name, email, password, role, status) VALUES 
('System Admin', 'admin@vishwakkannada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Verify the user was created
SELECT id, name, email, role, status FROM staff_users WHERE email = 'admin@vishwakkannada.com';
