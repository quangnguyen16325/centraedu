<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$gv = Illuminate\Support\Facades\DB::table('table_giangvien')->where('email', 'like', '%hcquan%')->first();
echo json_encode($gv) . PHP_EOL;
