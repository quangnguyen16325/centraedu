<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$genders = DB::select('SELECT DISTINCT gioitinh FROM table_giangvien_chitiet');
foreach($genders as $g) {
    echo "[" . $g->gioitinh . "]" . PHP_EOL;
}
