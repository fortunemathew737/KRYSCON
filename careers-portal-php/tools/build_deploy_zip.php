<?php
// Build a deploy.zip containing public/ and vendor/ for shared-hosting upload
$root = dirname(__DIR__);
$zipPath = $root . DIRECTORY_SEPARATOR . 'deploy.zip';
$za = new ZipArchive();
if ($za->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    echo "Failed to create zip\n";
    exit(1);
}
$addDir = function($dir, $prefix = '') use (&$za, $root, &$addDir) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($it as $file) {
        if ($file->isDir()) continue;
        $filePath = $file->getRealPath();
        $localName = $prefix . substr($filePath, strlen($root) + 1);
        // skip environment file
        if (basename($filePath) === '.env') continue;
        $za->addFile($filePath, $localName);
    }
};
// include public/
$addDir($root . DIRECTORY_SEPARATOR . 'public');
// include vendor/ if present
if (is_dir($root . DIRECTORY_SEPARATOR . 'vendor')) {
    $addDir($root . DIRECTORY_SEPARATOR . 'vendor');
}
$za->close();
echo "Created deploy.zip\n";
