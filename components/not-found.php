<?php
/**
 * Shared 404 Not Found renderer for unknown colors, palettes, and gradients.
 * Expects $base (from components/config.php), $notFoundTitle, and $notFoundMessage to be set.
 */
if (!headers_sent()) {
    header('HTTP/1.1 404 Not Found');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cloudflare-CDN-Cache-Control: no-store');
}

$base = $base ?? '';
$pageTitle = $notFoundTitle ?? 'Page Not Found';
$pageMessage = $notFoundMessage ?? 'The requested resource does not exist in our color library.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Color Magic</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/js/tailwind-config.js"></script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white min-h-screen flex flex-col">
    <?php include __DIR__ . '/navbar.php'; ?>

    <main class="flex-1 w-full max-w-3xl mx-auto pt-32 pb-20 px-5 flex items-center justify-center">
        <section class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-8 md:p-12 text-center shadow-sm">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-500 mb-5">
                <i class="bi bi-exclamation-circle text-3xl"></i>
            </div>
            <p class="text-xs font-bold uppercase tracking-widest text-rose-500 mb-2">404 Not Found</p>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight mb-3"><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-sm md:text-base text-slate-600 dark:text-slate-400 mb-8 max-w-md mx-auto">
                <?= htmlspecialchars($pageMessage, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/" class="px-5 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white text-sm font-semibold transition-all">
                    Go Home
                </a>
                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/palettes/" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold transition-all">
                    Browse Palettes
                </a>
                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/gradients/" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold transition-all">
                    Browse Gradients
                </a>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
<?php
exit;
