<?php
/**
 * Remove unused "use DB;" statements from controllers
 * 
 * This script identifies controllers that have "use DB;" but no actual DB:: calls
 * and removes the unused import statement.
 */

$controllersDir = __DIR__ . '/../app/Http/Controllers';
$stats = [
    'total_checked' => 0,
    'has_use_db' => 0,
    'has_db_calls' => 0,
    'cleaned' => 0,
    'errors' => []
];

function checkAndCleanController($filePath, &$stats) {
    $stats['total_checked']++;
    
    $content = file_get_contents($filePath);
    
    // Check if file has "use DB;"
    if (!preg_match('/^use\s+DB;/m', $content)) {
        return; // No "use DB;" statement
    }
    
    $stats['has_use_db']++;
    
    // Check if file has any DB:: calls
    if (preg_match('/DB::/i', $content)) {
        $stats['has_db_calls']++;
        return; // Has DB calls, keep the import
    }
    
    // Remove "use DB;" line
    $newContent = preg_replace('/^use\s+DB;\s*$/m', '', $content);
    
    // Clean up multiple empty lines
    $newContent = preg_replace('/\n{3,}/', "\n\n", $newContent);
    
    if ($newContent !== $content) {
        file_put_contents($filePath, $newContent);
        $stats['cleaned']++;
        echo "✓ Cleaned: " . basename($filePath) . "\n";
    }
}

function scanDirectory($dir, &$stats) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir)
    );
    
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            // Skip Handler files
            if (strpos($file->getPathname(), 'Handler') !== false) {
                continue;
            }
            
            try {
                checkAndCleanController($file->getPathname(), $stats);
            } catch (Exception $e) {
                $stats['errors'][] = $file->getPathname() . ': ' . $e->getMessage();
            }
        }
    }
}

echo "Starting cleanup of unused 'use DB;' statements...\n\n";

scanDirectory($controllersDir, $stats);

echo "\n=== Cleanup Summary ===\n";
echo "Total files checked: {$stats['total_checked']}\n";
echo "Files with 'use DB;': {$stats['has_use_db']}\n";
echo "Files with DB:: calls: {$stats['has_db_calls']}\n";
echo "Files cleaned: {$stats['cleaned']}\n";

if (!empty($stats['errors'])) {
    echo "\nErrors:\n";
    foreach ($stats['errors'] as $error) {
        echo "  - $error\n";
    }
}

echo "\nDone!\n";
