<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$cols = DB::select('DESC table_sinhvien');
foreach($cols as $col) {
    echo $col->Field . PHP_EOL;
}
