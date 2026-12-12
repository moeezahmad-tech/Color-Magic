<?php
include '../../components/config.php';
/** @var string $base */
$gradientData = json_decode((string) file_get_contents(__DIR__ . '/../../data/gradients.json'), true);
$gradientCount = number_format(is_array($gradientData) ? count($gradientData) : 0);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Color Magic | Explore CSS Gradients</title>
    <meta name="description"
        content="Browse <?= $gradientCount ?> beautiful CSS gradients — linear, radial, and mesh. Copy ready-to-use CSS for your projects." />
    <meta name="keywords" content="css gradients, linear gradient, radial gradient, design tool, TechKreative" />
    <meta name="author" content="Color Magic" />
    <meta name="robots" content="index, follow" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-537L4MR968"></script>
    <script src="<?= $base ?>/assets/js/app.js" defer></script>
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://colormagic.techkreative.com/gradients/" />
    <meta property="og:title" content="Color Magic | Explore CSS Gradients" />
    <meta property="og:description"
        content="Explore <?= $gradientCount ?> beautiful CSS gradients — linear and radial — ready to copy." />
    <meta property="og:image" content="https://colormagic.techkreative.com/assets/images/logo-512.png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Color Magic | Explore CSS Gradients" />
    <meta name="twitter:description" content="Browse <?= $gradientCount ?> beautiful CSS gradients, ready to copy into your projects." />
    <meta name="twitter:image" content="https://colormagic.techkreative.com/assets/images/logo-512.png" />
    <link rel="canonical" href="https://colormagic.techkreative.com/gradients/" />
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"CollectionPage","name":"Color Magic | Explore CSS Gradients","url":"https://colormagic.techkreative.com/gradients/","description":"Browse <?= $gradientCount ?> beautiful CSS gradients, ready to copy into your projects."}</script>
    <link rel="manifest" href="<?= $base ?>/manifest.json" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <link rel="icon" type="image/png" href="<?= $base ?>/assets/images/logo.png" />
    <link rel="apple-touch-icon" href="<?= $base ?>/assets/images/logo.png" />

    <!-- Resource Preconnects -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />

    <!-- Preload Fonts & Non-Blocking CSS -->
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" media="print" onload="this.media='all'" />
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" /></noscript>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" media="print" onload="this.media='all'" />
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" /></noscript>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/main.css" />
    <script>
        (function(){
            var w = console.warn;
            console.warn = function() {
                if (arguments[0] && typeof arguments[0] === 'string' && arguments[0].indexOf('cdn.tailwindcss.com') !== -1) return;
                return w.apply(console, arguments);
            };
        })();
    </script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config" src="<?= $base ?>/assets/js/tailwind-config.js"></script>
    <style>
        /* ── Critical Layout Stability (Zero CLS) ── */
        header {
            min-height: 64px;
        }

        #gradientGrid {
            min-height: 800px;
        }
        /* ── Sidebar nav button styles ── */
        .sb-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 11px 14px;
            border-radius: 14px;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            cursor: pointer;
            border: none;
            background: none;
        }

        .sb-btn .sb-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            transition: transform 0.22s ease;
        }

        .sb-btn:hover .sb-icon {
            transform: scale(1.12);
        }

        .sb-btn.sb-inactive {
            color: #475569;
            background: transparent;
        }

        .sb-btn.sb-inactive:hover {
            background: #fdf2f8;
            color: #ec4899;
        }

        .sb-btn.sb-inactive .sb-icon {
            background: #fdf2f8;
            color: #ec4899;
        }

        .sb-btn.sb-active {
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            color: #fff;
            box-shadow: 0 8px 24px -6px rgba(236, 72, 153, 0.45);
        }

        .sb-btn.sb-active .sb-icon {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        .sb-btn.sb-active:hover {
            box-shadow: 0 12px 28px -6px rgba(124, 58, 237, 0.45);
            transform: translateY(-1px);
        }

        .dark .sb-btn.sb-inactive {
            color: #94a3b8;
        }

        .dark .sb-btn.sb-inactive:hover {
            background: #1e293b;
            color: #ec4899;
        }

        .dark .sb-btn.sb-inactive .sb-icon {
            background: #1e293b;
            color: #ec4899;
        }

        /* ── Gradient card styles ── */
        .gradient-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gradient-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(124, 58, 237, 0.15);
        }

        .gradient-preview {
            transition: transform 0.4s ease;
        }

        .gradient-card:hover .gradient-preview {
            transform: scale(1.04);
        }

        .copy-css-btn.copied-state {
            background: rgba(34, 197, 94, 0.9) !important;
            color: white !important;
        }

        /* Mobile overlay */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.2s ease both;
        }

        /* Filter panel transition */
        #filterPanel {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease, padding 0.3s ease;
            opacity: 0;
        }

        #filterPanel.open {
            max-height: 500px;
            opacity: 1;
        }

        /* Filter toggle active state */
        .filter-toggle-active {
            background: linear-gradient(135deg, #7c3aed, #ec4899) !important;
            color: #fff !important;
            border-color: transparent !important;
            box-shadow: 0 4px 14px -4px rgba(124, 58, 237, 0.4);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white min-h-screen">
    <?php include '../../components/navbar.php'; ?>

    <!-- ══ MOBILE OVERLAY ════════════════════════════════════════════════════════ -->
    <div id="mobileMenuOverlay"
        class="fixed inset-0 z-[60] bg-white/98 dark:bg-background-dark/98 backdrop-blur-lg hidden flex-col p-6 animate-fadeIn">
        <div class="flex items-center justify-between mb-6">
            <a href="<?= $base ?>/" class="flex items-center gap-2 text-primary">
                <img src="<?= $base ?>/assets/images/logo.png" alt="Color Magic Logo" class="h-8 w-8 object-contain" />
                <span class="text-xl font-bold tracking-tight">
                    <span class="text-slate-900 dark:text-white">Color</span>
                    <span class="bg-gradient-to-r from-secondary to-primary bg-clip-text text-transparent">Magic</span>
                </span>
            </a>
            <button id="closeMobileMenuBtn"
                class="p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors"
                aria-label="Close menu">
                <i class="bi bi-x-lg text-2xl"></i>
            </button>
        </div>
        <div class="space-y-2">
            <a href="<?= $base ?>/" class="sb-btn sb-inactive w-full"><span class="sb-icon"><i
                        class="bi bi-house-door"></i></span>
                <div>
                    <span class="block font-bold">Home</span><span class="text-xs opacity-60">Go to homepage</span>
                </div>
            </a>
            <a href="<?= $base ?>/palettes" class="sb-btn sb-inactive w-full"><span class="sb-icon"><i
                        class="bi bi-palette"></i></span>
                <div>
                    <span class="block font-bold">Explore Palettes</span><span class="text-xs opacity-60">Browse
                        collections</span>
                </div>
            </a>
            <a href="<?= $base ?>/gradients" class="sb-btn sb-active w-full"><span class="sb-icon"><i
                        class="bi bi-rainbow"></i></span>
                <div>
                    <span class="block font-bold">Gradients</span><span class="text-xs opacity-75">Browse CSS
                        gradients</span>
                </div>
            </a>
            <a href="<?= $base ?>/find-color" class="sb-btn sb-inactive w-full"><span class="sb-icon"><i
                        class="bi bi-eyedropper"></i></span>
                <div>
                    <span class="block font-bold">Find Color</span><span class="text-xs opacity-60">Hex to name &amp;
                        info</span>
                </div>
            </a>
            <a href="<?= $base ?>/generate-palette" class="sb-btn sb-inactive w-full"><span class="sb-icon"><i
                        class="bi bi-stars"></i></span>
                <div>
                    <span class="block font-bold">Generate Palette</span><span class="text-xs opacity-60">Create color
                        schemes</span>
                </div>
            </a>
            <a href="<?= $base ?>/profile" rel="nofollow" class=" sb-btn sb-inactive w-full"><span class="sb-icon"><i
                        class="bi bi-heart-fill"></i></span>
                <div>
                    <span class="block font-bold">Favorites</span><span class="text-xs opacity-60">Your saved colors,
                        palettes &amp; gradients</span>
                </div>
            </a>
            <div class="border-t border-slate-200 dark:border-slate-700 my-2"></div>
            <a href="<?= $base ?>/open-source" class="sb-btn sb-inactive w-full"><span class="sb-icon"><i
                        class="bi bi-github"></i></span>
                <div>
                    <span class="block font-bold">Open Source</span><span class="text-xs opacity-60">View on
                        GitHub</span>
                </div>
            </a>
        </div>
    </div>

    <!-- ══ MAIN CONTENT ════════════════════════════════════════════════════════ -->
    <main class="w-full max-w-7xl mx-auto pt-16 pb-8 px-5 md:px-8 flex flex-col gap-8">
        <!-- Page hero -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight mb-2">
                    Explore CSS Gradients
                </h1>
                <p class="text-slate-500 dark:text-slate-400 text-base max-w-xl">
                    Browse beautiful linear, radial &amp; mesh gradients — filter by style, copy
                    ready-to-use CSS with a single click.
                </p>
            </div>
            <div class="flex items-center gap-3 text-sm text-slate-500 dark:text-slate-400">
                <span id="gradientCount" class="font-mono"></span>
            </div>
        </div>

        <!-- Gradients explorer card -->
        <div
            class="bg-white dark:bg-slate-900 p-4 md:p-5 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800">
            <!-- Search + Filter toggle row -->
            <div class="flex items-center gap-3 mb-5">
                <div class="relative group flex-1">
                    <i
                        class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg group-focus-within:text-primary transition-colors"></i>
                    <input id="gradientSearchInput"
                        class="w-full bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-2xl py-3 pl-11 pr-5 text-sm focus:border-primary focus:outline-none transition-all shadow-sm placeholder:text-slate-400"
                        placeholder="Search gradient name, style, or type…" type="text" aria-label="Search gradients" />
                </div>
                <button id="filterToggleBtn"
                    class="flex items-center gap-2 px-4 py-3 rounded-2xl border-none bg-slate-100 dark:bg-slate-800 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all shrink-0"
                    aria-expanded="false" aria-controls="filterPanel">
                    <i class="bi bi-sliders text-base"></i>
                    <span class="hidden sm:inline">Filters</span>
                    <i class="bi bi-chevron-down text-xs transition-transform" id="filterChevron"></i>
                </button>
            </div>

            <!-- Collapsible filter panel -->
            <div id="filterPanel" class="px-1">
                <!-- Type filter -->
                <div class="mb-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">
                        Type</p>
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by type">
                        <button
                            class="type-filter flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-white text-xs font-bold shadow-md shadow-primary/20 border border-transparent transition-all"
                            data-type="all">
                            <i class="bi bi-collection"></i> All
                        </button>
                        <button
                            class="type-filter flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-violet-50 dark:hover:bg-slate-700 text-xs font-semibold transition-all border border-slate-200 dark:border-slate-700"
                            data-type="linear">
                            <i class="bi bi-arrow-right text-[11px]"></i> Linear
                        </button>
                        <button
                            class="type-filter flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-amber-50 dark:hover:bg-slate-700 text-xs font-semibold transition-all border border-slate-200 dark:border-slate-700"
                            data-type="radial">
                            <i class="bi bi-circle text-[11px]"></i> Radial
                        </button>
                        <button
                            class="type-filter flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 dark:hover:bg-slate-700 text-xs font-semibold transition-all border border-slate-200 dark:border-slate-700"
                            data-type="mesh">
                            <i class="bi bi-grid-3x3-gap text-[11px]"></i> Mesh
                        </button>
                    </div>
                </div>

                <!-- Style filter -->
                <div class="mb-2">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                            Style</p>
                        <button id="clearStyleBtn"
                            class="text-[11px] text-primary hover:underline font-semibold hidden">Clear filter</button>
                    </div>
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by style"
                        id="styleFilterContainer">
                        <button
                            class="style-filter flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-white text-xs font-bold shadow-md shadow-primary/20 border border-transparent transition-all"
                            data-style="all">
                            All Styles
                        </button>
                        <!-- Style buttons injected by JS -->
                    </div>
                </div>
            </div>

            <!-- Grid -->
            <div id="gradientGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                <?php for ($i = 0; $i < 12; $i++): ?>
                <div class="col-span-1 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-4 flex flex-col justify-between h-[230px] animate-pulse">
                    <div class="h-32 rounded-2xl bg-slate-100 dark:bg-slate-800 w-full mb-3"></div>
                    <div class="flex items-center justify-between">
                        <div class="h-4 bg-slate-100 dark:bg-slate-800 rounded w-1/3"></div>
                        <div class="flex gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>

            <!-- Load more -->
            <div class="flex flex-col items-center gap-3 pt-6 mb-12" id="gradientPagination">
                <p id="gradientCountStatus" class="text-sm text-slate-500 dark:text-slate-400"></p>
                <button id="loadMoreGradientsBtn" type="button"
                    class="hidden px-6 py-3 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl transition-all shadow-lg shadow-primary/20">
                    Load More Gradients
                </button>
            </div>
        </div>
    </main>

    <?php include '../../components/footer.php'; ?>

    <script>
        window.CM_ACTIVE_PAGE = "gradients";

        // Filter panel toggle
        (function () {
            var toggleBtn = document.getElementById('filterToggleBtn');
            var panel = document.getElementById('filterPanel');
            var chevron = document.getElementById('filterChevron');
            if (!toggleBtn || !panel) return;

            toggleBtn.addEventListener('click', function () {
                var isOpen = panel.classList.toggle('open');
                toggleBtn.setAttribute('aria-expanded', isOpen);
                toggleBtn.classList.toggle('filter-toggle-active', isOpen);
                if (chevron) chevron.style.transform = isOpen ? 'rotate(180deg)' : '';
            });
        })();
    </script>
    <script src="<?= $base ?>/assets/js/utils.js?v=2.1" defer></script>
    <script src="<?= $base ?>/assets/js/services/favorites.js?v=2.1" defer></script>
    <script src="<?= $base ?>/assets/js/components/gradient-card.js?v=2.1" defer></script>
    <script src="<?= $base ?>/assets/js/gradients-page.js?v=3" defer></script>
</body>

</html>