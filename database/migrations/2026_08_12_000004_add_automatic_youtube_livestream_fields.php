<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add automatic YouTube livestream preparation fields.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_zoom_youtube_livestreams', function (Blueprint $table): void {
            $table->string('youtube_stream_id', 191)->nullable()->unique()->after('youtube_video_id');
            $table->string('configuration_source', 20)
                ->default('manual')
                ->index()
                ->after('youtube_stream_key_encrypted');
            $table->text('youtube_page_url')->nullable()->change();
            $table->string('youtube_rtmp_url', 500)->nullable()->change();
            $table->text('youtube_stream_key_encrypted')->nullable()->change();
        });
    }

    /**
     * Remove automatic YouTube livestream preparation fields.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('table_center_zoom_youtube_livestreams')
            ->where('configuration_source', 'automatic')
            ->delete();

        Schema::table('table_center_zoom_youtube_livestreams', function (Blueprint $table): void {
            $table->dropUnique(['youtube_stream_id']);
            $table->dropIndex(['configuration_source']);
            $table->dropColumn(['youtube_stream_id', 'configuration_source']);
            $table->text('youtube_page_url')->nullable(false)->change();
            $table->string('youtube_rtmp_url', 500)->nullable(false)->change();
            $table->text('youtube_stream_key_encrypted')->nullable(false)->change();
        });
    }
};
