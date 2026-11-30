<?php
/**
 * Color Magic - Pinterest Pin Live Invalidation & Link-Back Webhook
 *
 * Endpoint: POST /api/pinterest/link (or /api/link-pin)
 * Accepts notifications from workflow.techkreative.com when a Pin is published.
 * Updates data/palettes.json, data/gradients.json, or data/color-names.json,
 * and purges the Cloudflare Edge Cache for the affected page.
 */

declare(strict_types=1);

// ── 1. METHOD & CORS GATE ───────────────────────────────────────────────────
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (!empty($origin) && str_contains($origin, 'workflow.techkreative.com')) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Api-Key, ColorMagic-Api-Key, X-ColorMagic-Api-Key, X-Workflow-Source');
    header('Access-Control-Max-Age: 86400');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow, noarchive');

// Reject non-POST requests with 405 Method Not Allowed (never a confusing 404)
if ($method !== 'POST') {
    http_response_code(405);
    header('Allow: POST, OPTIONS');
    echo json_encode([
        'success' => false,
        'error'   => 'Method Not Allowed. Use POST.',
        'code'    => 405
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

// ── 2. AUTHENTICATION & SECRET VALIDATION ────────────────────────────────────
if (!function_exists('cm_read_env_file')) {
    function cm_read_env_file(string $filePath): array {
        if (!file_exists($filePath) || !is_readable($filePath)) return [];
        $data = [];
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) return [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || $line[0] === ';') continue;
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

$candidateEnvFiles = [
    __DIR__ . '/../../.env.colormagic',
    __DIR__ . '/../.env.colormagic',
    dirname(__DIR__, 2) . '/.env.colormagic',
    dirname(__DIR__) . '/.env.colormagic',
    dirname(__DIR__, 3) . '/.env.colormagic',
    (isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string)$_SERVER['DOCUMENT_ROOT'], '/\\') . '/../.env.colormagic' : ''),
    (isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string)$_SERVER['DOCUMENT_ROOT'], '/\\') . '/.env.colormagic' : ''),
];

$envData = [];
$foundEnvFile = null;
foreach ($candidateEnvFiles as $envFile) {
    if (!empty($envFile) && file_exists($envFile) && is_readable($envFile)) {
        $envData = cm_read_env_file($envFile);
        if (!empty($envData)) {
            $foundEnvFile = $envFile;
            break;
        }
    }
}

// Secret configured on server (never hardcoded in repo)
$expectedKey = getenv('COLORMAGIC_API_KEY')
    ?: (getenv('API_SECRET_KEY')
    ?: ($_ENV['COLORMAGIC_API_KEY']
    ?? ($_ENV['API_SECRET_KEY']
    ?? ($_SERVER['COLORMAGIC_API_KEY']
    ?? ($_SERVER['API_SECRET_KEY']
    ?? ($envData['COLORMAGIC_API_KEY']
    ?? ($envData['API_SECRET_KEY']
    ?? ($envData['LINK_API_KEY']
    ?? ($envData['PINTEREST_LINK_KEY'] ?? '')))))))));

$cfToken = getenv('CLOUDFLARE_API_TOKEN') ?: ($envData['CLOUDFLARE_API_TOKEN'] ?? '');
$cfZoneId = getenv('CLOUDFLARE_ZONE_ID') ?: ($envData['CLOUDFLARE_ZONE_ID'] ?? '');

$expectedKey = trim((string)$expectedKey, " \t\n\r\0\x0B\"'");

if (empty($expectedKey)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Server misconfiguration: API_SECRET_KEY / COLORMAGIC_API_KEY is not configured in server environment or .env.colormagic.',
        'code'    => 500
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

// Parse input payload
$rawInput = file_get_contents('php://input');
$body = json_decode((string)$rawInput, true);

if (!is_array($body)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'Invalid JSON payload.',
        'code'    => 400
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

// Extract provided API key from headers or body
$authHeader = $_SERVER['HTTP_AUTHORIZATION']
    ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION']
    ?? '');

if (empty($authHeader) && function_exists('getallheaders')) {
    $reqHeaders = getallheaders();
    foreach ($reqHeaders as $hName => $hVal) {
        if (strcasecmp($hName, 'authorization') === 0) {
            $authHeader = (string)$hVal;
            break;
        }
    }
}

$bearerToken = '';
if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $m)) {
    $bearerToken = $m[1];
}

$headerApiKey = $_SERVER['HTTP_X_API_KEY']
    ?? ($_SERVER['HTTP_COLORMAGIC_API_KEY']
    ?? ($_SERVER['HTTP_X_COLORMAGIC_API_KEY']
    ?? ($_SERVER['HTTP_API_KEY'] ?? '')));

if (empty($headerApiKey) && function_exists('getallheaders')) {
    $reqHeaders = getallheaders();
    foreach ($reqHeaders as $hName => $hVal) {
        $norm = strtolower(str_replace(['-', '_'], '', $hName));
        if (in_array($norm, ['xapikey', 'colormagicapikey', 'xcolormagicapikey', 'apikey'], true)) {
            $headerApiKey = (string)$hVal;
            break;
        }
    }
}

$bodyApiKey = $body['api_key']
    ?? ($body['apiKey']
    ?? ($body['colormagic_api_key']
    ?? ($body['colormagicApiKey']
    ?? ($body['api_secret_key']
    ?? ($body['key']
    ?? ($body['secret'] ?? ''))))));

$providedKey = trim((string)($bearerToken ?: ($headerApiKey ?: $bodyApiKey)));
$providedKey = trim($providedKey, " \t\n\r\0\x0B\"'");

if (empty($expectedKey) || empty($providedKey) || !hash_equals((string)$expectedKey, (string)$providedKey)) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'error'   => 'Unauthorized: Invalid or missing API secret key.',
        'code'    => 401
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

// ── 3. HELPERS ───────────────────────────────────────────────────────────────
if (!function_exists('slugify')) {
    function slugify(string $text): string {
        return trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($text)), '-');
    }
}

function extractPinId(mixed $raw): ?string {
    if (empty($raw)) return null;
    $str = trim((string)$raw);
    if (preg_match('#pin/(\d+)#i', $str, $m)) {
        return $m[1];
    }
    if (preg_match('#^(\d+)$#', $str, $m)) {
        return $m[1];
    }
    return $str;
}

function purgeCloudflareUrls(array $urls, string $zoneId, string $token): array {
    if (empty($urls)) {
        return ['success' => false, 'error' => 'No URLs to purge.'];
    }
    if (empty($zoneId) || empty($token)) {
        return [
            'success' => false,
            'error'   => 'Cloudflare credentials (CLOUDFLARE_API_TOKEN / CLOUDFLARE_ZONE_ID) not configured in server environment or .env.colormagic.'
        ];
    }

    $uniqueUrls = array_values(array_unique($urls));
    $ch = curl_init("https://api.cloudflare.com/client/v4/zones/{$zoneId}/purge_cache");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_HTTPHEADER     => [
            "Authorization: Bearer {$token}",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS     => json_encode(['files' => $uniqueUrls])
    ]);
    $rawRes = curl_exec($ch);
    $curlErr = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if (!empty($curlErr)) {
        return ['success' => false, 'error' => "cURL error: {$curlErr}"];
    }

    $res = json_decode((string)$rawRes, true);
    if ($status >= 200 && $status < 300 && !empty($res['success'])) {
        return ['success' => true, 'error' => null];
    }

    $msg = 'Cloudflare API HTTP ' . $status;
    if (!empty($res['errors'][0]['message'])) {
        $msg .= ': ' . $res['errors'][0]['message'];
    }
    return ['success' => false, 'error' => $msg];
}

// ── 4. PROCESS ITEMS ─────────────────────────────────────────────────────────
$itemsToProcess = isset($body['items']) && is_array($body['items']) ? $body['items'] : [$body];
$processed = [];
$urlsToPurge = [];
$nowIso = gmdate('c');

$dataDir = __DIR__ . '/../data';
$palettesFile = $dataDir . '/palettes.json';
$gradientsFile = $dataDir . '/gradients.json';
$colorsFile = $dataDir . '/color-names.json';

$palettes = file_exists($palettesFile) ? json_decode(file_get_contents($palettesFile), true) : null;
$gradients = file_exists($gradientsFile) ? json_decode(file_get_contents($gradientsFile), true) : null;
$colors = file_exists($colorsFile) ? json_decode(file_get_contents($colorsFile), true) : null;

$palettesModified = false;
$gradientsModified = false;
$colorsModified = false;

foreach ($itemsToProcess as $entry) {
    if (!is_array($entry)) continue;

    $type = strtolower(trim((string)($entry['type'] ?? '')));
    $id = trim((string)($entry['id'] ?? ($entry['slug'] ?? ($entry['code'] ?? ($entry['hex'] ?? ($entry['palette_id'] ?? ($entry['palette'] ?? '')))))));
    $pinIdRaw = $entry['pin_id'] ?? ($entry['pinId'] ?? ($entry['pinterest_pin_id'] ?? ($entry['pin_url'] ?? ($entry['pinUrl'] ?? ($entry['url'] ?? '')))));
    $cleanPinId = extractPinId($pinIdRaw);

    // Smart URL parsing from page_url, link, or target_url
    $pageUrlInput = trim((string)($entry['page_url'] ?? ($entry['link'] ?? ($entry['target_url'] ?? ''))));
    if (!empty($pageUrlInput)) {
        $parsedPath = parse_url($pageUrlInput, PHP_URL_PATH) ?: $pageUrlInput;
        if (preg_match('~palette/([^/?#]+)~i', $parsedPath, $m)) {
            if (empty($type)) $type = 'palette';
            if (empty($id)) $id = urldecode($m[1]);
        } elseif (preg_match('~gradient/([^/?#]+)~i', $parsedPath, $m)) {
            if (empty($type)) $type = 'gradient';
            if (empty($id)) $id = urldecode($m[1]);
        } elseif (preg_match('~color/([^/?#]+)~i', $parsedPath, $m)) {
            if (empty($type)) $type = 'color';
            if (empty($id)) $id = urldecode($m[1]);
        }
    }

    if (empty($id) || empty($cleanPinId)) {
        continue;
    }

    $pinUrl = !empty($entry['pin_url']) ? trim((string)$entry['pin_url']) : "https://www.pinterest.com/pin/{$cleanPinId}/";

    // Auto-detect type if still empty
    if (empty($type)) {
        if (str_starts_with($id, 'palette_')) $type = 'palette';
        elseif (str_starts_with($id, 'gradient_') || str_starts_with($id, 'mesh_') || str_starts_with($id, 'wg_')) $type = 'gradient';
        elseif (preg_match('/^[a-f0-9]{6}$/i', $id)) $type = 'color';
        else $type = 'palette';
    }

    // ── 4A. PALETTES ────────────────────────────────────────────────────────
    if (($type === 'palette' || $type === 'palettes') && is_array($palettes)) {
        $cleanSearch = slugify($id);

        foreach ($palettes as &$p) {
            $pId = (string)($p['id'] ?? '');
            $name = (string)($p['name'] ?? '');
            $pSlug = slugify($name);

            if ($pId === $id || $pId === 'palette_' . $id || $pSlug === $cleanSearch || strcasecmp($name, $id) === 0) {
                $p['uploaded'] = true;
                $p['pinterest_pin_id'] = $cleanPinId;
                $p['pinterest_pin_url'] = $pinUrl;
                $p['pinterest_posted_at'] = $nowIso;
                $palettesModified = true;

                $targetSlug = $p['slug'] ?? $pSlug;
                $pageUrl = "https://colormagic.techkreative.com/palette/{$targetSlug}/";
                $urlsToPurge[] = $pageUrl;
                $urlsToPurge[] = "https://colormagic.techkreative.com/palette/{$targetSlug}";
                if ($targetSlug !== $pId) {
                    $urlsToPurge[] = "https://colormagic.techkreative.com/palette/{$pId}/";
                    $urlsToPurge[] = "https://colormagic.techkreative.com/palette/{$pId}";
                }

                $processed[] = [
                    'type'     => 'palette',
                    'id'       => $pId,
                    'name'     => $name,
                    'pin_id'   => $cleanPinId,
                    'pin_url'  => $pinUrl,
                    'page_url' => $pageUrl
                ];
                break;
            }
        }
    }

    // ── 4B. GRADIENTS ───────────────────────────────────────────────────────
    elseif (($type === 'gradient' || $type === 'gradients') && is_array($gradients)) {
        $cleanSearch = slugify($id);

        foreach ($gradients as &$g) {
            $gId = (string)($g['id'] ?? '');
            $gName = (string)($g['name'] ?? '');
            $gSlug = slugify($gName);

            if ($gId === $id || $gId === 'gradient_' . $id || $gSlug === $cleanSearch || strcasecmp($gName, $id) === 0) {
                $g['uploaded'] = true;
                $g['pinterest_pin_id'] = $cleanPinId;
                $g['pinterest_pin_url'] = $pinUrl;
                $g['pinterest_posted_at'] = $nowIso;
                $gradientsModified = true;

                $pageUrl = "https://colormagic.techkreative.com/gradient/{$gId}/";
                $urlsToPurge[] = $pageUrl;
                $urlsToPurge[] = "https://colormagic.techkreative.com/gradient/{$gId}";
                if (!empty($gSlug) && $gSlug !== $gId) {
                    $urlsToPurge[] = "https://colormagic.techkreative.com/gradient/{$gSlug}/";
                    $urlsToPurge[] = "https://colormagic.techkreative.com/gradient/{$gSlug}";
                }

                $processed[] = [
                    'type'     => 'gradient',
                    'id'       => $gId,
                    'name'     => $gName,
                    'pin_id'   => $cleanPinId,
                    'pin_url'  => $pinUrl,
                    'page_url' => $pageUrl
                ];
                break;
            }
        }
    }

    // ── 4C. COLORS ──────────────────────────────────────────────────────────
    elseif (($type === 'color' || $type === 'colors') && is_array($colors)) {
        $cleanHex = strtolower(ltrim($id, '#'));
        $cleanSearch = slugify($id);

        foreach ($colors as $k => &$c) {
            $hex = strtolower((string)($c['hex'] ?? $k));
            $slug = strtolower((string)($c['slug'] ?? ''));

            if ($hex === $cleanHex || $slug === $cleanHex || $slug === $cleanSearch || strcasecmp((string)($c['name'] ?? ''), $id) === 0) {
                $c['uploaded'] = true;
                $c['pinterest_pin_id'] = $cleanPinId;
                $c['pinterest_pin_url'] = $pinUrl;
                $c['pinterest_posted_at'] = $nowIso;
                $colorsModified = true;

                $lowerHex = strtolower($hex);
                $upperHex = strtoupper($hex);
                $targetSlug = !empty($c['slug']) ? $c['slug'] : $lowerHex;
                $pageUrl = "https://colormagic.techkreative.com/color/{$targetSlug}/";

                // Canonical page URL (trailing slash and non-trailing slash)
                $urlsToPurge[] = $pageUrl;
                $urlsToPurge[] = "https://colormagic.techkreative.com/color/{$targetSlug}";

                // Lowercase hex URL
                $urlsToPurge[] = "https://colormagic.techkreative.com/color/{$lowerHex}/";
                $urlsToPurge[] = "https://colormagic.techkreative.com/color/{$lowerHex}";

                // Uppercase hex URL (Cloudflare cache is case-sensitive)
                $urlsToPurge[] = "https://colormagic.techkreative.com/color/{$upperHex}/";
                $urlsToPurge[] = "https://colormagic.techkreative.com/color/{$upperHex}";

                $processed[] = [
                    'type'     => 'color',
                    'id'       => strtoupper($hex),
                    'hex'      => strtoupper($hex),
                    'name'     => $c['name'] ?? ('#' . strtoupper($hex)),
                    'pin_id'   => $cleanPinId,
                    'pin_url'  => $pinUrl,
                    'page_url' => $pageUrl
                ];
                break;
            }
        }
    }
}

// ── 5. WRITE UPDATED JSON FILES TO DISK ─────────────────────────────────────
if ($palettesModified && is_array($palettes)) {
    file_put_contents($palettesFile, json_encode($palettes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
}
if ($gradientsModified && is_array($gradients)) {
    file_put_contents($gradientsFile, json_encode($gradients, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
}
if ($colorsModified && is_array($colors)) {
    file_put_contents($colorsFile, json_encode($colors, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

if (empty($processed)) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error'   => 'No matching palette, gradient, or color item found for the provided identifier(s).',
        'code'    => 404
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

// ── 6. DIRECT CLOUDFLARE CACHE PURGE ────────────────────────────────────────
$purgeResult = ['success' => false, 'error' => null];
if (!empty($urlsToPurge)) {
    if (!empty($cfToken) && !empty($cfZoneId)) {
        $purgeResult = purgeCloudflareUrls($urlsToPurge, $cfZoneId, $cfToken);
    } else {
        $purgeResult = [
            'success' => false,
            'error'   => 'Cloudflare purge skipped: CLOUDFLARE_API_TOKEN or CLOUDFLARE_ZONE_ID is not configured in server environment or .env.colormagic.'
        ];
    }
}

// ── 7. RETURN STANDARDIZED RESPONSE ─────────────────────────────────────────
$firstItem = $processed[0];
$firstPageUrl = $firstItem['page_url'] ?? '';
$firstPinUrl = $firstItem['pin_url'] ?? '';
$uniquePurgedUrls = array_values(array_unique($urlsToPurge));

echo json_encode([
    'success'       => true,
    'message'       => count($processed) === 1
        ? "Successfully updated and linked Pinterest pin to {$firstItem['type']} '{$firstItem['id']}'"
        : "Successfully updated and linked " . count($processed) . " Pinterest pins.",
    'count'         => count($processed),
    'items'         => $processed,
    'page_url'      => $firstPageUrl,
    'pin_url'       => $firstPinUrl,
    'cache_purged'  => (bool)$purgeResult['success'],
    'purge_error'   => $purgeResult['error'],
    'purged_urls'   => $uniquePurgedUrls,
    'timestamp'     => $nowIso
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
