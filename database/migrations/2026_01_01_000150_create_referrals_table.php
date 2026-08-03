<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('referrer_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('referral_code');
            $table->enum('status', ['pending', 'completed', 'rewarded', 'expired'])->default('pending');
            $table->unsignedInteger('referrer_points_awarded')->default(0);
            $table->unsignedInteger('referred_points_awarded')->default(0);
            $table->timestamp('converted_at')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'referrer_user_id']);
            $table->index('referral_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};
