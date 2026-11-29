<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassroomTables extends Migration
{
    public function up()
    {
        // ── Room config per class ──
        if (!Schema::hasTable('table_center_classroom_config')) {
            Schema::create('table_center_classroom_config', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('center_lhp_id')->comment('FK to table_center_lophocphan');
                $table->enum('room_type', ['webrtc', 'zoom', 'google_meet', 'external'])->default('webrtc');
                $table->string('room_name', 100)->nullable()->unique()->comment('LiveKit room name');
                $table->integer('max_participants')->default(50);
                $table->boolean('auto_record')->default(false);
                $table->enum('recording_quality', ['720p', '1080p', 'audio_only'])->default('720p');
                $table->enum('storage_provider', ['local', 'google_drive'])->default('local');
                $table->string('storage_folder', 255)->nullable();
                $table->integer('retention_days')->default(90)->comment('0 = keep forever');
                $table->boolean('enable_chat')->default(true);
                $table->boolean('enable_screen_share')->default(true);
                $table->boolean('enable_whiteboard')->default(false);
                $table->timestamps();

                $table->index('center_lhp_id');
            });
        }

        // ── Recording history ──
        if (!Schema::hasTable('table_center_classroom_recordings')) {
            Schema::create('table_center_classroom_recordings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('center_lhp_id');
                $table->unsignedBigInteger('session_id')->nullable()->comment('FK to table_center_online_session');
                $table->string('room_name', 100)->nullable();
                $table->string('livekit_egress_id', 255)->nullable();
                $table->text('file_url')->nullable()->comment('URL or path to recording file');
                $table->string('file_id', 255)->nullable()->comment('Google Drive file ID or local filename');
                $table->decimal('file_size_mb', 10, 2)->default(0);
                $table->integer('duration_minutes')->default(0);
                $table->enum('format', ['mp4', 'webm', 'mp3'])->default('mp4');
                $table->string('storage_provider', 50)->default('local');
                $table->enum('status', ['recording', 'processing', 'done', 'failed'])->default('recording');
                $table->timestamp('started_at')->nullable();
                $table->timestamp('ended_at')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->index('center_lhp_id');
                $table->index('session_id');
                $table->index('status');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('table_center_classroom_recordings');
        Schema::dropIfExists('table_center_classroom_config');
    }
}
