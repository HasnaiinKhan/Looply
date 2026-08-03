<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('business_branches')->nullOnDelete();
            $table->string('name'); // e.g. "Reception", "Table 1", "Billing Counter"
            $table->string('code')->unique(); // unique token for the QR URL
            $table->string('url')->nullable(); // full scan URL
            $table->enum('type', ['check_in', 'reward_redeem', 'profile'])->default('check_in');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('total_scans')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('code');
            $table->index('business_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
