<?php include '../../components/config.php'; /** @var string $base */ ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contrast Checker - WCAG Color Contrast Tool | Color Magic</title>
    <meta name="description" content="Free contrast checker for WCAG AA and AAA. Test text and background colors, preview readability, and check contrast ratios instantly." />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="Color Magic" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://colormagic.techkreative.com/contrast-checker/" />
    <meta property="og:title" content="Contrast Checker - WCAG Color Contrast Tool | Color Magic" />
    <meta property="og:description" content="Free contrast checker for WCAG AA and AAA. Test text and background colors, preview readability, and check contrast ratios instantly." />
    <meta property="og:image" content="https://colormagic.techkreative.com/assets/images/logo-512.png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Contrast Checker - WCAG Color Contrast Tool | Color Magic" />
    <meta name="twitter:description" content="Free contrast checker for WCAG AA and AAA. Test text and background colors, preview readability, and check contrast ratios instantly." />
    <meta name="twitter:image" content="https://colormagic.techkreative.com/assets/images/logo-512.png" />
    <link rel="canonical" href="https://colormagic.techkreative.com/contrast-checker/" />
    <link rel="icon" type="image/x-icon" href="<?= $base ?>/favicon.ico" />
    <link rel="icon" type="image/png" href="<?= $base ?>/assets/images/logo.png" />
    <link rel="manifest" href="<?= $base ?>/manifest.json" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-537L4MR968"></script>
    <script src="<?= $base ?>/assets/js/app.js" defer></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="<?= $base ?>/assets/css/main.css" />
    <script id="tailwind-config" src="<?= $base ?>/assets/js/tailwind-config.js"></script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white min-h-screen">
    <?php include '../../components/navbar.php'; ?>
    <main class="w-full max-w-5xl mx-auto px-5 md:px-8 py-12 md:py-16 space-y-6">
        <section class="rounded-2xl bg-gradient-to-br from-violet-500/10 via-pink-50 to-fuchsia-500/10 dark:from-violet-500/20 dark:via-slate-900 dark:to-fuchsia-500/20 p-7 md:p-10 border border-violet-100 dark:border-slate-800">
            <p class="text-sm font-bold text-violet-600 dark:text-violet-400 mb-2"><i class="bi bi-universal-access mr-1"></i> Accessibility tool</p>
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight mb-3">WCAG Color Contrast Checker</h1>
            <p class="text-slate-600 dark:text-slate-300 max-w-2xl">Check text and background color contrast, preview readability, and see whether your color combination meets WCAG AA and AAA guidelines.</p>
        </section>

        <section class="bg-white dark:bg-slate-900 p-5 md:p-7 rounded-2xl border border-slate-200 dark:border-slate-800" aria-labelledby="checker-title">
            <h2 id="checker-title" class="font-bold text-xl mb-5">Choose your colors</h2>
            <div class="grid md:grid-cols-[1fr_auto_1fr] gap-4 items-end">
                <label class="block text-xs font-bold text-slate-500 uppercase">Text color
                    <div class="mt-1 flex gap-2">
                        <input id="foregroundPicker" type="color" value="#008080" class="w-14 h-12 p-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer" aria-label="Choose text color" />
                        <input id="foregroundHex" type="text" value="#008080" maxlength="7" class="min-w-0 flex-1 px-3 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 font-mono uppercase" aria-label="Text color hex value" />
                    </div>
                </label>
                <button id="swapColors" type="button" class="justify-self-center inline-flex items-center gap-2 px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 font-semibold hover:bg-slate-50 dark:hover:bg-slate-800" aria-label="Swap text and background colors">
                    <i class="bi bi-arrow-left-right"></i><span class="md:hidden">Swap colors</span>
                </button>
                <label class="block text-xs font-bold text-slate-500 uppercase">Background color
                    <div class="mt-1 flex gap-2">
                        <input id="backgroundPicker" type="color" value="#FFFFFF" class="w-14 h-12 p-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer" aria-label="Choose background color" />
                        <input id="backgroundHex" type="text" value="#FFFFFF" maxlength="7" class="min-w-0 flex-1 px-3 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 font-mono uppercase" aria-label="Background color hex value" />
                    </div>
                </label>
            </div>
            <p id="colorError" class="hidden mt-3 text-sm text-red-600" role="alert">Enter a valid 6-digit hex color for both fields.</p>

            <div id="samplePreview" class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 md:p-9" style="color:#008080;background-color:#FFFFFF">
                <p class="text-sm">Normal text sample — The quick brown fox jumps over the lazy dog.</p>
                <p class="text-2xl font-bold mt-4">Large text sample</p>
            </div>

            <div class="mt-6 grid md:grid-cols-[auto_1fr] gap-5 items-center">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-800 px-6 py-4 text-center">
                    <p class="text-xs font-bold text-slate-500 uppercase">Contrast ratio</p>
                    <output id="contrastRatio" class="block text-3xl font-bold mt-1" aria-live="polite">4.77:1</output>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-center"><p class="text-xs text-slate-500">AA normal</p><span id="aaNormal" class="inline-block mt-1 rounded-full px-2.5 py-1 text-xs font-bold"></span></div>
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-center"><p class="text-xs text-slate-500">AA large</p><span id="aaLarge" class="inline-block mt-1 rounded-full px-2.5 py-1 text-xs font-bold"></span></div>
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-center"><p class="text-xs text-slate-500">AAA normal</p><span id="aaaNormal" class="inline-block mt-1 rounded-full px-2.5 py-1 text-xs font-bold"></span></div>
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-center"><p class="text-xs text-slate-500">AAA large</p><span id="aaaLarge" class="inline-block mt-1 rounded-full px-2.5 py-1 text-xs font-bold"></span></div>
                </div>
            </div>
        </section>

        <section class="bg-white dark:bg-slate-900 p-6 md:p-8 rounded-2xl border border-slate-200 dark:border-slate-800">
            <h2 class="text-xl font-bold mb-3">WCAG contrast requirements</h2>
            <p class="text-sm leading-6 text-slate-600 dark:text-slate-400">WCAG AA requires a contrast ratio of at least 4.5:1 for normal text and 3:1 for large text. AAA requires 7:1 for normal text and 4.5:1 for large text. Large text is at least 18pt (24px) regular or 14pt (about 18.7px) bold.</p>
        </section>

        <section class="space-y-4" aria-labelledby="faq-title">
            <h2 id="faq-title" class="text-xl font-bold">Frequently Asked Questions</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">What is a WCAG contrast ratio?</h3><p class="text-sm text-slate-600 dark:text-slate-400">It compares the relative luminance of text and its background to estimate readability. Ratios range from 1:1 to 21:1.</p></article>
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">What contrast ratio passes WCAG AA?</h3><p class="text-sm text-slate-600 dark:text-slate-400">Normal text needs at least 4.5:1. Large text needs at least 3:1 to pass WCAG AA.</p></article>
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">What are the WCAG AAA requirements?</h3><p class="text-sm text-slate-600 dark:text-slate-400">WCAG AAA requires at least 7:1 for normal text and 4.5:1 for large text.</p></article>
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">What counts as large text?</h3><p class="text-sm text-slate-600 dark:text-slate-400">Large text is at least 18pt (24 CSS pixels) regular or 14pt (about 18.7 CSS pixels) bold.</p></article>
            </div>
        </section>
        <nav class="flex flex-wrap gap-4 text-sm font-semibold" aria-label="Related color tools">
            <a href="<?= $base ?>/rgb-to-hex/" class="text-primary hover:underline">RGB to Hex converter</a>
            <a href="<?= $base ?>/hex-to-rgb/" class="text-primary hover:underline">Hex to RGB converter</a>
        </nav>
        <script type="application/ld+json">
        {
            "@context":"https://schema.org","@type":"FAQPage","mainEntity":[
                {"@type":"Question","name":"What is a WCAG contrast ratio?","acceptedAnswer":{"@type":"Answer","text":"It compares the relative luminance of text and its background to estimate readability. Ratios range from 1:1 to 21:1."}},
                {"@type":"Question","name":"What contrast ratio passes WCAG AA?","acceptedAnswer":{"@type":"Answer","text":"Normal text needs at least 4.5:1. Large text needs at least 3:1 to pass WCAG AA."}},
                {"@type":"Question","name":"What are the WCAG AAA requirements?","acceptedAnswer":{"@type":"Answer","text":"WCAG AAA requires at least 7:1 for normal text and 4.5:1 for large text."}},
                {"@type":"Question","name":"What counts as large text?","acceptedAnswer":{"@type":"Answer","text":"Large text is at least 18pt (24 CSS pixels) regular or 14pt (about 18.7 CSS pixels) bold."}}
            ]
        }
        </script>
        <script type="application/ld+json">
        {"@context":"https://schema.org","@type":"WebApplication","name":"Contrast Checker - Color Magic","url":"https://colormagic.techkreative.com/contrast-checker/","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","description":"Free color contrast checker for WCAG AA and AAA text accessibility.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}
        </script>
    </main>
    <?php include '../../components/footer.php'; ?>
    <script>
    (function () {
        var foregroundHex = document.getElementById('foregroundHex');
        var backgroundHex = document.getElementById('backgroundHex');
        var foregroundPicker = document.getElementById('foregroundPicker');
        var backgroundPicker = document.getElementById('backgroundPicker');
        var error = document.getElementById('colorError');

        function normalizedHex(value) {
            var hex = value.trim().replace(/^#/, '');
            return /^[0-9a-f]{6}$/i.test(hex) ? '#' + hex.toUpperCase() : null;
        }
        function luminance(hex) {
            var channels = [1, 3, 5].map(function (index) {
                var value = parseInt(hex.slice(index, index + 2), 16) / 255;
                return value <= 0.04045 ? value / 12.92 : Math.pow((value + 0.055) / 1.055, 2.4);
            });
            return channels[0] * 0.2126 + channels[1] * 0.7152 + channels[2] * 0.0722;
        }
        function badge(id, passes) {
            var element = document.getElementById(id);
            element.textContent = passes ? 'Pass' : 'Fail';
            element.className = 'inline-block mt-1 rounded-full px-2.5 py-1 text-xs font-bold ' +
                (passes ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300');
        }
        function update() {
            var foreground = normalizedHex(foregroundHex.value);
            var background = normalizedHex(backgroundHex.value);
            if (!foreground || !background) {
                error.classList.remove('hidden');
                return;
            }
            error.classList.add('hidden');
            foregroundHex.value = foreground;
            backgroundHex.value = background;
            foregroundPicker.value = foreground;
            backgroundPicker.value = background;
            var lighter = Math.max(luminance(foreground), luminance(background));
            var darker = Math.min(luminance(foreground), luminance(background));
            var ratio = (lighter + 0.05) / (darker + 0.05);
            document.getElementById('samplePreview').style.color = foreground;
            document.getElementById('samplePreview').style.backgroundColor = background;
            document.getElementById('contrastRatio').textContent = ratio.toFixed(2) + ':1';
            badge('aaNormal', ratio >= 4.5);
            badge('aaLarge', ratio >= 3);
            badge('aaaNormal', ratio >= 7);
            badge('aaaLarge', ratio >= 4.5);
        }
        foregroundHex.addEventListener('input', update);
        backgroundHex.addEventListener('input', update);
        foregroundPicker.addEventListener('input', function () { foregroundHex.value = foregroundPicker.value; update(); });
        backgroundPicker.addEventListener('input', function () { backgroundHex.value = backgroundPicker.value; update(); });
        document.getElementById('swapColors').addEventListener('click', function () {
            var value = foregroundHex.value;
            foregroundHex.value = backgroundHex.value;
            backgroundHex.value = value;
            update();
        });
        update();
    })();
    </script>
</body>
</html>
