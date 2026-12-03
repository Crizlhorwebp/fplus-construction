<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_milestones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_inquiry_id')->constrained('service_inquiries')->cascadeOnDelete();
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->string('title');
            $table->unsignedTinyInteger('percentage');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status', 30)->default('pending'); // pending | billed | payment_submitted | paid | completed
            $table->string('payment_method', 30)->nullable(); // gcash | bank_transfer
            $table->string('payment_proof_path')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_milestones');
    }
};
