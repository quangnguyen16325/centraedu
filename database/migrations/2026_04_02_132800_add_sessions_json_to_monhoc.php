<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_monhoc', function (Blueprint $table) {
            $table->text('sessions_json')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_monhoc', function (Blueprint $table) {
            $table->dropColumn('sessions_json');
        });
    }
};
