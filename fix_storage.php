<?php
// fix_storage.php

$target = __DIR__ . '/storage/app/public';
$link = __DIR__ . '/public/storage';

echo "Target: $target\n";
echo "Link: $link\n";

if (!file_exists($target)) {
    echo "Target directory does not exist. Creating classes...\n";
    mkdir($target, 0755, true);
}

if (file_exists($link)) {
    echo "Link exists.\n";
    if (is_link($link)) {
        echo "It is a symlink.\n";
        echo "Target of link: " . readlink($link) . "\n";
    } else {
        echo "It is NOT a symlink (it is a directory or file).\n";
        // It should be a symlink. If it's a directory, that's the bug.
        // We must remove it.
        echo "Removing invalid link/directory...\n";
        if (is_dir($link)) {
            // Use rmdir for directory
            system('rmdir /S /Q "' . $link . '"'); 
        } else {
            unlink($link);
        }
    }
} else {
    echo "Link does not exist.\n";
}

// Try to use artisan command to link
echo "Running storage:link...\n";
system('php artisan storage:link');

// Verification
$testFile = $target . '/check.txt';
file_put_contents($testFile, 'OK');

echo "Verification:\n";
if (file_exists($link . '/check.txt')) {
    echo "SUCCESS: public/storage/check.txt is accessible.\n";
    echo "Content: " . file_get_contents($link . '/check.txt') . "\n";
} else {
    echo "FAILURE: public/storage/check.txt is NOT accessible.\n";
}

// Clean up
unlink($testFile);
