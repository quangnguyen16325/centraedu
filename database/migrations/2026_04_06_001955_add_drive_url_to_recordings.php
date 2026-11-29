<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_classroom_recordings', function (Blueprint $table) {
            $table->text('drive_url')->nullable()->after('file_id');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_classroom_recordings', function (Blueprint $table) {
            $table->dropColumn('drive_url');
        });
    }
};
