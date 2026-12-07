<?php
/**
 * QuickPOS - small view helpers shared by every page.
 */

declare(strict_types=1);

/**
 * Escape a value for safe output inside HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * List the asset files in a folder (e.g. assets/css), sorted by name.
 * Files are numbered (00-base.css, 10-header.css, ...) so the order is predictable,
 * and each section can add its own file without editing a shared one.
 *
 * @return string[] Web paths with a ?v= cache-busting version.
 */
function asset_files(string $folder, string $extension): array
{
    $root  = dirname(__DIR__);
    $files = glob($root . '/' . $folder . '/*.' . $extension) ?: [];
    sort($files);

    return array_map(
        static fn (string $file): string => $folder . '/' . basename($file) . '?v=' . filemtime($file),
        $files
    );
}
