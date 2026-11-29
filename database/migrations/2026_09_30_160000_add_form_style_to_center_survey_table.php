<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_survey', function (Blueprint $table) {
            $table->string('form_style', 30)->default('google_form')->after('trang_thai');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_survey', function (Blueprint $table) {
            $table->dropColumn('form_style');
        });
    }
};
