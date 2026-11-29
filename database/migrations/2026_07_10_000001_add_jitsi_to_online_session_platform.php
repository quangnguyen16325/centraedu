<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Jitsi support and repair existing Jitsi sessions.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_online_session')
            || !Schema::hasColumn('table_center_online_session', 'meeting_platform')) {
            return;
        }

        DB::table('table_center_online_session')
            ->where(function ($query) {
                $query->whereNull('meeting_platform')
                    ->orWhere('meeting_platform', '');
            })
            ->update([
                'meeting_platform' => 'external',
                'updated_at' => now(),
            ]);

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                "ALTER TABLE table_center_online_session MODIFY COLUMN meeting_platform "
                . "ENUM('zoom','google_meet','webrtc','external','jitsi') NOT NULL DEFAULT 'external'"
            );
        }

        if (!Schema::hasTable('table_center_classroom_config')) {
            return;
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                "UPDATE table_center_online_session AS online_session "
                . "INNER JOIN table_center_classroom_config AS classroom_config "
                . "ON classroom_config.center_lhp_id = online_session.center_lhp_id "
                . "SET online_session.meeting_platform = 'jitsi', online_session.updated_at = NOW() "
                . "WHERE classroom_config.room_type = 'jitsi'"
            );
        }
    }

    /**
     * Remove Jitsi from the online session platform enum.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_online_session')
            || !Schema::hasColumn('table_center_online_session', 'meeting_platform')) {
            return;
        }

        DB::table('table_center_online_session')
            ->where('meeting_platform', 'jitsi')
            ->update([
                'meeting_platform' => 'external',
                'updated_at' => now(),
            ]);

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                "ALTER TABLE table_center_online_session MODIFY COLUMN meeting_platform "
                . "ENUM('zoom','google_meet','webrtc','external') NOT NULL DEFAULT 'external'"
            );
        }
    }
};
