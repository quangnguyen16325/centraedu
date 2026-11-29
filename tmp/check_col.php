<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Check column type
$cols = DB::select("SHOW COLUMNS FROM table_center_classroom_config WHERE Field = 'room_type'");
echo "Column definition:\n";
print_r($cols);
