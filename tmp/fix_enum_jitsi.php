<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// 1. Add 'jitsi' to room_type enum
DB::statement("ALTER TABLE table_center_classroom_config MODIFY COLUMN room_type ENUM('webrtc','zoom','google_meet','external','jitsi','link') NOT NULL DEFAULT 'webrtc'");
echo "✅ Added 'jitsi' and 'link' to room_type enum\n";

// 2. Now set class 73 to jitsi
DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->update(['room_type' => 'jitsi', 'updated_at' => now()]);

$val = DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->value('room_type');

echo "✅ Class 73 room_type: '{$val}'\n";

// 3. Verify session
$session = DB::table('table_center_online_session')
    ->where('center_lhp_id', 73)
    ->where('ngay_hoc', '2026-05-17')
    ->first();

echo "✅ Session #{$session->id}: {$session->gio_bat_dau} → {$session->gio_ket_thuc}\n";
