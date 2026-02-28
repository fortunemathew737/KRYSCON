<?php
// Build a minimal deploy-min.zip containing only public/, vendor/ (if present), and DEPLOYMENT.md
$root = dirname(__DIR__);
$zipPath = $root . DIRECTORY_SEPARATOR . 'deploy-min.zip';
$za = new ZipArchive();
if ($za->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    echo "Failed to create zip\n";
    exit(1);
}
$addDir = function($dir, $rootPath) use (&$za) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($it as $file) {
        if ($file->isDir()) continue;
        $filePath = $file->getRealPath();
        $localName = substr($filePath, strlen($rootPath) + 1);
        // skip .env files
        if (basename($filePath) === '.env') continue;
        $za->addFile($filePath, $localName);
    }
};
// add public/
$pub = $root . DIRECTORY_SEPARATOR . 'public';
if (is_dir($pub)) {
    $addDir($pub, $root);
}
// add vendor/ if exists
$vendor = $root . DIRECTORY_SEPARATOR . 'vendor';
if (is_dir($vendor)) {
    $addDir($vendor, $root);
}
// add DEPLOYMENT.md
$deployDoc = $root . DIRECTORY_SEPARATOR . 'DEPLOYMENT.md';
if (is_file($deployDoc)) {
    $za->addFile($deployDoc, 'DEPLOYMENT.md');
}
$za->close();
echo "Created deploy-min.zip\n";
