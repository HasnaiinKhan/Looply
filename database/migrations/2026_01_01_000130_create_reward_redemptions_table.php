<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reward_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reward_id')->constrained()->cascadeOnDelete();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // customer
            $table->foreignId('branch_id')->nullable()->constrained('business_branches')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete(); // staff
            $table->string('redemption_code')->unique(); // unique code shown to customer
            $table->unsignedInteger('points_used')->default(0);
            $table->enum('status', ['pending', 'verified', 'expired', 'cancelled'])->default('pending');
            $table->timestamp('expires_at')->nullable(); // redemption code expiry
            $table->timestamp('redeemed_at')->nullable(); // when staff verified it
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'user_id']);
            $table->index(['redemption_code']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_redemptions');
    }
};
