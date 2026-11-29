<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add Zoom cloud recording metadata.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_online_session')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_online_session', 'zoom_meeting_uuid')) {
                    $table->string('zoom_meeting_uuid', 191)->nullable()->after('zoom_meeting_id');
                    $table->index('zoom_meeting_uuid', 'online_session_zoom_uuid_index');
                }
            });
        }

        if (!Schema::hasTable('table_center_classroom_recordings')) {
            return;
        }

        Schema::table('table_center_classroom_recordings', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_classroom_recordings', 'source')) {
                $table->string('source', 50)->nullable()->after('livekit_egress_id');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'external_recording_id')) {
                $table->string('external_recording_id', 191)->nullable()->after('source');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'external_meeting_id')) {
                $table->string('external_meeting_id', 191)->nullable()->after('external_recording_id');
            }

            if (!Schema::hasColumn('table_center_classroom_recordings', 'external_meeting_uuid')) {
                $table->string('external_meeting_uuid', 191)->nullable()->after('external_meeting_id');
            }

            $table->unique(
                ['source', 'external_recording_id'],
                'recordings_source_external_recording_unique'
            );
            $table->index(
                ['source', 'external_meeting_id'],
                'recordings_source_external_meeting_index'
            );
        });
    }

    /**
     * Remove Zoom cloud recording metadata.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_online_session')
            && Schema::hasColumn('table_center_online_session', 'zoom_meeting_uuid')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->dropIndex('online_session_zoom_uuid_index');
                $table->dropColumn('zoom_meeting_uuid');
            });
        }

        if (!Schema::hasTable('table_center_classroom_recordings')) {
            return;
        }

        Schema::table('table_center_classroom_recordings', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_classroom_recordings', 'external_recording_id')) {
                $table->dropUnique('recordings_source_external_recording_unique');
                $table->dropIndex('recordings_source_external_meeting_index');
            }

            $columns = array_filter([
                'source',
                'external_recording_id',
                'external_meeting_id',
                'external_meeting_uuid',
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
