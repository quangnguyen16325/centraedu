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
        Schema::table('table_center_cert_template', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_cert_template', 'description')) {
                $table->text('description')->nullable()->after('ten');
            }
            if (!Schema::hasColumn('table_center_cert_template', 'visibility')) {
                $table->string('visibility', 50)->default('private')->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_cert_template', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_cert_template', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('table_center_cert_template', 'visibility')) {
                $table->dropColumn('visibility');
            }
        });
    }
};
