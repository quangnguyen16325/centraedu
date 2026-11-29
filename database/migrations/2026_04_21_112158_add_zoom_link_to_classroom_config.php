<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->string('zoom_link', 500)->nullable()->after('room_type');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_classroom_config', 'zoom_link')) {
                $table->dropColumn('zoom_link');
            }
        });
    }
};
