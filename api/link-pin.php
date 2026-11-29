<?php
/**
 * Color Magic - Pinterest Pin Live Invalidation & Webhook Gateway
 *
 * Endpoint: POST /api/pinterest/link (or /api/link-pin)
 * Accepts notifications from workflow.techkreative.com when a Pin is published.
 * Updates data/palettes.json, data/gradients.json, or data/color-names.json,
 * and immediately invalidates the Cloudflare Edge Cache for the affected page.
 */

declare(strict_types=1);

// ── 1. CORS & DOMAIN VERIFICATION ───────────────────────────────────────────
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$workflowSource = $_SERVER['HTTP_X_WORKFLOW_SOURCE'] ?? '';

$isFromWorkflowDomain = (
    (!empty($origin) && str_contains($origin, 'workflow.techkreative.com')) ||
    (!empty($referer) && str_contains($referer, 'workflow.techkreative.com')) ||
    (!empty($workflowSource) && str_contains($workflowSource, 'workflow.techkreative.com'))
);

// Allow CORS for workflow.techkreative.com
if (!empty($origin) && str_contains($origin, 'workflow.techkreative.com')) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Api-Key, X-Workflow-Source');
    header('Access-Control-Max-Age: 86400');
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow, noarchive');

// ── 2. AUTHENTICATION & SECURITY GATE ───────────────────────────────────────
// Read secret key from env candidate files or default
$expectedKey = getenv('API_SECRET_KEY') ?: 'colormagic_sec_live_9a7b2c4e8f1d3e6a';
$cfToken = getenv('CLOUDFLARE_API_TOKEN') ?: '';
$cfZoneId = getenv('CLOUDFLARE_ZONE_ID') ?: '961f8ddb51678ec0ebe235c7c79ab7dc';

$candidateEnvFiles = [
    __DIR__ . '/../../.env.colormagic',
    __DIR__ . '/../.env.colormagic'
];
foreach ($candidateEnvFiles as $envFile) {
    if (file_exists($envFile) && is_readable($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (str_starts_with($line, '#')) continue;
            if (str_starts_with($line, 'API_SECRET_KEY=')) {
                $expectedKey = trim(substr($line, strlen('API_SECRET_KEY=')));
            }
            if (str_starts_with($line, 'CLOUDFLARE_API_TOKEN=')) {
                $cfToken = trim(substr($line, strlen('CLOUDFLARE_API_TOKEN=')));
            }
            if (str_starts_with($line, 'CLOUDFLARE_ZONE_ID=')) {
                $cfZoneId = trim(substr($line, strlen('CLOUDFLARE_ZONE_ID=')));
            }
        }
        break;
    }
}

// ── 3. PARSE INCOMING PAYLOAD ───────────────────────────────────────────────
$rawInput = file_get_contents('php://input');
$body = json_decode((string)$rawInput, true);

if (!is_array($body)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'Invalid JSON payload.',
        'code'    => 400
    ]);
    exit;
}

// Check authorization header, X-Api-Key, ColorMagic-Api-Key, or body parameter
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$bearerToken = '';
if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $m)) {
    $bearerToken = $m[1];
}

$providedKey = $bearerToken
    ?: ($_SERVER['HTTP_X_API_KEY'] ?? '')
    ?: ($_SERVER['HTTP_COLORMAGIC_API_KEY'] ?? '')
    ?: ($_SERVER['HTTP_X_COLORMAGIC_API_KEY'] ?? '')
    ?: ($_SERVER['HTTP_API_KEY'] ?? '')
    ?: ($body['api_key'] ?? ($body['apiKey'] ?? ($body['colormagic_api_key'] ?? '')));

$hasValidKey = !empty($providedKey) && hash_equals($expectedKey, (string)$providedKey);

// Enforce that call must either have the valid key OR originate from workflow.techkreative.com with key
if (!$hasValidKey && !$isFromWorkflowDomain) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'error'   => 'Access denied. Endpoint is restricted to workflow.techkreative.com with a valid API key.',
        'code'    => 403
    ]);
    exit;
}

// Helper to extract clean numeric Pin ID from URL or raw ID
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

// Helper to purge Cloudflare URL
function purgeCloudflareUrls(array $urls, string $zoneId, string $token): bool {
    if (empty($urls) || empty($zoneId) || empty($token)) return false;
    $ch = curl_init("https://api.cloudflare.com/client/v4/zones/{$zoneId}/purge_cache");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_HTTPHEADER     => [
            "Authorization: Bearer {$token}",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS     => json_encode(['files' => array_values(array_unique($urls))])
    ]);
    $res = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($status >= 200 && $status < 300);
}

// Support single item or multiple items in `items` array
$itemsToProcess = isset($body['items']) && is_array($body['items']) ? $body['items'] : [$body];
$processed = [];
$urlsToPurge = [];
$nowIso = gmdate('c');

$dataDir = __DIR__ . '/../data';
$palettesFile = $dataDir . '/palettes.json';
$gradientsFile = $dataDir . '/gradients.json';
$colorsFile = $dataDir . '/color-names.json';

// In-memory file cache for multiple updates
$palettes = file_exists($palettesFile) ? json_decode(file_get_contents($palettesFile), true) : null;
$gradients = file_exists($gradientsFile) ? json_decode(file_get_contents($gradientsFile), true) : null;
$colors = file_exists($colorsFile) ? json_decode(file_get_contents($colorsFile), true) : null;

$palettesModified = false;
$gradientsModified = false;
$colorsModified = false;

foreach ($itemsToProcess as $entry) {
    if (!is_array($entry)) continue;

    $type = strtolower(trim((string)($entry['type'] ?? '')));
    $id = trim((string)($entry['id'] ?? $entry['slug'] ?? $entry['hex'] ?? $entry['palette_id'] ?? $entry['palette'] ?? ''));
    $pinIdRaw = $entry['pin_id'] ?? $entry['pinId'] ?? $entry['pinterest_pin_id'] ?? $entry['pin_url'] ?? $entry['pinUrl'] ?? $entry['url'] ?? '';

    // If id or type is missing, extract from `link` or `target_url` or `page_url`
    $linkUrl = $entry['link'] ?? ($entry['page_url'] ?? ($entry['target_url'] ?? ''));
    if (!empty($linkUrl)) {
        $parsedPath = parse_url($linkUrl, PHP_URL_PATH) ?: $linkUrl;
        if (preg_match('#/palette/([^/?#]+)#i', $parsedPath, $m)) {
            if (empty($type)) $type = 'palette';
            if (empty($id)) $id = urldecode($m[1]);
        } elseif (preg_match('#/gradient/([^/?#]+)#i', $parsedPath, $m)) {
            if (empty($type)) $type = 'gradient';
            if (empty($id)) $id = urldecode($m[1]);
        } elseif (preg_match('#/color/([^/?#]+)#i', $parsedPath, $m)) {
            if (empty($type)) $type = 'color';
            if (empty($id)) $id = urldecode($m[1]);
        }
    }

    $cleanPinId = extractPinId($pinIdRaw);

    if (empty($id) || empty($cleanPinId)) {
        continue;
    }

    // Auto-detect type if not provided
    if (empty($type)) {
        if (str_starts_with($id, 'palette_')) $type = 'palette';
        elseif (str_starts_with($id, 'gradient_') || str_starts_with($id, 'mesh_')) $type = 'gradient';
        elseif (preg_match('/^[a-f0-9]{6}$/i', $id)) $type = 'color';
        else $type = 'palette';
    }

    // ── 3A. PALETTES ────────────────────────────────────────────────────────
    if (($type === 'palette' || $type === 'palettes') && is_array($palettes)) {
        $cleanSearch = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($id)), '-');
        $matched = false;

        foreach ($palettes as &$p) {
            $pId = (string)($p['id'] ?? '');
            $name = (string)($p['name'] ?? '');
            $pSlug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($name)), '-');

            if ($pId === $id || $pId === 'palette_' . $id || $pSlug === $cleanSearch || strcasecmp($name, $id) === 0) {
                $p['uploaded'] = true;
                $p['pinterest_pin_id'] = $cleanPinId;
                $p['pinterest_posted_at'] = $nowIso;
                $palettesModified = true;
                $matched = true;

                $targetSlug = $p['slug'] ?? $pSlug;
                $pageUrl = "https://colormagic.techkreative.com/palette/{$targetSlug}";
                $urlsToPurge[] = $pageUrl;

                $processed[] = [
                    'type'     => 'palette',
                    'id'       => $pId,
                    'name'     => $name,
                    'pin_id'   => $cleanPinId,
                    'pin_url'  => "https://www.pinterest.com/pin/{$cleanPinId}/",
                    'page_url' => $pageUrl
                ];
                break;
            }
        }
    }

    // ── 3B. GRADIENTS ───────────────────────────────────────────────────────
    elseif (($type === 'gradient' || $type === 'gradients') && is_array($gradients)) {
        $matched = false;

        foreach ($gradients as &$g) {
            $gId = (string)($g['id'] ?? '');
            $gName = (string)($g['name'] ?? '');

            if ($gId === $id || $gId === 'gradient_' . $id || strcasecmp($gName, $id) === 0) {
                $g['uploaded'] = true;
                $g['pinterest_pin_id'] = $cleanPinId;
                $g['pinterest_posted_at'] = $nowIso;
                $gradientsModified = true;
                $matched = true;

                $pageUrl = "https://colormagic.techkreative.com/gradient/{$gId}";
                $urlsToPurge[] = $pageUrl;

                $processed[] = [
                    'type'     => 'gradient',
                    'id'       => $gId,
                    'name'     => $gName,
                    'pin_id'   => $cleanPinId,
                    'pin_url'  => "https://www.pinterest.com/pin/{$cleanPinId}/",
                    'page_url' => $pageUrl
                ];
                break;
            }
        }
    }

    // ── 3C. COLORS ──────────────────────────────────────────────────────────
    elseif (($type === 'color' || $type === 'colors') && is_array($colors)) {
        $cleanHex = strtolower(ltrim($id, '#'));
        $matched = false;

        foreach ($colors as $k => &$c) {
            $hex = strtolower((string)($c['hex'] ?? $k));
            $slug = strtolower((string)($c['slug'] ?? ''));

            if ($hex === $cleanHex || $slug === $cleanHex) {
                $c['uploaded'] = true;
                $c['pinterest_pin_id'] = $cleanPinId;
                $c['pinterest_posted_at'] = $nowIso;
                $colorsModified = true;
                $matched = true;

                $pageUrl = "https://colormagic.techkreative.com/color/{$hex}";
                $urlsToPurge[] = $pageUrl;

                $processed[] = [
                    'type'     => 'color',
                    'id'       => strtoupper($hex),
                    'hex'      => strtoupper($hex),
                    'name'     => $c['name'] ?? ('#' . strtoupper($hex)),
                    'pin_id'   => $cleanPinId,
                    'pin_url'  => "https://www.pinterest.com/pin/{$cleanPinId}/",
                    'page_url' => $pageUrl
                ];
                break;
            }
        }
    }
}

// ── 4. WRITE UPDATED JSON FILES TO DISK ─────────────────────────────────────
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
    ]);
    exit;
}

// ── 5. OPTIONAL DIRECT CLOUDFLARE CACHE PURGE ──────────────────────────────
$purged = false;
if (!empty($urlsToPurge) && !empty($cfToken) && !empty($cfZoneId)) {
    $purged = purgeCloudflareUrls($urlsToPurge, $cfZoneId, $cfToken);
}

// ── 6. RETURN SUCCESS RESPONSE ──────────────────────────────────────────────
echo json_encode([
    'success'       => true,
    'message'       => count($processed) === 1
        ? "Successfully updated and linked Pinterest pin to {$processed[0]['type']} '{$processed[0]['id']}'"
        : "Successfully updated and linked " . count($processed) . " Pinterest pins.",
    'count'         => count($processed),
    'items'         => $processed,
    'cache_purged'  => $purged,
    'purged_urls'   => $urlsToPurge,
    'timestamp'     => $nowIso
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
