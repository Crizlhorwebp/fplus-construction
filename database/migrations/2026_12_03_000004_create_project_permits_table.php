<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_permits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_inquiry_id')->constrained('service_inquiries')->cascadeOnDelete();
            $table->string('permit_name');
            $table->boolean('is_required')->default(true);
            $table->string('status', 30)->default('pending'); // pending | submitted | approved
            $table->string('document_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_permits');
    }
};
