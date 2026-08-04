-- Update trial dates using Indian Standard Time (IST)
-- Trial started yesterday = 29 days remaining (30 day trial)

-- Set trial to 30 days from NOW (Indian time)
UPDATE businesses 
SET trial_ends_at = DATE_ADD(NOW(), INTERVAL 30 DAY),
    status = 'trial'
WHERE id = 1;

-- Verify the update (should show 30 days from now)
SELECT id, name, status, trial_ends_at, 
       DATEDIFF(trial_ends_at, NOW()) as days_remaining
FROM businesses
WHERE id = 1;

-- Alternative: Set specific date (30 days from today in India)
-- UPDATE businesses 
-- SET trial_ends_at = '2026-09-03 23:59:59'  -- 30 days from Aug 4
-- WHERE id = 1;
