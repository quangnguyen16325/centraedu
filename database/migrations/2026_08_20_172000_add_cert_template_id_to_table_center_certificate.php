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
        Schema::table('table_center_certificate', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_certificate', 'cert_template_id')) {
                $table->unsignedBigInteger('cert_template_id')->nullable()->after('program_id');
                
                $table->foreign('cert_template_id')
                    ->references('id')
                    ->on('table_center_cert_template')
                    ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_certificate', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_certificate', 'cert_template_id')) {
                $table->dropForeign(['cert_template_id']);
                $table->dropColumn('cert_template_id');
            }
        });
    }
};
