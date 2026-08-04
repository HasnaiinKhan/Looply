-- Update trial dates to 30 days in the future
-- This fixes the negative days display issue

UPDATE businesses 
SET trial_ends_at = DATE_ADD(NOW(), INTERVAL 30 DAY)
WHERE status = 'trial' AND (trial_ends_at IS NULL OR trial_ends_at < NOW());

-- Verify the update
SELECT id, name, trial_ends_at, DATEDIFF(trial_ends_at, NOW()) as days_remaining
FROM businesses
WHERE status = 'trial';

-- Alternative: Set a specific future date
-- UPDATE businesses 
-- SET trial_ends_at = '2026-09-04 12:00:00'
-- WHERE status = 'trial';
