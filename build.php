<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

error_reporting(E_ALL);
set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

function delete_directory(string $dir): void
{
    if (!file_exists($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }
    rmdir($dir);
}

function copy_directory(string $source, string $destination): int
{
    if (!is_dir($source)) {
        throw new RuntimeException("Missing source directory: {$source}");
    }
    if (!is_dir($destination) && !mkdir($destination, 0755, true) && !is_dir($destination)) {
        throw new RuntimeException("Unable to create directory: {$destination}");
    }

    $count = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        $relative = substr($item->getPathname(), strlen($source) + 1);
        $target = $destination . DIRECTORY_SEPARATOR . $relative;
        if ($item->isDir()) {
            if (!is_dir($target) && !mkdir($target, 0755, true) && !is_dir($target)) {
                throw new RuntimeException("Unable to create directory: {$target}");
            }
        } else {
            if (!copy($item->getPathname(), $target)) {
                throw new RuntimeException("Failed to copy {$item->getPathname()} to {$target}");
            }
            $count++;
        }
    }
    return $count;
}

$rootDir = __DIR__;
$outArg = $argv[1] ?? ($rootDir . DIRECTORY_SEPARATOR . 'dist');
$outDir = preg_match('#^(?:[A-Za-z]:[\\\\/]|/)#', $outArg) === 1
    ? $outArg
    : ($rootDir . DIRECTORY_SEPARATOR . $outArg);

delete_directory($outDir);
if (!mkdir($outDir, 0755, true) && !is_dir($outDir)) {
    throw new RuntimeException("Unable to create output directory: {$outDir}");
}

ob_start();
require $rootDir . DIRECTORY_SEPARATOR . 'index.php';
$html = ob_get_clean();

if (!is_string($html) || trim($html) === '') {
    throw new RuntimeException('Rendered HTML output is empty.');
}
if (stripos(ltrim($html), '<!DOCTYPE html>') !== 0 || stripos($html, '</html>') === false) {
    throw new RuntimeException('Rendered output is not a complete HTML document.');
}
if (preg_match('/<\?(?:php|=)/i', $html) === 1) {
    throw new RuntimeException('Rendered HTML contains unexecuted PHP tags.');
}

$indexPath = $outDir . DIRECTORY_SEPARATOR . 'index.html';
if (file_put_contents($indexPath, $html) === false) {
    throw new RuntimeException("Failed to write {$indexPath}");
}
if (file_put_contents($outDir . DIRECTORY_SEPARATOR . '.nojekyll', '') === false) {
    throw new RuntimeException('Failed to write .nojekyll');
}

$assetCount = copy_directory(
    $rootDir . DIRECTORY_SEPARATOR . 'assets',
    $outDir . DIRECTORY_SEPARATOR . 'assets'
);

if (preg_match_all('#assets/[A-Za-z0-9._/-]+#', $html, $matches)) {
    foreach (array_unique($matches[0]) as $assetRef) {
        $assetFile = $outDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $assetRef);
        if (!is_file($assetFile)) {
            throw new RuntimeException("Referenced asset missing from build output: {$assetRef}");
        }
    }
}

echo sprintf("Built %s (%d bytes) and copied %d asset files.\n", $indexPath, strlen($html), $assetCount);
