<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$countGv = DB::table('table_giangvien')->count();
$countDetail = DB::table('table_giangvien_chitiet')->count();

echo "Giangvien: $countGv" . PHP_EOL;
echo "Detail: $countDetail" . PHP_EOL;
