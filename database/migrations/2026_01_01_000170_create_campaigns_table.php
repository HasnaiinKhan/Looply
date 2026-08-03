<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('message');
            $table->enum('type', ['manual', 'scheduled', 'automated'])->default('manual');
            $table->enum('trigger', ['inactive_7', 'inactive_15', 'inactive_30', 'inactive_60', 'birthday', 'new_customer', 'level_up', 'manual'])->default('manual');
            $table->enum('channel', ['email', 'sms', 'whatsapp', 'push'])->default('email');
            $table->json('target_segment')->nullable(); // filter criteria
            $table->unsignedInteger('bonus_points')->default(0);
            $table->string('coupon_code')->nullable();
            $table->enum('status', ['draft', 'scheduled', 'running', 'completed', 'cancelled'])->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->unsignedInteger('recipient_count')->default(0);
            $table->unsignedInteger('delivered_count')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index('business_id');
        });

        Schema::create('campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['pending', 'sent', 'delivered', 'failed', 'opened'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->unique(['campaign_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_recipients');
        Schema::dropIfExists('campaigns');
    }
};
