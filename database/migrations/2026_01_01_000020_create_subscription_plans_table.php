<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Starter, Growth, Pro
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price_monthly', 10, 2)->default(0);
            $table->decimal('price_yearly', 10, 2)->default(0);
            $table->unsignedInteger('max_branches')->default(1);
            $table->unsignedInteger('max_customers')->default(1000);
            $table->unsignedInteger('max_staff')->default(2);
            $table->unsignedInteger('max_qr_codes')->default(5);
            $table->boolean('has_campaigns')->default(false);
            $table->boolean('has_referrals')->default(false);
            $table->boolean('has_advanced_analytics')->default(false);
            $table->boolean('has_auto_reengagement')->default(false);
            $table->boolean('has_whatsapp')->default(false);
            $table->boolean('has_api_access')->default(false);
            $table->json('features')->nullable(); // additional feature flags
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
