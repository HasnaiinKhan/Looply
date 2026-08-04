<?php
/**
 * Script to update trial dates to future dates
 * Run: php update_trial_date.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

echo "Updating trial dates...\n\n";

// Update all businesses with past trial dates
$businesses = \App\Models\Business::all();

foreach ($businesses as $business) {
    echo "Business: " . $business->name . "\n";
    
    if ($business->trial_ends_at) {
        echo "  Current trial_ends_at: " . $business->trial_ends_at->format('Y-m-d H:i:s') . "\n";
        echo "  Is past: " . ($business->trial_ends_at->isPast() ? "YES - UPDATING" : "NO - SKIP") . "\n";
        
        if ($business->trial_ends_at->isPast()) {
            // Update to 30 days from now
            $newDate = now()->addDays(30);
            $business->update(['trial_ends_at' => $newDate]);
            echo "  ✅ Updated to: " . $newDate->format('Y-m-d H:i:s') . "\n";
        }
    } else {
        echo "  No trial date set\n";
    }
    
    echo "\n";
}

echo "✅ Done! All trial dates updated.\n";
