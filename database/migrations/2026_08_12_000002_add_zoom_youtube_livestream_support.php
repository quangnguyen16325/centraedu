<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add Zoom YouTube livestream persistence.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->text('youtube_stream_key')->nullable()->change();
        });

        DB::table('table_center_classroom_config')
            ->whereNotNull('youtube_stream_key')
            ->where('youtube_stream_key', '!=', '')
            ->orderBy('id')
            ->chunkById(100, function ($configs): void {
                foreach ($configs as $config) {
                    DB::table('table_center_classroom_config')->where('id', $config->id)->update([
                        'youtube_stream_key' => Crypt::encryptString($config->youtube_stream_key),
                    ]);
                }
            });

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE table_center_classroom_recordings MODIFY status ENUM('pending', 'live', 'recording', 'processing', 'done', 'failed') NOT NULL DEFAULT 'recording'");
        }

        Schema::create('table_center_zoom_youtube_livestreams', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('online_session_id')->unique();
            $table->string('youtube_video_id', 191)->nullable()->unique();
            $table->text('youtube_page_url');
            $table->string('youtube_rtmp_url', 500);
            $table->text('youtube_stream_key_encrypted');
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedBigInteger('recording_id')->nullable()->unique();
            $table->unsignedInteger('poll_attempts')->default(0);
            $table->timestamp('next_poll_at')->nullable()->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('last_error_code', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Remove Zoom YouTube livestream persistence.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_zoom_youtube_livestreams');
        DB::table('table_center_classroom_recordings')
            ->whereIn('status', ['pending', 'live'])
            ->update(['status' => 'recording']);
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE table_center_classroom_recordings MODIFY status ENUM('recording', 'processing', 'done', 'failed') NOT NULL DEFAULT 'recording'");
        }
        DB::table('table_center_classroom_config')
            ->whereNotNull('youtube_stream_key')
            ->where('youtube_stream_key', '!=', '')
            ->orderBy('id')
            ->chunkById(100, function ($configs): void {
                foreach ($configs as $config) {
                    DB::table('table_center_classroom_config')->where('id', $config->id)->update([
                        'youtube_stream_key' => Crypt::decryptString($config->youtube_stream_key),
                    ]);
                }
            });
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->string('youtube_stream_key', 255)->nullable()->change();
        });
    }
};
