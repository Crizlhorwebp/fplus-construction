<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_inquiries', function (Blueprint $table): void {
            $table->string('site_location')->nullable()->after('project_scope');
            $table->integer('floor_area_sqm')->nullable()->after('site_location');
            $table->decimal('quoted_amount', 12, 2)->nullable()->after('admin_notes');
            $table->date('inspection_date')->nullable()->after('quoted_amount');
            $table->timestamp('client_approved_at')->nullable()->after('inspection_date');
        });
    }

    public function down(): void
    {
        Schema::table('service_inquiries', function (Blueprint $table): void {
            $table->dropColumn([
                'site_location',
                'floor_area_sqm',
                'quoted_amount',
                'inspection_date',
                'client_approved_at',
            ]);
        });
    }
};
