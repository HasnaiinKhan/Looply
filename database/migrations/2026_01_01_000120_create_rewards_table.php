<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['discount_amount', 'discount_percentage', 'free_product', 'free_service', 'bogo', 'custom'])->default('discount_amount');
            $table->decimal('discount_amount', 10, 2)->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->string('free_item_name')->nullable();
            $table->unsignedInteger('required_points')->nullable();
            $table->unsignedInteger('required_visits')->nullable();
            $table->unsignedInteger('required_stamps')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->unsignedInteger('usage_limit')->nullable(); // total global uses
            $table->unsignedInteger('per_customer_limit')->default(1);
            $table->unsignedInteger('total_redeemed')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('business_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
