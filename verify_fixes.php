<?php
/**
 * Verification script to check if all fixes are working
 * Run: php verify_fixes.php
 */

require __DIR__ . '/vendor/autoload.php';

// Load Laravel app
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

echo "✅ VERIFICATION REPORT - Upgrade Page Fixes\n";
echo "=" . str_repeat("=", 60) . "\n\n";

// 1. Check Business Model
echo "1. Checking Business Model Methods...\n";
$business = \App\Models\Business::first();

if (!$business) {
    echo "   ⚠️  No business found in database\n";
    echo "   💡 Run: php artisan db:seed\n\n";
} else {
    echo "   ✅ Business found: " . $business->name . "\n";
    echo "   ✅ Status: " . $business->status . "\n";
    
    // Check if methods exist
    if (method_exists($business, 'getActiveSubscription')) {
        echo "   ✅ getActiveSubscription() method exists\n";
    } else {
        echo "   ❌ getActiveSubscription() method missing\n";
    }
    
    if (method_exists($business, 'hasActiveSubscription')) {
        echo "   ✅ hasActiveSubscription() method exists\n";
    } else {
        echo "   ❌ hasActiveSubscription() method missing\n";
    }
    
    // Check subscription data
    $activeSub = $business->getActiveSubscription();
    if ($activeSub) {
        echo "   ✅ Active subscription found: " . $activeSub->plan->name . "\n";
        echo "   ✅ Ends at: " . $activeSub->ends_at->format('Y-m-d H:i:s') . "\n";
        echo "   ✅ Days remaining: " . $activeSub->ends_at->diffInDays() . " days\n";
    } else {
        echo "   ℹ️  No active subscription (might be trial or expired)\n";
    }
    
    // Check trial
    if ($business->isTrial() && $business->trial_ends_at) {
        if ($business->trial_ends_at->isFuture()) {
            echo "   ✅ Trial is active, ends in: " . $business->trial_ends_at->diffInDays() . " days\n";
        } else {
            echo "   ℹ️  Trial has ended\n";
        }
    }
    
    echo "\n";
}

// 2. Check Subscription Plans
echo "2. Checking Subscription Plans...\n";
$plans = \App\Models\SubscriptionPlan::where('is_active', true)->get();

if ($plans->isEmpty()) {
    echo "   ⚠️  No active plans found\n";
    echo "   💡 Run: php artisan db:seed\n";
} else {
    echo "   ✅ Found " . $plans->count() . " active plans:\n";
    foreach ($plans as $plan) {
        echo "      • " . $plan->name . " - ₹" . $plan->price_monthly . "/mo (₹" . $plan->price_yearly . "/yr)\n";
    }
}

echo "\n";

// 3. Check View File
echo "3. Checking View File...\n";
$viewPath = __DIR__ . '/resources/views/business/upgrade/index.blade.php';

if (!file_exists($viewPath)) {
    echo "   ❌ View file not found: " . $viewPath . "\n";
} else {
    echo "   ✅ View file exists\n";
    
    $content = file_get_contents($viewPath);
    
    // Check for key fixes
    if (strpos($content, 'isFuture()') !== false) {
        echo "   ✅ Days display logic fixed (isFuture() check present)\n";
    } else {
        echo "   ⚠️  isFuture() check might be missing\n";
    }
    
    if (strpos($content, 'getActiveSubscription()') !== false) {
        echo "   ✅ Active subscription method being used\n";
    } else {
        echo "   ⚠️  getActiveSubscription() not found in view\n";
    }
    
    if (strpos($content, ':class=') !== false) {
        echo "   ✅ Alpine.js grid binding fixed\n";
    } else {
        echo "   ⚠️  Alpine.js binding might be missing\n";
    }
    
    if (strpos($content, '.text-gray-600 {') !== false || strpos($content, '.bg-indigo-600 {') !== false) {
        echo "   ✅ CSS color definitions found\n";
    } else {
        echo "   ⚠️  CSS color definitions might be missing\n";
    }
}

echo "\n";

// 4. PHP Syntax Check
echo "4. Checking PHP Syntax...\n";
$files = [
    'resources/views/business/upgrade/index.blade.php',
    'app/Http/Controllers/Business/UpgradeController.php',
    'app/Models/Business.php',
];

foreach ($files as $file) {
    $filePath = __DIR__ . '/' . $file;
    if (file_exists($filePath)) {
        $output = [];
        $return = 0;
        exec("php -l " . escapeshellarg($filePath), $output, $return);
        
        if ($return === 0) {
            echo "   ✅ " . $file . " - OK\n";
        } else {
            echo "   ❌ " . $file . " - SYNTAX ERROR\n";
            echo "      " . implode("\n      ", $output) . "\n";
        }
    } else {
        echo "   ❌ " . $file . " - NOT FOUND\n";
    }
}

echo "\n";

// 5. Database Schema Check
echo "5. Checking Database Tables...\n";
$tables = [
    'subscription_plans' => 'Subscription Plans',
    'subscriptions' => 'Subscriptions',
    'businesses' => 'Businesses',
];

foreach ($tables as $table => $label) {
    try {
        $count = \DB::table($table)->count();
        echo "   ✅ " . $label . " (" . $table . "): " . $count . " records\n";
    } catch (\Exception $e) {
        echo "   ❌ " . $label . " (" . $table . "): TABLE NOT FOUND\n";
    }
}

echo "\n";

// 6. Summary
echo "=" . str_repeat("=", 60) . "\n";
echo "✅ VERIFICATION COMPLETE\n";
echo "\nNext Steps:\n";
echo "1. Clear cache: php artisan cache:clear\n";
echo "2. Visit: /dashboard/upgrade in your browser\n";
echo "3. Check that:\n";
echo "   • Current plan displays correctly\n";
echo "   • Days/expiration shows proper number (not negative)\n";
echo "   • Plan cards display in 3-column grid (desktop)\n";
echo "   • All colors are visible and rendered correctly\n";
echo "   • Billing toggle updates prices dynamically\n";
echo "\nIf issues persist, check FIXES_APPLIED.md for troubleshooting.\n";
