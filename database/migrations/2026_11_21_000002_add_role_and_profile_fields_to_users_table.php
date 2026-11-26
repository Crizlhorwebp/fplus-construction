<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('client')->index()->after('email');
            $table->foreignId('role_id')->nullable()->after('role')->constrained('roles')->nullOnDelete();
            $table->string('phone', 30)->nullable()->after('password');
            $table->string('company_name', 150)->nullable()->after('phone');
            $table->text('address')->nullable()->after('company_name');
            $table->boolean('is_active')->default(true)->after('address');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['role', 'phone', 'company_name', 'address', 'is_active']);
            $table->dropSoftDeletes();
        });
    }
};
