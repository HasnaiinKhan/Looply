<?php

namespace App\Console\Commands;

use App\Models\Business;
use Illuminate\Console\Command;

class UpdateTrialDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-trial-dates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update past trial dates to 30 days in the future';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating trial dates...\n');

        $businesses = Business::all();
        $updated = 0;
        $skipped = 0;

        foreach ($businesses as $business) {
            $this->line("Business: {$business->name}");

            if (!$business->trial_ends_at) {
                $this->line("  ℹ️  No trial date set\n");
                $skipped++;
                continue;
            }

            if ($business->trial_ends_at->isFuture()) {
                $this->line("  ✅ Trial is valid (ends: {$business->trial_ends_at->format('Y-m-d')})\n");
                $skipped++;
                continue;
            }

            // Update to 30 days from now
            $newDate = now()->addDays(30);
            $business->update(['trial_ends_at' => $newDate]);
            $this->line("  🔄 Updated from: {$business->trial_ends_at->format('Y-m-d')}");
            $this->line("     Updated to: {$newDate->format('Y-m-d')}\n");
            $updated++;
        }

        $this->info("\n" . str_repeat('=', 50));
        $this->info("✅ Update Complete");
        $this->info("   Updated: {$updated}");
        $this->info("   Skipped: {$skipped}");
        $this->info(str_repeat('=', 50));

        $this->line("\nNext step: php artisan cache:clear");
    }
}
