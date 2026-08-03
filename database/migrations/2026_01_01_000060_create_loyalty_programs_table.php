<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loyalty_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('name')->default('Loyalty Program');
            $table->enum('type', ['visit_based', 'points_based', 'spend_based'])->default('visit_based');

            // Visit-based config
            $table->unsignedInteger('visits_per_reward')->nullable(); // e.g. every 10 visits

            // Points-based config
            $table->decimal('spend_per_point', 10, 2)->nullable(); // e.g. ₹10 = 1 point
            $table->unsignedInteger('points_per_visit')->nullable(); // fixed points per visit

            // Spend-based config
            $table->decimal('min_spend_per_visit', 10, 2)->nullable();

            // Visit verification
            $table->enum('visit_verification', ['staff_scan', 'auto', 'pin_code'])->default('staff_scan');
            $table->string('verification_pin')->nullable(); // if pin_code method

            // Cooldown to prevent fraud (minutes between valid visits)
            $table->unsignedInteger('visit_cooldown_minutes')->default(60);

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('business_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_programs');
    }
};
