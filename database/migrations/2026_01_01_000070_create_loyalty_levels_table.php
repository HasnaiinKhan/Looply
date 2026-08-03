<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loyalty_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // Bronze, Silver, Gold, VIP
            $table->string('color')->default('#cd7f32'); // bronze color
            $table->string('icon')->nullable();
            $table->unsignedInteger('min_visits')->default(0);
            $table->unsignedInteger('max_visits')->nullable(); // null = unlimited
            $table->unsignedInteger('min_points')->default(0);
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->text('benefits')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('business_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_levels');
    }
};
