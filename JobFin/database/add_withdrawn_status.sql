-- Add 'withdrawn' status to applications table
-- Run this to fix the withdrawn status issue

ALTER TABLE applications 
MODIFY COLUMN status ENUM('pending', 'reviewed', 'shortlisted', 'interview', 'rejected', 'accepted', 'withdrawn') DEFAULT 'pending';

-- Verify the change
SHOW COLUMNS FROM applications LIKE 'status';

-- Display success message
SELECT '✅ Successfully added withdrawn status to applications table!' AS Result;
