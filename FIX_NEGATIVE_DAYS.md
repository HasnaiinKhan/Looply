# Fix: Negative Days Display Issue

## Problem

Trial/Subscription end date showing negative decimal: `-13.0435108478882 days`

## Root Cause

The trial date in the database is **in the past**, causing `diffInDays()` to return a negative decimal value.

## Solution

### Step 1: Update Trial Date in Database

Choose ONE method:

#### Method A: Using SQL (Easiest)

```sql
-- Update all past trial dates to 30 days from now
UPDATE businesses
SET trial_ends_at = DATE_ADD(NOW(), INTERVAL 30 DAY)
WHERE trial_ends_at IS NULL OR trial_ends_at < NOW();
```

Run this in your database client (phpMyAdmin, MySQL CLI, etc.)

#### Method B: Using PHP Script

```bash
php update_trial_date.php
```

This script is already created in the project.

#### Method C: Manual Update

```sql
-- Set specific date (Sep 4, 2026)
UPDATE businesses
SET trial_ends_at = '2026-09-04 12:00:00'
WHERE id = 1;
```

### Step 2: Clear Laravel Cache

```bash
php artisan cache:clear
```

### Step 3: Reload Page

Visit: `http://localhost/Looply/dashboard/upgrade`

## Expected Result

### BEFORE (Wrong)

```
Trial ends in -13.0435108478882 days
```

### AFTER (Correct)

```
Trial ends in 30 days
```

Or if no active trial/subscription:

- **The counter is completely hidden** (not displayed)

---

## What Changed in Code

### View File: `resources/views/business/upgrade/index.blade.php`

**Key improvements:**

1. Cast to `(int)` to remove decimals: `(int) $business->trial_ends_at->diffInDays()`
2. Check `isFuture()` before displaying
3. Only show expiry section if date is valid and in future
4. Completely hide section if no valid expiry

**Logic:**

```php
@php
    $showExpiry = false;
    $expiryDays = 0;

    // Check trial
    if ($business->trial_ends_at && $business->trial_ends_at->isFuture()) {
        $showExpiry = true;
        $expiryDays = (int) $business->trial_ends_at->diffInDays();
    }
    // Check subscription
    elseif ($business->getActiveSubscription() && $business->getActiveSubscription()->ends_at->isFuture()) {
        $showExpiry = true;
        $expiryDays = (int) $business->getActiveSubscription()->ends_at->diffInDays();
    }
@endphp

@if($showExpiry)
    <div class="text-right">
        <p class="text-xs text-gray-600">{{ $expiryLabel }}</p>
        <p class="text-lg font-bold text-indigo-600">{{ $expiryDays }} days</p>
    </div>
@endif
```

---

## Troubleshooting

### Still seeing negative days?

**Check 1: Verify database was updated**

```sql
SELECT id, name, trial_ends_at, NOW() as current_time
FROM businesses;
```

Look for `trial_ends_at` - it should be **after** `current_time`

**Check 2: Clear browser cache**

- Press: `Ctrl + Shift + Delete`
- Select: "All time"
- Click: "Clear"

**Check 3: Clear Laravel cache again**

```bash
php artisan cache:clear
php artisan view:clear
```

**Check 4: Check if business status is "trial"**

```sql
SELECT id, name, status, trial_ends_at FROM businesses;
```

If status is not "trial", update it:

```sql
UPDATE businesses
SET status = 'trial', trial_ends_at = DATE_ADD(NOW(), INTERVAL 30 DAY)
WHERE id = 1;
```

---

## Files Updated

1. **resources/views/business/upgrade/index.blade.php**
    - Added `(int)` cast to remove decimals
    - Added better validation
    - Completely hides expiry if no valid date

2. **app/Models/Business.php**
    - Added `getActiveSubscription()` method
    - Better subscription logic

---

## Testing

### Test Case 1: Active Trial (Future Date)

```sql
UPDATE businesses
SET status = 'trial', trial_ends_at = DATE_ADD(NOW(), INTERVAL 30 DAY)
WHERE id = 1;
```

**Expected:** Shows "Trial ends in 30 days" (or similar)

### Test Case 2: Expired Trial (Past Date)

```sql
UPDATE businesses
SET status = 'trial', trial_ends_at = DATE_SUB(NOW(), INTERVAL 10 DAY)
WHERE id = 1;
```

**Expected:** Does NOT show expiry counter (hidden)

### Test Case 3: Active Subscription

```sql
UPDATE businesses
SET status = 'active', trial_ends_at = NULL
WHERE id = 1;

-- Make sure there's an active subscription
SELECT * FROM subscriptions WHERE business_id = 1 AND status = 'active';
```

**Expected:** Shows "Subscription ends in X days"

---

## Summary

| Issue           | Before         | After               |
| --------------- | -------------- | ------------------- |
| Display         | -13.04... days | 30 days (or hidden) |
| Format          | Decimal        | Integer             |
| Validation      | None           | Future date check   |
| User Experience | Confusing      | Clear               |

---

## One-Line Fix (SQL)

Copy and paste this into your database:

```sql
UPDATE businesses SET trial_ends_at = DATE_ADD(NOW(), INTERVAL 30 DAY) WHERE trial_ends_at IS NULL OR trial_ends_at < NOW();
```

Then run:

```bash
php artisan cache:clear
```

Then reload the page. Done! ✅

---

## Questions?

1. **SQL not working?** - Use `update_trial_date.php` script instead
2. **Still negative?** - Check browser cache (Ctrl+Shift+Delete)
3. **Not showing anything?** - Check if database was actually updated
4. **Errors?** - Check `storage/logs/laravel.log`

For more help, see `README_FIXES.md`
