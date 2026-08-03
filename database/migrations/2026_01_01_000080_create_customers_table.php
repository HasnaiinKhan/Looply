<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // customer_businesses is the pivot / per-business loyalty record
        Schema::create('customer_businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // the customer
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('loyalty_level_id')->nullable()->constrained()->nullOnDelete();

            // Loyalty metrics
            $table->unsignedInteger('total_visits')->default(0);
            $table->unsignedInteger('total_points')->default(0);
            $table->unsignedInteger('available_points')->default(0);
            $table->unsignedInteger('redeemed_points')->default(0);
            $table->unsignedInteger('total_stamps')->default(0); // for stamp-card style
            $table->unsignedInteger('current_stamp_card_count')->default(0); // stamps on current card

            // Referrals
            $table->string('referral_code')->nullable()->unique();
            $table->foreignId('referred_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('total_referrals')->default(0);

            // Engagement
            $table->timestamp('last_visit_at')->nullable();
            $table->timestamp('joined_at')->useCurrent();

            // Engagement status for re-engagement
            $table->enum('engagement_status', ['active', 'at_risk', 'inactive', 'lost'])->default('active');

            // Customer notes by business
            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->unique(['user_id', 'business_id']);
            $table->index(['business_id', 'engagement_status']);
            $table->index(['business_id', 'last_visit_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_businesses');
    }
};
