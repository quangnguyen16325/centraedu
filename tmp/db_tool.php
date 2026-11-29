<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

if (isset($argv[1]) && $argv[1] === '--filter') {
    $filter = $argv[2];
    $tables = DB::select('SHOW TABLES');
    foreach($tables as $table) {
        $tableName = array_values((array)$table)[0];
        if (strpos($tableName, $filter) !== false) {
            echo $tableName . PHP_EOL;
        }
    }
} elseif (isset($argv[1])) {
    $cols = DB::select("DESC {$argv[1]}");
    foreach($cols as $col) {
        echo $col->Field . PHP_EOL;
    }
} else {
    $tables = DB::select('SHOW TABLES');
    foreach($tables as $table) {
        echo array_values((array)$table)[0] . PHP_EOL;
    }
}
