<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
unset($_SESSION['cm_free_page_count'], $_SESSION['cm_req_timestamps']);
if (isset($_COOKIE['cm_human_verified'])) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
               (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    setcookie('cm_human_verified', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => false,
        'samesite' => 'Lax'
    ]);
    unset($_COOKIE['cm_human_verified']);
}
/**
 * Environment-aware base path configuration.
 *
 * $base is empty ('') on production and '/ColorMagic' on local dev (Apache).
 * When using PHP's built-in server (router.php), $base is empty because the
 * router serves from the project root.
 *
 * Usage:
 *   <script src="<?= $base ?>/assets/js/app.js"></script>
 *   <a href="<?= $base ?>/palettes">Explore</a>
 */
/** @var string $base Environment-aware base path: empty on production or built-in server, '/ColorMagic' on local Apache. */
$isBuiltinServer = php_sapi_name() === 'cli-server';
$base = (!$isBuiltinServer && isset($_SERVER['HTTP_HOST']) && preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $_SERVER['HTTP_HOST']))
    ? '/ColorMagic'
    : '';

/**
 * Helper to safely parse a .env file into key-value pairs without INI parser restrictions.
 */
if (!function_exists('cm_read_env_file')) {
    function cm_read_env_file(string $filePath): array {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [];
        }
        $data = [];
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || $line[0] === ';') {
                continue;
            }
            if (strpos($line, '=') !== false) {
                list($key, $val) = explode('=', $line, 2);
                $key = trim($key);
                $val = trim($val, " \t\n\r\0\x0B\"'");
                $data[$key] = $val;
            }
        }
        return $data;
    }
}

// Load single environment configuration (.env.colormagic):
// - Production: Single .env.colormagic file in parent directory (__DIR__ . '/../../.env.colormagic')
// - Local dev / fallback: Located in project root (__DIR__ . '/../.env.colormagic')
$envFile = null;
foreach ([
    __DIR__ . '/../../.env.colormagic',
    __DIR__ . '/../.env.colormagic',
] as $candidate) {
    if (file_exists($candidate) && is_readable($candidate)) {
        $envFile = $candidate;
        break;
    }
}

$cmEnv = $envFile ? cm_read_env_file($envFile) : [];

// Populate process environment and $_ENV
foreach ($cmEnv as $k => $v) {
    putenv("{$k}={$v}");
    $_ENV[$k] = $v;
}

// Extract API_BASE_URL (defaults to local relative path /api)
$apiBaseUrl = $cmEnv['API_BASE_URL'] ?? ($cmEnv['API_URL'] ?? ($cmEnv['COLORMAGIC_API_URL'] ?? ($base . '/api')));
if (empty($apiBaseUrl)) {
    $apiBaseUrl = $base . '/api';
}

if (!headers_sent()) {
    header('Link: <' . $base . '/assets/images/logo.png>; rel="icon"; type="image/png"');
}

/**
 * Dynamic asset versioning helper to prevent stale browser & CDN cache.
 * Returns file modification time or current timestamp.
 */
if (!function_exists('cm_asset_v')) {
    function cm_asset_v(string $relPath): string {
        $fullPath = dirname(__DIR__) . '/' . ltrim($relPath, '/\\');
        if (file_exists($fullPath)) {
            return (string) filemtime($fullPath);
        }
        return (string) time();
    }
}
