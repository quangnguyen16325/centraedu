<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$jitsi = app(App\Services\JitsiService::class);
echo "isConfigured: " . ($jitsi->isConfigured() ? 'YES' : 'NO') . "\n";
echo "domain: " . $jitsi->getDomain() . "\n";
echo "secret: " . (config('jitsi.jwt_secret') ? substr(config('jitsi.jwt_secret'), 0, 6) . '...' : 'EMPTY') . "\n";

$joinInfo = $jitsi->getJoinInfo(73, 3739, 'test@test.com', 'Test User', true);
echo "URL: " . ($joinInfo['url'] ? substr($joinInfo['url'], 0, 80) . '...' : 'NULL') . "\n";
echo "Error: " . ($joinInfo['error'] ?? 'none') . "\n";
