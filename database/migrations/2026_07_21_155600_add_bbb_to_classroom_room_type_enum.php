<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE table_center_classroom_config MODIFY COLUMN room_type ENUM('webrtc','zoom','google_meet','external','jitsi','link','bbb') NOT NULL DEFAULT 'webrtc'");
        }
    }

    public function down(): void
    {
        DB::table('table_center_classroom_config')
            ->where('room_type', 'bbb')
            ->update(['room_type' => 'external']);

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE table_center_classroom_config MODIFY COLUMN room_type ENUM('webrtc','zoom','google_meet','external','jitsi','link') NOT NULL DEFAULT 'webrtc'");
        }
    }
};
