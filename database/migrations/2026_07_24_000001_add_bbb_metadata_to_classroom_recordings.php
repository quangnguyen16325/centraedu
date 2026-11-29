<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add BigBlueButton recording metadata.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_classroom_recordings')) {
            return;
        }

        if (Schema::hasColumn('table_center_classroom_recordings', 'format')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    "ALTER TABLE table_center_classroom_recordings
                    MODIFY format ENUM('mp4', 'webm', 'mp3', 'presentation') NOT NULL DEFAULT 'mp4'"
                );
            }
        }

        Schema::table('table_center_classroom_recordings', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_classroom_recordings', 'bbb_meeting_id')) {
                $table->string('bbb_meeting_id', 191)->nullable()->after('livekit_egress_id');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'bbb_recording_id')) {
                $table->string('bbb_recording_id', 191)->nullable()->after('bbb_meeting_id');
                $table->unique('bbb_recording_id', 'recordings_bbb_recording_unique');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'bbb_event_id')) {
                $table->string('bbb_event_id', 191)->nullable()->after('bbb_recording_id');
                $table->unique('bbb_event_id', 'recordings_bbb_event_unique');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'bbb_uploaded_at')) {
                $table->timestamp('bbb_uploaded_at')->nullable()->after('ended_at');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'bbb_error_message')) {
                $table->text('bbb_error_message')->nullable()->after('bbb_uploaded_at');
            }
        });
    }

    /**
     * Remove BigBlueButton recording metadata.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_classroom_recordings')) {
            return;
        }

        if (Schema::hasColumn('table_center_classroom_recordings', 'format')) {
            DB::table('table_center_classroom_recordings')
                ->where('format', 'presentation')
                ->update(['format' => 'mp4']);
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    "ALTER TABLE table_center_classroom_recordings
                    MODIFY format ENUM('mp4', 'webm', 'mp3') NOT NULL DEFAULT 'mp4'"
                );
            }
        }

        Schema::table('table_center_classroom_recordings', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_classroom_recordings', 'bbb_recording_id')) {
                $table->dropUnique('recordings_bbb_recording_unique');
            }

            if (Schema::hasColumn('table_center_classroom_recordings', 'bbb_event_id')) {
                $table->dropUnique('recordings_bbb_event_unique');
            }

            $columns = array_filter([
                'bbb_meeting_id',
                'bbb_recording_id',
                'bbb_event_id',
                'bbb_uploaded_at',
                'bbb_error_message',
            ], static fn (string $column): bool => Schema::hasColumn(
                'table_center_classroom_recordings',
                $column
            ));

            if ([] !== $columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
