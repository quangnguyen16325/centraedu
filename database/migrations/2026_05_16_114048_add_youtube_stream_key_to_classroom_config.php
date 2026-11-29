<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->string('youtube_stream_key', 255)->nullable()->after('enable_whiteboard');
            $table->string('youtube_rtmp_url', 500)->nullable()->after('youtube_stream_key');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->dropColumn(['youtube_stream_key', 'youtube_rtmp_url']);
        });
    }
};
