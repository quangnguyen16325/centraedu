<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// 1. Verify ENUM includes jitsi
$cols = DB::select("SHOW COLUMNS FROM table_center_classroom_config WHERE Field = 'room_type'");
echo "ENUM: " . $cols[0]->Type . "\n";

// 2. Test saving jitsi
DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->update(['room_type' => 'jitsi', 'updated_at' => now()]);

$val = DB::table('table_center_classroom_config')
    ->where('center_lhp_id', 73)
    ->value('room_type');
echo "After save: room_type = '{$val}'\n";

// 3. Check class 86
$c86 = DB::table('table_center_lophocphan')->where('id', 86)->first();
echo "\nClass 86: " . ($c86 ? "exists - {$c86->ten_lop}" : "NOT FOUND (may be soft-deleted)") . "\n";

$c86d = DB::table('table_center_lophocphan')->where('id', 86)->withoutGlobalScopes()->first();
if (!$c86d) {
    // Check without soft delete
    $c86d = DB::select("SELECT id, ten_lop, trang_thai, deleted_at FROM table_center_lophocphan WHERE id = 86");
    echo "Raw SQL: " . json_encode($c86d) . "\n";
}

// 4. Check config for class 86
$cfg86 = DB::table('table_center_classroom_config')->where('center_lhp_id', 86)->first();
echo "Config for 86: " . ($cfg86 ? json_encode($cfg86) : "NONE") . "\n";
