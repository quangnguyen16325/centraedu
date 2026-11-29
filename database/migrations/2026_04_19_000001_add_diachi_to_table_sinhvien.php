<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ERP-333: Add missing `diachi` column to table_sinhvien.
 *
 * The center module (lead conversion, student profile, admin edit) references
 * this column, but it was never created.  Without it the INSERT in
 * LeadConversionService::convertLead() throws an SQL error.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->text('diachi')->nullable()->after('dienthoai')
                  ->comment('Địa chỉ liên hệ (center leads / profile)');
        });
    }

    public function down(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->dropColumn('diachi');
        });
    }
};
