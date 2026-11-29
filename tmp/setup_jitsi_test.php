<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// 1. Update config to jitsi for class 73 (Test)
DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->update(['room_type' => 'jitsi']);
echo "✅ Config updated to jitsi for class 73 (Test)\n";

// 2. Check existing session for today
$existing = DB::table('table_center_online_session')
    ->where('center_lhp_id', 73)
    ->where('ngay_hoc', '2026-05-17')
    ->first();

if ($existing) {
    DB::table('table_center_online_session')
        ->where('id', $existing->id)
        ->update([
            'gio_bat_dau' => '08:00:00',
            'gio_ket_thuc' => '20:00:00',
            'meeting_platform' => 'jitsi',
        ]);
    echo "✅ Updated session #{$existing->id} to 08:00-20:00\n";
} else {
    $id = DB::table('table_center_online_session')->insertGetId([
        'center_lhp_id' => 73,
        'ngay_hoc' => '2026-05-17',
        'gio_bat_dau' => '08:00:00',
        'gio_ket_thuc' => '20:00:00',
        'meeting_platform' => 'jitsi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "✅ Created session #{$id} for 2026-05-17 08:00-20:00\n";
}

// 3. Verify
$session = DB::table('table_center_online_session AS s')
    ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
    ->join('table_center_classroom_config AS cfg', 'c.id', '=', 'cfg.center_lhp_id')
    ->where('s.center_lhp_id', 73)
    ->where('s.ngay_hoc', '2026-05-17')
    ->select('s.id', 'c.ten_lop', 'cfg.room_type', 's.gio_bat_dau', 's.gio_ket_thuc')
    ->first();

echo "\n📋 Verification:\n";
echo "  Class: {$session->ten_lop}\n";
echo "  Room type: {$session->room_type}\n";
echo "  Time: {$session->gio_bat_dau} → {$session->gio_ket_thuc}\n";
echo "  Session ID: {$session->id}\n";
