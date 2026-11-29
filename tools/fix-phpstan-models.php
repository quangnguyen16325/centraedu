<?php
/**
 * Auto-fix PHPStan errors by adding PHPDoc annotations to Laravel models
 * This script adds proper type hints for $table and $fillable properties
 */

$modelsDir = __DIR__ . '/../app';
$files = glob($modelsDir . '/*Models.php');
$files[] = $modelsDir . '/User.php';

$fixedCount = 0;
$skippedCount = 0;

foreach ($files as $file) {
    if (!file_exists($file)) {
        continue;
    }

    $content = file_get_contents($file);
    $originalContent = $content;

    // Check if file already has proper PHPDoc for $table
    if (preg_match('/protected\s+\$table\s*=/', $content) &&
    !preg_match('/@var\s+string\s+\$table/', $content)) {

        // Add PHPDoc before $table property
        $content = preg_replace(
            '/(class\s+\w+[^{]*\{[^}]*?)(protected\s+\$table\s*=)/',
            "$1\n    /**\n     * @var string\n     */\n    $2",
            $content,
            1
        );
    }

    // Check if file already has proper PHPDoc for $fillable
    if (preg_match('/protected\s+\$fillable\s*=/', $content) &&
    !preg_match('/@var\s+array/', $content)) {

        // Add PHPDoc before $fillable property
        $content = preg_replace(
            '/(protected\s+\$fillable\s*=)/',
            "/**\n     * @var array<string>\n     */\n    $1",
            $content,
            1
        );
    }

    // Check if file already has proper PHPDoc for $hidden
    if (preg_match('/protected\s+\$hidden\s*=/', $content) &&
    !preg_match('/@var\s+array.*\$hidden/', $content)) {

        // Add PHPDoc before $hidden property
        $content = preg_replace(
            '/(protected\s+\$hidden\s*=)/',
            "/**\n     * @var array<string>\n     */\n    $1",
            $content,
            1
        );
    }

    // Check if file already has proper PHPDoc for $guarded
    if (preg_match('/protected\s+\$guarded\s*=/', $content) &&
    !preg_match('/@var\s+array.*\$guarded/', $content)) {

        // Add PHPDoc before $guarded property
        $content = preg_replace(
            '/(protected\s+\$guarded\s*=)/',
            "/**\n     * @var array<string>\n     */\n    $1",
            $content,
            1
        );
    }

    if ($content !== $originalContent) {
        file_put_contents($file, $content);
        $fixedCount++;
        echo "✓ Fixed: " . basename($file) . "\n";
    }
    else {
        $skippedCount++;
        echo "- Skipped: " . basename($file) . " (already has annotations)\n";
    }
}

echo "\n";
echo "========================================\n";
echo "Summary:\n";
echo "  Fixed: $fixedCount files\n";
echo "  Skipped: $skippedCount files\n";
echo "========================================\n";
echo "\nNow regenerate PHPStan baseline:\n";
echo "d:\\xampp\\php\\php.exe -d memory_limit=-1 vendor/bin/phpstan analyse --configuration=tools/phpstan.neon --generate-baseline tools/phpstan-baseline.neon\n";
