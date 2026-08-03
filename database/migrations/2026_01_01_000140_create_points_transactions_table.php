<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // customer
            $table->enum('type', ['earned', 'redeemed', 'expired', 'adjusted', 'bonus'])->default('earned');
            $table->integer('points'); // positive = earned, negative = spent
            $table->unsignedInteger('balance_after'); // running balance
            $table->string('description')->nullable();
            $table->morphs('source'); // polymorphic: Visit, RewardRedemption, Campaign, etc.
            $table->timestamps();

            $table->index(['business_id', 'user_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_transactions');
    }
};
