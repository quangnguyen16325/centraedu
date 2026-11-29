<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Force update room_type
$affected = DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->update(['room_type' => 'jitsi', 'updated_at' => now()]);

echo "Rows affected: {$affected}\n";

$val = DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->value('room_type');

echo "room_type is now: '{$val}'\n";
