<?php
declare(strict_types=1);

/*
 * Public URLs are based on the URL of the running script, not the location of
 * the PHP view that includes this file. The front controller lives in /public
 * while the shared assets currently live in the project-level /assets folder.
 */
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$scriptDirectory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

// Legacy direct page URLs used /pages/*.php. Keep their project URL prefix.
if (basename($scriptDirectory) === 'pages') {
    $projectPath = rtrim(str_replace('\\', '/', dirname($scriptDirectory)), '/');
    $publicPath = $projectPath;
} elseif (basename($scriptDirectory) === 'public') {
    // MVC requests enter through public/index.php.
    $publicPath = $scriptDirectory;
    $projectPath = rtrim(str_replace('\\', '/', dirname($scriptDirectory)), '/');
} else {
    // Also support installations that expose the project directory directly.
    $publicPath = $scriptDirectory;
    $projectPath = $scriptDirectory;
}

if ($publicPath === '.' || $publicPath === '/') {
    $publicPath = '';
}
if ($projectPath === '.' || $projectPath === '/') {
    $projectPath = '';
}

$assetPath = $projectPath . '/assets';

/** Build a URL to a path served by the public front controller. */
function app_url(string $path = ''): string
{
    global $publicPath;
    return rtrim($publicPath, '/') . ($path === '' ? '' : '/' . ltrim($path, '/'));
}

/** Build a URL to a file in the project-level assets directory. */
function asset_url(string $path = ''): string
{
    global $assetPath;
    return rtrim($assetPath, '/') . ($path === '' ? '' : '/' . ltrim($path, '/'));
}
