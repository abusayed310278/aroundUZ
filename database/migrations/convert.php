<?php
$baseDir = __DIR__;

// Folder that contains all PHP files
$inputDir = $baseDir . DIRECTORY_SEPARATOR . 'done_migration' . DIRECTORY_SEPARATOR;

// Output single text file (will be created in migrations folder)
$outputFile = $baseDir . DIRECTORY_SEPARATOR . 'all_php_files.txt';

if (!is_dir($inputDir)) {
    die("Input folder not found: $inputDir" . PHP_EOL);
}

$files = glob($inputDir . '*.php');
if (!$files) {
    die("No .php files found in: $inputDir" . PHP_EOL);
}

// Optional: sort files by name
sort($files);

// Start fresh
file_put_contents($outputFile, '');

foreach ($files as $file) {
    $content = file_get_contents($file);
    if ($content === false) {
        echo "Failed to read: $file" . PHP_EOL;
        continue;
    }

    // Add separator with filename
    $separator = PHP_EOL
        . "==================== " . basename($file) . " ====================" . PHP_EOL;

    file_put_contents($outputFile, $separator . $content . PHP_EOL, FILE_APPEND);

    echo "Added: " . basename($file) . PHP_EOL;
}

echo PHP_EOL . "DONE. Output: $outputFile" . PHP_EOL;
