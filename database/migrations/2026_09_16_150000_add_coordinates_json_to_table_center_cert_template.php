<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_cert_template')) {
            Schema::table('table_center_cert_template', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_cert_template', 'coordinates_json')) {
                    $table->longText('coordinates_json')->nullable()->after('html_content');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_cert_template')) {
            Schema::table('table_center_cert_template', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_cert_template', 'coordinates_json')) {
                    $table->dropColumn('coordinates_json');
                }
            });
        }
    }
};
