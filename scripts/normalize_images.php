<?php
// One-off script: copy images from resources/img to public/img and normalize filenames
$src = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'img';
$dst = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'img';

if (!is_dir($dst)) {
    mkdir($dst, 0755, true);
}

$files = scandir($src);
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    $s = $src . DIRECTORY_SEPARATOR . $file;
    if (!is_file($s)) continue;

    // normalize: replace spaces and parentheses with dashes
    $normalized = preg_replace('/[\s()]+/', '-', $file);
    // collapse multiple dashes
    $normalized = preg_replace('/-+/', '-', $normalized);
    $normalized = trim($normalized, '-');

    $t = $dst . DIRECTORY_SEPARATOR . $normalized;
    if (!file_exists($t)) {
        copy($s, $t);
        echo "Copied: $file -> $normalized\n";
    } else {
        echo "Exists: $normalized\n";
    }
}

echo "Done.\n";
