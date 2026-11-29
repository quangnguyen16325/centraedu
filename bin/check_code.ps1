#!/usr/bin/env pwsh
# PowerShell script for code quality checks on Windows

param(
    [switch]$CheckOnly
)

$ErrorActionPreference = "Stop"

$phpCmd = Get-Command php -ErrorAction SilentlyContinue
if ($phpCmd) {
    $PHP_PATH = $phpCmd.Source
} elseif (Test-Path "d:\xampp\php\php.exe") {
    $PHP_PATH = "d:\xampp\php\php.exe"
} else {
    throw "PHP binary not found in PATH or d:\xampp\php\php.exe"
}

$start_time = Get-Date

Write-Host "`nPHP CS Fixer" -ForegroundColor Cyan
$csArgs = @("fix", "--config=tools/.php-cs-fixer.dist.php")
if ($CheckOnly) {
    $csArgs += @("--dry-run", "--diff")
} else {
    $csArgs += @("-v", "--show-progress=dots")
}

& $PHP_PATH -d memory_limit=2G vendor/bin/php-cs-fixer @csArgs
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}

Write-Host "`nPHPStan" -ForegroundColor Cyan
& $PHP_PATH -d memory_limit=2G vendor/bin/phpstan analyse --configuration=tools/phpstan.neon --no-progress
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}

Write-Host "`nDeptrac" -ForegroundColor Cyan
& $PHP_PATH -d memory_limit=2G vendor/bin/deptrac analyse --config-file=tools/depfile.yaml --cache-file=tools/.deptrac.cache
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}

Write-Host "`nPHPUnit (Unit)" -ForegroundColor Cyan
$env:DB_CONNECTION = "sqlite"
$env:DB_DATABASE = ":memory:"
& $PHP_PATH -d memory_limit=512M vendor/bin/phpunit tests/Unit
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}

$end_time = Get-Date
$duration = $end_time - $start_time
$minutes = [math]::Floor($duration.TotalMinutes)
$seconds = $duration.Seconds

Write-Host "`nScript completed in $minutes minutes and $seconds seconds" -ForegroundColor Green
Write-Host "Finished at $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
