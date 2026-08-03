<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // customer
            $table->foreignId('branch_id')->nullable()->constrained('business_branches')->nullOnDelete();
            $table->foreignId('qr_code_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete(); // staff
            $table->decimal('spend_amount', 10, 2)->nullable(); // for spend-based loyalty
            $table->unsignedInteger('points_earned')->default(0);
            $table->unsignedInteger('stamps_earned')->default(0);
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('verified');
            $table->string('verification_method')->nullable(); // staff_scan, auto, pin_code
            $table->text('notes')->nullable();
            $table->timestamp('visited_at')->useCurrent();
            $table->timestamps();

            $table->index(['business_id', 'user_id']);
            $table->index(['business_id', 'visited_at']);
            $table->index(['user_id', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
