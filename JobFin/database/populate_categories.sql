-- Populate categories with icons
-- Run this to add/update category icons

-- First, let's insert categories if they don't exist
INSERT INTO categories (name, description, icon) VALUES
('Technology', 'Software, IT, and tech-related positions', 'laptop-code'),
('Healthcare', 'Medical and healthcare professionals', 'heartbeat'),
('Finance', 'Banking, accounting, and financial services', 'dollar-sign'),
('Marketing', 'Marketing, advertising, and communications', 'bullhorn'),
('Sales', 'Sales and business development roles', 'chart-line'),
('Education', 'Teaching and education positions', 'graduation-cap'),
('Engineering', 'Engineering and technical roles', 'cogs'),
('Design', 'Creative and design positions', 'palette'),
('Human Resources', 'HR and recruitment positions', 'users'),
('Customer Service', 'Support and service roles', 'headset'),
('Operations', 'Operations and logistics', 'tasks'),
('Legal', 'Legal and compliance roles', 'balance-scale')
ON DUPLICATE KEY UPDATE
    icon = VALUES(icon),
    description = VALUES(description);
