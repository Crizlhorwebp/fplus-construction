<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('client_name', 120);
            $table->string('client_email', 150);
            $table->string('client_phone', 30);
            $table->string('service_type', 60);
            $table->text('project_details');
            $table->decimal('floor_area', 10, 2)->nullable();
            $table->string('finish_tier', 40)->nullable();
            $table->decimal('estimated_cost', 14, 2)->nullable();
            $table->string('status', 30)->default('New')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
