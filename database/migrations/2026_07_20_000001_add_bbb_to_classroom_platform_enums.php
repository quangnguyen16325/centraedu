<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add BBB to classroom platform enums.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_classroom_config')
            && Schema::hasColumn('table_center_classroom_config', 'room_type')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    'ALTER TABLE table_center_classroom_config MODIFY COLUMN room_type '
                    . "ENUM('webrtc','zoom','google_meet','external','jitsi','link','bbb') NOT NULL DEFAULT 'webrtc'"
                );
            }
        }

        if (Schema::hasTable('table_center_online_session')
            && Schema::hasColumn('table_center_online_session', 'meeting_platform')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    'ALTER TABLE table_center_online_session MODIFY COLUMN meeting_platform '
                    . "ENUM('zoom','google_meet','webrtc','external','jitsi','bbb') NOT NULL DEFAULT 'external'"
                );
            }
        }
    }

    /**
     * Remove BBB from classroom platform enums.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_classroom_config')
            && Schema::hasColumn('table_center_classroom_config', 'room_type')) {
            DB::table('table_center_classroom_config')
                ->where('room_type', 'bbb')
                ->update(['room_type' => 'external']);

            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    'ALTER TABLE table_center_classroom_config MODIFY COLUMN room_type '
                    . "ENUM('webrtc','zoom','google_meet','external','jitsi','link') NOT NULL DEFAULT 'webrtc'"
                );
            }
        }

        if (Schema::hasTable('table_center_online_session')
            && Schema::hasColumn('table_center_online_session', 'meeting_platform')) {
            DB::table('table_center_online_session')
                ->where('meeting_platform', 'bbb')
                ->update(['meeting_platform' => 'external']);

            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    'ALTER TABLE table_center_online_session MODIFY COLUMN meeting_platform '
                    . "ENUM('zoom','google_meet','webrtc','external','jitsi') NOT NULL DEFAULT 'external'"
                );
            }
        }
    }
};
