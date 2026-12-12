<?php include '../../components/config.php'; /** @var string $base */ ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RGB to Hex Converter - Free Online Tool | Color Magic</title>
    <meta name="description" content="Free RGB to hex converter. Convert color values, preview colors, copy hex code, and view HSL plus the closest color name." />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="Color Magic" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://colormagic.techkreative.com/rgb-to-hex/" />
    <meta property="og:title" content="RGB to Hex Converter - Free Online Tool | Color Magic" />
    <meta property="og:description" content="Free RGB to hex converter. Convert color values, preview colors, copy hex code, and view HSL plus the closest color name." />
    <meta property="og:image" content="https://colormagic.techkreative.com/assets/images/logo-512.png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="RGB to Hex Converter - Free Online Tool | Color Magic" />
    <meta name="twitter:description" content="Free RGB to hex converter. Convert color values, preview colors, copy hex code, and view HSL plus the closest color name." />
    <meta name="twitter:image" content="https://colormagic.techkreative.com/assets/images/logo-512.png" />
    <link rel="canonical" href="https://colormagic.techkreative.com/rgb-to-hex/" />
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
        <section class="rounded-2xl bg-gradient-to-br from-secondary/10 via-pink-50 to-primary/10 dark:from-secondary/20 dark:via-slate-900 dark:to-primary/20 p-7 md:p-10 border border-pink-100 dark:border-slate-800">
            <p class="text-sm font-bold text-secondary mb-2"><i class="bi bi-arrow-left-right mr-1"></i> Color converter</p>
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight mb-3">RGB to Hex Converter</h1>
            <p class="text-slate-600 dark:text-slate-300 max-w-2xl">Convert red, green, and blue values to a hex color code instantly. Adjust the channels or use the color picker, then copy your result.</p>
        </section>

        <section class="bg-white dark:bg-slate-900 p-5 md:p-7 rounded-2xl border border-slate-200 dark:border-slate-800" aria-labelledby="converter-title">
            <h2 id="converter-title" class="font-bold text-xl mb-5">Convert RGB values</h2>
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-6 items-start">
                <div>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="text-xs font-bold text-slate-500 uppercase">Red
                            <input id="red" type="number" min="0" max="255" step="1" value="0" class="mt-1 w-full px-3 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-center font-mono text-base" aria-label="Red value from 0 to 255" />
                        </label>
                        <label class="text-xs font-bold text-slate-500 uppercase">Green
                            <input id="green" type="number" min="0" max="255" step="1" value="128" class="mt-1 w-full px-3 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-center font-mono text-base" aria-label="Green value from 0 to 255" />
                        </label>
                        <label class="text-xs font-bold text-slate-500 uppercase">Blue
                            <input id="blue" type="number" min="0" max="255" step="1" value="128" class="mt-1 w-full px-3 py-3 rounded-xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-center font-mono text-base" aria-label="Blue value from 0 to 255" />
                        </label>
                    </div>
                    <p id="rgbError" class="hidden mt-2 text-sm text-red-600" role="alert"></p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase mb-2">Hex color</p>
                            <div class="flex items-center gap-2">
                                <output id="hexOutput" class="font-mono font-bold text-2xl" aria-live="polite">#008080</output>
                                <button id="copyHex" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary text-white font-semibold hover:opacity-90" aria-label="Copy hex code">
                                    <i class="bi bi-clipboard"></i><span>Copy hex code</span>
                                </button>
                            </div>
                        </div>
                        <label class="ml-auto flex items-center gap-3 cursor-pointer">
                            <span class="text-sm font-semibold">Color picker</span>
                            <input id="colorPicker" type="color" value="#008080" class="w-14 h-12 p-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer" aria-label="Choose a color" />
                        </label>
                    </div>
                    <p id="copyStatus" class="min-h-5 mt-2 text-sm text-emerald-600" role="status" aria-live="polite"></p>
                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <p class="rounded-xl bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm"><span class="font-semibold">HSL:</span> <output id="hslOutput">hsl(180, 100%, 25%)</output></p>
                        <p class="rounded-xl bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm"><span class="font-semibold">Closest color name:</span> <output id="nameOutput">Loading…</output></p>
                    </div>
                </div>
                <div id="preview" class="w-full md:w-40 h-32 md:h-40 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-inner" style="background-color:#008080" role="img" aria-label="Preview of #008080"></div>
            </div>
        </section>

        <section class="bg-white dark:bg-slate-900 p-6 md:p-8 rounded-2xl border border-slate-200 dark:border-slate-800">
            <h2 class="text-xl font-bold mb-3">How RGB to hex conversion works</h2>
            <p class="text-sm leading-6 text-slate-600 dark:text-slate-400">Each RGB channel is a number from 0 to 255. Convert each value to two hexadecimal digits and join them in red, green, blue order. For example, RGB(0, 128, 128) becomes <strong class="font-mono">#008080</strong>.</p>
        </section>

        <section class="space-y-4" aria-labelledby="faq-title">
            <h2 id="faq-title" class="text-xl font-bold">Frequently Asked Questions</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">How do I convert RGB to hex?</h3><p class="text-sm text-slate-600 dark:text-slate-400">Convert each red, green, and blue value to a two-digit hexadecimal number and combine them after a # symbol. This tool does it instantly.</p></article>
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">What is RGB(0, 128, 128) in hex?</h3><p class="text-sm text-slate-600 dark:text-slate-400">RGB(0, 128, 128) is <strong>#008080</strong>, the standard CSS color teal.</p></article>
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">What values can RGB channels use?</h3><p class="text-sm text-slate-600 dark:text-slate-400">Each RGB channel is an integer from 0 to 255. Zero means no intensity for that channel and 255 means full intensity.</p></article>
                <article class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800"><h3 class="font-bold mb-2">Can I copy the converted hex code?</h3><p class="text-sm text-slate-600 dark:text-slate-400">Yes. Select Copy hex code to copy the current color code to your clipboard.</p></article>
            </div>
        </section>
        <nav class="flex flex-wrap gap-4 text-sm font-semibold" aria-label="Related color tools">
            <a href="<?= $base ?>/hex-to-rgb/" class="text-primary hover:underline">Hex to RGB converter</a>
            <a href="<?= $base ?>/contrast-checker/" class="text-primary hover:underline">Contrast checker</a>
        </nav>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                {"@type":"Question","name":"How do I convert RGB to hex?","acceptedAnswer":{"@type":"Answer","text":"Convert each red, green, and blue value to a two-digit hexadecimal number and combine them after a # symbol."}},
                {"@type":"Question","name":"What is RGB(0, 128, 128) in hex?","acceptedAnswer":{"@type":"Answer","text":"RGB(0, 128, 128) is #008080, the standard CSS color teal."}},
                {"@type":"Question","name":"What values can RGB channels use?","acceptedAnswer":{"@type":"Answer","text":"Each RGB channel is an integer from 0 to 255."}},
                {"@type":"Question","name":"Can I copy the converted hex code?","acceptedAnswer":{"@type":"Answer","text":"Yes. Select Copy hex code to copy the current color code to your clipboard."}}
            ]
        }
        </script>
        <script type="application/ld+json">
        {"@context":"https://schema.org","@type":"WebApplication","name":"RGB to Hex Converter - Color Magic","url":"https://colormagic.techkreative.com/rgb-to-hex/","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","description":"Free RGB to hex converter with live preview, copyable hex code, HSL values, and closest color name.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}
        </script>
    </main>
    <?php include '../../components/footer.php'; ?>
    <script>
    (function () {
        var fields = ['red', 'green', 'blue'].map(function (id) { return document.getElementById(id); });
        var picker = document.getElementById('colorPicker');
        var output = document.getElementById('hexOutput');
        var preview = document.getElementById('preview');
        var error = document.getElementById('rgbError');
        var colorNames = {};
        var rgb = [0, 128, 128];

        function toHsl(r, g, b) {
            r /= 255; g /= 255; b /= 255;
            var max = Math.max(r, g, b), min = Math.min(r, g, b), h = 0, s = 0, l = (max + min) / 2;
            if (max !== min) {
                var delta = max - min;
                s = l > 0.5 ? delta / (2 - max - min) : delta / (max + min);
                if (max === r) h = (g - b) / delta + (g < b ? 6 : 0);
                else if (max === g) h = (b - r) / delta + 2;
                else h = (r - g) / delta + 4;
                h *= 60;
            }
            return 'hsl(' + Math.round(h) + ', ' + Math.round(s * 100) + '%, ' + Math.round(l * 100) + '%)';
        }

        function updateName() {
            var closest = null, closestDistance = Infinity;
            Object.keys(colorNames).forEach(function (hex) {
                var value = colorNames[hex];
                var name = typeof value === 'string' ? value : value.name;
                var candidate = String((value && value.hex) || hex).replace('#', '');
                if (!name || !/^[0-9a-f]{6}$/i.test(candidate)) return;
                var channels = [0, 2, 4].map(function (i) { return parseInt(candidate.slice(i, i + 2), 16); });
                var distance = channels.reduce(function (sum, channel, i) { return sum + Math.pow(channel - rgb[i], 2); }, 0);
                if (distance < closestDistance) { closestDistance = distance; closest = name; }
            });
            document.getElementById('nameOutput').textContent = closest || 'No matching color name';
        }

        function updateFromRgb() {
            var values = fields.map(function (field) { return field.value; });
            var valid = values.every(function (value) { return value !== '' && Number.isInteger(Number(value)) && Number(value) >= 0 && Number(value) <= 255; });
            if (!valid) {
                error.textContent = 'Enter whole-number RGB values from 0 to 255.';
                error.classList.remove('hidden');
                return;
            }
            error.classList.add('hidden');
            rgb = values.map(Number);
            var hex = '#' + rgb.map(function (value) { return value.toString(16).padStart(2, '0'); }).join('').toUpperCase();
            output.textContent = hex;
            picker.value = hex;
            preview.style.backgroundColor = hex;
            preview.setAttribute('aria-label', 'Preview of ' + hex);
            document.getElementById('hslOutput').textContent = toHsl(rgb[0], rgb[1], rgb[2]);
            updateName();
            document.getElementById('copyStatus').textContent = '';
        }

        fields.forEach(function (field) { field.addEventListener('input', updateFromRgb); });
        picker.addEventListener('input', function () {
            var hex = picker.value.slice(1);
            fields.forEach(function (field, i) { field.value = parseInt(hex.slice(i * 2, i * 2 + 2), 16); });
            updateFromRgb();
        });
        document.getElementById('copyHex').addEventListener('click', async function () {
            var status = document.getElementById('copyStatus');
            try {
                await navigator.clipboard.writeText(output.textContent);
                status.textContent = 'Hex code copied!';
            } catch (copyError) {
                status.textContent = 'Unable to copy. Please copy the hex code manually.';
                console.error('Clipboard copy failed:', copyError);
            }
        });
        fetch(<?= json_encode($base . '/api/color-names.json') ?>).then(function (response) {
            if (!response.ok) throw new Error('Color name data request failed: ' + response.status);
            return response.json();
        }).then(function (data) {
            colorNames = data.data || data;
            updateName();
        }).catch(function (loadError) {
            document.getElementById('nameOutput').textContent = 'Color name unavailable';
            console.error('Unable to load color names:', loadError);
        });
    })();
    </script>
</body>
</html>
