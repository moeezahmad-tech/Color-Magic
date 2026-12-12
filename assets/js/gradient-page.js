/**
 * gradient-page.js
 * Renders a single gradient detail page at /gradient/{id}/
 */

(function () {
    'use strict';

    // ─── Helpers ──────────────────────────────────────────────────────────────

    function hexToRgb(hex) {
        var h = hex.replace('#', '');
        if (h.length === 3) h = h[0]+h[0]+h[1]+h[1]+h[2]+h[2];
        var n = parseInt(h, 16);
        return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
    }

    function hexToHsl(hex) {
        var c = hexToRgb(hex);
        var r = c.r / 255, g = c.g / 255, b = c.b / 255;
        var max = Math.max(r, g, b), min = Math.min(r, g, b);
        var h, s, l = (max + min) / 2;
        if (max === min) { h = s = 0; }
        else {
            var d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = ((g - b) / d + (g < b ? 6 : 0)) / 6; break;
                case g: h = ((b - r) / d + 2) / 6; break;
                case b: h = ((r - g) / d + 4) / 6; break;
            }
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function getLuminance(hex) {
        var c = hexToRgb(hex);
        var linear = [c.r, c.g, c.b].map(function (value) {
            var channel = value / 255;
            return channel <= 0.03928 ? channel / 12.92 : Math.pow((channel + 0.055) / 1.055, 2.4);
        });
        return linear[0] * 0.2126 + linear[1] * 0.7152 + linear[2] * 0.0722;
    }

    function bestContrastText(luminance) {
        return (1.05 / (luminance + 0.05)) >= ((luminance + 0.05) / 0.05) ? '#FFFFFF' : '#000000';
    }

    function copyToClipboard(text, btn, origHTML) {
        navigator.clipboard.writeText(text).then(function () {
            var icon = btn.querySelector('i');
            if (icon) icon.className = 'bi bi-check-circle-fill';
            setTimeout(function () {
                if (origHTML) btn.innerHTML = origHTML;
            }, 2000);
        }).catch(function () {});
    }

    // ─── URL ID extraction ───────────────────────────────────────────────────

    function getGradientId() {
        // Fallback to query param first (?id=... or ?slug=...)
        var params = new URLSearchParams(window.location.search);
        var qId = params.get('id') || params.get('slug');
        if (qId) return decodeURIComponent(qId).trim();

        // Match /gradient/{id}/ or /ColorMagic/gradient/{id}/
        var match = window.location.pathname.match(/\/gradient\/([^\/\?]+)/i);
        if (match) return decodeURIComponent(match[1]).trim();

        return '';
    }

    var colorDictCache = null;
    function loadColorDict() {
        if (colorDictCache) return Promise.resolve(colorDictCache);
        var t = window.CM_CACHE_KEY || Date.now();
        return fetch('/api/color-names.json?t=' + t)
            .then(function (r) { return r.json(); })
            .then(function (dict) {
                colorDictCache = dict;
                return dict;
            })
            .catch(function () { return null; });
    }

    function findColorName(hex, dict) {
        if (!hex) return '';
        var clean = hex.replace('#', '').toUpperCase();
        if (dict && dict[clean]) {
            var entry = dict[clean];
            return typeof entry === 'object' ? (entry.name || clean) : String(entry);
        }
        if (!dict) return hex;
        var target = hexToRgb(clean);
        var minD = Infinity;
        var bestName = hex;
        for (var k in dict) {
            var rgb = hexToRgb(k);
            var d = (rgb.r - target.r) * (rgb.r - target.r) + (rgb.g - target.g) * (rgb.g - target.g) + (rgb.b - target.b) * (rgb.b - target.b);
            if (d < minD) {
                minD = d;
                var e = dict[k];
                bestName = typeof e === 'object' ? (e.name || k) : String(e);
                if (d === 0) break;
            }
        }
        return bestName;
    }

    function showCopyFeedback(msg) {
        var fb = document.getElementById('copyFeedback');
        if (!fb) return;
        fb.textContent = msg || 'Copied to clipboard';
        fb.classList.remove('opacity-0', '-translate-y-1');
        fb.classList.add('opacity-100', 'translate-y-0');
        clearTimeout(fb._timer);
        fb._timer = setTimeout(function () {
            fb.classList.remove('opacity-100', 'translate-y-0');
            fb.classList.add('opacity-0', '-translate-y-1');
        }, 2000);
    }

    // ─── Render functions ─────────────────────────────────────────────────────

    function renderGradient(g) {
        var detail = document.getElementById('gradientDetail');
        var error  = document.getElementById('gradientError');
        var skeleton = document.getElementById('gradientSkeleton');
        if (!detail || !error) return;

        if (skeleton) skeleton.classList.add('hidden');
        detail.classList.remove('hidden');

        // ID text
        var idText = document.getElementById('gradientIdText');
        if (idText) idText.textContent = 'ID: ' + g.id;

        // Name & meta
        var nameEl = document.getElementById('gradientName');
        if (nameEl) nameEl.textContent = g.name;

        var breadcrumbEl = document.getElementById('gradientBreadcrumb');
        if (breadcrumbEl) breadcrumbEl.textContent = g.name;

        var subheadEl = document.getElementById('gradientSubheading');
        if (subheadEl) {
            subheadEl.textContent = (g.style || 'Modern') + ' · ' + g.type.charAt(0).toUpperCase() + g.type.slice(1) + ' Gradient';
        }

        var descEl = document.getElementById('gradientDescription');
        if (descEl) {
            var stopCount = Array.isArray(g.colors) ? g.colors.length : 2;
            descEl.textContent = 'CSS ' + g.type + ' gradient blending ' + stopCount + ' curated colors with copy-ready code and visual stops.';
        }

        var metaEl = document.getElementById('gradientMeta');
        if (metaEl) {
            metaEl.textContent = 'Gradient ID: ' + g.id + ' · ' + g.style;
        }

        // Type chip
        var typeEl = document.getElementById('gradientType');
        if (typeEl && g.type) {
            typeEl.textContent = g.type.charAt(0).toUpperCase() + g.type.slice(1);
        }

        // Color count
        var countEl = document.getElementById('gradientColorCount');
        if (countEl && g.colors) {
            countEl.textContent = g.colors.length;
        }

        // Angle or shape
        var angleShapeLabel = document.getElementById('angleShapeLabel');
        var angleShapeValue = document.getElementById('gradientAngleShape');
        if (angleShapeLabel && angleShapeValue) {
            if (g.type === 'linear' && g.angle !== undefined) {
                angleShapeLabel.textContent = 'Angle';
                angleShapeValue.textContent = g.angle + '°';
            } else if (g.shape) {
                angleShapeLabel.textContent = 'Shape';
                angleShapeValue.textContent = g.shape.charAt(0).toUpperCase() + g.shape.slice(1);
            } else {
                angleShapeLabel.textContent = 'Style';
                angleShapeValue.textContent = g.type.charAt(0).toUpperCase() + g.type.slice(1);
            }
        }

        // Hero preview background
        var hero = document.getElementById('heroGradientPreview');
        if (hero) hero.style.background = g.css;

        // Contrast calculation for hero text overlay
        var totalLum = 0;
        g.colors.forEach(function (hex) {
            totalLum += getLuminance(hex);
        });
        var avgLum = totalLum / Math.max(g.colors.length, 1);
        var textColor = bestContrastText(avgLum);
        var heroOverlay = document.getElementById('heroOverlayText');
        if (heroOverlay) {
            heroOverlay.style.color = textColor;
            if (textColor === '#000000') {
                heroOverlay.style.textShadow = '0 1px 3px rgba(255,255,255,0.75)';
            } else {
                heroOverlay.style.textShadow = '0 2px 10px rgba(0,0,0,0.55)';
            }
        }

        // Write Gradient Name on the gradient (matches color page style)
        var heroNameEl = document.getElementById('heroGradientName');
        if (heroNameEl) {
            heroNameEl.textContent = g.name;
        }

        // Small text with color names on the gradient
        function renderHeroColorStops(names) {
            var heroColorsEl = document.getElementById('heroGradientColors');
            if (!heroColorsEl) return;
            heroColorsEl.innerHTML = '';
            g.colors.forEach(function (hex, idx) {
                var name = (names && names[idx]) ? names[idx] : hex;
                var item = document.createElement('span');
                item.className = 'inline-flex items-center gap-1.5';
                item.innerHTML =
                    '<span class="font-bold">' + name + '</span>'
                    + (name !== hex ? '<span class="font-mono text-xs opacity-85 ml-0.5">(' + hex + ')</span>' : '');
                heroColorsEl.appendChild(item);
                if (idx < g.colors.length - 1) {
                    var arrow = document.createElement('span');
                    arrow.className = 'opacity-60 text-xs mx-0.5';
                    arrow.innerHTML = '\u2192';
                    heroColorsEl.appendChild(arrow);
                }
            });
        }
        renderHeroColorStops(g.colorNames || null);

        // Color swatches breakdown (1-click copy chips with toast feedback)
        function renderColorList(names) {
            var colorList = document.getElementById('gradientColorList');
            if (!colorList) return;
            colorList.innerHTML = '';
            g.colors.forEach(function (hex, idx) {
                var rgb = hexToRgb(hex);
                var name = (names && names[idx]) ? names[idx] : '';
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'copy-swatch-chip group flex items-center gap-2.5 bg-slate-50 hover:bg-white dark:bg-slate-800/60 dark:hover:bg-slate-800 rounded-xl px-3 py-2.5 border border-slate-200 hover:border-primary/50 dark:border-slate-700/60 dark:hover:border-primary/50 transition-all shadow-sm hover:shadow text-left min-w-0';
                btn.title = 'Click to copy ' + hex;
                btn.innerHTML =
                    '<span class="w-6 h-6 rounded-lg shrink-0 shadow-sm border border-black/10" style="background:' + hex + '"></span>'
                    + '<div class="min-w-0 flex-1">'
                    +   '<div class="flex items-center gap-1.5">'
                    +     '<span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-100">' + hex + '</span>'
                    +     (name && name !== hex ? '<span class="text-[11px] text-slate-400 truncate font-medium">' + name + '</span>' : '')
                    +   '</div>'
                    +   '<span class="text-[10px] text-slate-400 font-mono">RGB(' + rgb.r + ',' + rgb.g + ',' + rgb.b + ')</span>'
                    + '</div>'
                    + '<i class="bi bi-clipboard text-slate-400 group-hover:text-primary text-xs transition-colors shrink-0"></i>';
                btn.addEventListener('click', function () {
                    navigator.clipboard.writeText(hex).then(function () {
                        showCopyFeedback('Copied ' + hex + '!');
                        btn.classList.add('ring-2', 'ring-emerald-500');
                        setTimeout(function () { btn.classList.remove('ring-2', 'ring-emerald-500'); }, 1200);
                    });
                });
                colorList.appendChild(btn);
            });
        }
        renderColorList(g.colorNames || null);

        // Async resolve color names to populate gradient overlay and swatches
        loadColorDict().then(function (dict) {
            if (!dict) return;
            window.ColorMagic = window.ColorMagic || {};
            window.ColorMagic.colorDict = dict;
            window.ColorMagic.findColorName = findColorName;
            var names = g.colors.map(function (hex) {
                return findColorName(hex, dict);
            });
            g.colorNames = names;
            renderHeroColorStops(names);
            renderColorList(names);
        });

        // Copy CSS (hero click)
        if (hero) {
            hero.addEventListener('click', function () {
                copyToClipboard(g.css, hero, null);
                var overlay = hero.querySelector('.group-hover\\:opacity-100 span');
                if (overlay) {
                    overlay.innerHTML = '<i class="bi bi-check-circle-fill"></i> Copied!';
                    setTimeout(function () {
                        overlay.innerHTML = '<i class="bi bi-clipboard"></i> Click to copy CSS';
                    }, 2000);
                }
            });
        }

        // --- Export Format Data ---
        var slugName = (g.name || 'gradient').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

        var jsonFormat = JSON.stringify({
            name: g.name,
            type: g.type || 'linear',
            style: g.style || 'Modern',
            angle: g.angle || (g.type === 'linear' ? '135deg' : null),
            colors: g.colors,
            css: g.css
        }, null, 2);

        var cssCodeFormat = '/* ' + g.name + ' */\n'
            + 'background: ' + (g.colors[0] || '#000000') + ';\n'
            + 'background: ' + g.css + ';';

        var cssVarsFormat = ':root {\n'
            + '  --gradient-name: "' + g.name + '";\n'
            + '  --gradient-css: ' + g.css + ';\n'
            + g.colors.map(function (c, i) { return '  --gradient-stop-' + (i + 1) + ': ' + c + ';'; }).join('\n')
            + '\n}';

        var scssFormat = '$gradient-' + slugName + ': ' + g.css + ';\n\n'
            + '@mixin ' + slugName + '-gradient {\n'
            + '  background: ' + (g.colors[0] || '#000000') + ';\n'
            + '  background: $gradient-' + slugName + ';\n'
            + '}';

        var tailwindFormat = 'backgroundImage: {\n'
            + "  '" + slugName + "': '" + g.css + "',\n"
            + '}';

        var hexArrayFormat = '[\n  ' + g.colors.map(function (c) { return "'" + c + "'"; }).join(',\n  ') + '\n]';

        var svgStops = g.colors.map(function (c, i) {
            var offset = g.colors.length > 1 ? Math.round((i / (g.colors.length - 1)) * 100) : 0;
            return '    <stop offset="' + offset + '%" stop-color="' + c + '" />';
        }).join('\n');
        var svgFormat = (g.type === 'radial')
            ? '<svg width="0" height="0">\n  <defs>\n    <radialGradient id="' + slugName + '">\n' + svgStops + '\n    </radialGradient>\n  </defs>\n</svg>'
            : '<svg width="0" height="0">\n  <defs>\n    <linearGradient id="' + slugName + '" x1="0%" y1="0%" x2="100%" y2="100%">\n' + svgStops + '\n    </linearGradient>\n  </defs>\n</svg>';

        var androidFormat = '<?xml version="1.0" encoding="utf-8"?>\n'
            + '<shape xmlns:android="http://schemas.android.com/apk/res/android">\n'
            + '    <gradient\n'
            + '        android:type="' + (g.type === 'radial' ? 'radial' : 'linear') + '"\n'
            + '        android:startColor="' + (g.colors[0] || '#000000') + '"\n'
            + (g.colors.length > 2 ? '        android:centerColor="' + g.colors[Math.floor(g.colors.length / 2)] + '"\n' : '')
            + '        android:endColor="' + (g.colors[g.colors.length - 1] || '#ffffff') + '" />\n'
            + '</shape>';

        var swiftColors = g.colors.map(function (c) { return 'Color(hex: "' + c + '")'; }).join(', ');
        var swiftFormat = 'LinearGradient(\n'
            + '    gradient: Gradient(colors: [' + swiftColors + ']),\n'
            + '    startPoint: .topLeading,\n'
            + '    endPoint: .bottomTrailing\n'
            + ')';

        // Tabbed Export Data & Switcher
        var exportFormats = {
            json: {
                desc: 'Structured JSON format for APIs, AI prompts, and data exchange',
                code: jsonFormat
            },
            css: {
                desc: 'CSS background declarations with fallback color',
                code: cssCodeFormat
            },
            cssVars: {
                desc: 'CSS variables for stylesheets with individual color stops',
                code: cssVarsFormat
            },
            tailwind: {
                desc: 'Extend backgroundImage in tailwind.config.js',
                code: tailwindFormat
            },
            scss: {
                desc: 'Sass/SCSS gradient variable and reusable mixin',
                code: scssFormat
            },
            hex: {
                desc: 'Array of hex color stops for JavaScript or canvas',
                code: hexArrayFormat
            },
            svg: {
                desc: 'Vector SVG gradient definition with color stops',
                code: svgFormat
            },
            android: {
                desc: 'Android shape drawable XML gradient',
                code: androidFormat
            },
            swift: {
                desc: 'SwiftUI LinearGradient declaration for iOS/macOS',
                code: swiftFormat
            }
        };

        var activeTab = 'json';
        var codePre = document.getElementById('gradientExportActiveCode');
        var descEl = document.getElementById('gradientExportDescription');
        var copyBtn = document.getElementById('copyGradientActiveExportBtn');
        var tabBtns = document.querySelectorAll('#gradientExportTabs .export-tab-btn');

        function updateExportTab(key) {
            if (!exportFormats[key]) return;
            activeTab = key;
            if (codePre) codePre.textContent = exportFormats[key].code;
            if (descEl) descEl.textContent = exportFormats[key].desc;

            tabBtns.forEach(function (btn) {
                var isActive = btn.dataset.tab === key;
                if (isActive) {
                    btn.className = 'export-tab-btn px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap bg-primary text-white shadow-sm flex items-center gap-1.5';
                } else {
                    btn.className = 'export-tab-btn px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/80 flex items-center gap-1.5';
                }
            });
        }

        // Initialize with JSON
        updateExportTab('json');

        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                updateExportTab(btn.dataset.tab);
            });
        });

        // Copy button copies active code
        if (copyBtn) {
            var origCopyHTML = copyBtn.innerHTML;
            copyBtn.addEventListener('click', function () {
                var activeData = exportFormats[activeTab] ? exportFormats[activeTab].code : '';
                copyToClipboard(activeData, copyBtn, origCopyHTML);
            });
        }

        // Favorite button
        var favBtn = document.getElementById('favGradientBtn');
        if (favBtn) {
            function updateFavBtn() {
                var isFav = window.ColorMagic.GradientFavorites && window.ColorMagic.GradientFavorites.isFavorite(g.id);
                var icon = favBtn.querySelector('i');
                var span = favBtn.querySelector('span');
                if (icon) icon.className = 'bi ' + (isFav ? 'bi-heart-fill text-red-500' : 'bi-heart');
                if (span) span.textContent = isFav ? 'Favorited' : 'Favorite';
                favBtn.classList.toggle('text-red-500', isFav);
            }
            updateFavBtn();
            favBtn.addEventListener('click', function () {
                if (window.ColorMagic.GradientFavorites) {
                    window.ColorMagic.GradientFavorites.toggleFavorite(g.id);
                    var isFav = window.ColorMagic.GradientFavorites.isFavorite(g.id);
                    if (window.ColorMagic.animateFavorite) {
                        window.ColorMagic.animateFavorite(favBtn, isFav);
                    } else {
                        updateFavBtn();
                    }
                }
            });
        }

        // Download PNG button
        var downloadPngBtn = document.getElementById('downloadGradientPngBtn');
        if (downloadPngBtn && window.ColorMagic && window.ColorMagic.exportGradientImage) {
            downloadPngBtn.addEventListener('click', function () {
                var triggerExport = function () {
                    if (window.ColorMagic.animateDownload) {
                        window.ColorMagic.animateDownload(downloadPngBtn, function () {
                            window.ColorMagic.exportGradientImage(g);
                        });
                    } else {
                        window.ColorMagic.exportGradientImage(g);
                    }
                };

                if (!g.colorNames || g.colorNames.length === 0) {
                    loadColorDict().then(function (dict) {
                        if (dict) {
                            window.ColorMagic = window.ColorMagic || {};
                            window.ColorMagic.colorDict = dict;
                            window.ColorMagic.findColorName = findColorName;
                            g.colorNames = g.colors.map(function (hex) {
                                return findColorName(hex, dict);
                            });
                        }
                        triggerExport();
                    }).catch(triggerExport);
                } else {
                    triggerExport();
                }
            });
        }

        // Update page title
        document.title = g.name + ' Gradient | Color Magic';
    }

    function renderRelatedColors(g) {
        var grid = document.getElementById('relatedColorsGrid');
        if (!grid) return;

        var colorRoute = (document.querySelector('base') ? '' : '/') + 'color/';
        var seen = {};
        var relatedColors = [];

        g.colors.forEach(function (hex) {
            var hsl = hexToHsl(hex);

            // Complementary (180° rotation)
            var compH = (hsl.h + 180) % 360;
            var compHex = hslToHex(compH, hsl.s, hsl.l);
            if (!seen[compHex]) { seen[compHex] = true; relatedColors.push({ hex: compHex, label: 'Complementary' }); }

            // Analogous (+30°, -30°)
            var ana1H = (hsl.h + 30) % 360;
            var ana1Hex = hslToHex(ana1H, hsl.s, hsl.l);
            if (!seen[ana1Hex]) { seen[ana1Hex] = true; relatedColors.push({ hex: ana1Hex, label: 'Analogous' }); }

            var ana2H = (hsl.h + 330) % 360;
            var ana2Hex = hslToHex(ana2H, hsl.s, hsl.l);
            if (!seen[ana2Hex]) { seen[ana2Hex] = true; relatedColors.push({ hex: ana2Hex, label: 'Analogous' }); }

            // Triadic (+120°, +240°)
            var tri1H = (hsl.h + 120) % 360;
            var tri1Hex = hslToHex(tri1H, hsl.s, hsl.l);
            if (!seen[tri1Hex]) { seen[tri1Hex] = true; relatedColors.push({ hex: tri1Hex, label: 'Triadic' }); }

            var tri2H = (hsl.h + 240) % 360;
            var tri2Hex = hslToHex(tri2H, hsl.s, hsl.l);
            if (!seen[tri2Hex]) { seen[tri2Hex] = true; relatedColors.push({ hex: tri2Hex, label: 'Triadic' }); }
        });

        relatedColors.slice(0, 12).forEach(function (c) {
            var rgb = hexToRgb(c.hex);
            var card = document.createElement('a');
            card.href = colorRoute + c.hex.replace('#', '') + '/';
            card.className = 'group block rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all';
            card.innerHTML =
                '<div class="h-20 relative" style="background:' + c.hex + '">'
                + '<div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">'
                + '<span class="px-2 py-1 bg-white/90 dark:bg-slate-900/90 rounded-lg text-[10px] font-bold shadow">' + c.label + '</span>'
                + '</div>'
                + '</div>'
                + '<div class="bg-white dark:bg-slate-900 p-2.5">'
                + '<p class="font-mono text-xs font-bold">' + c.hex + '</p>'
                + '<p class="text-[10px] text-slate-400 mt-0.5">RGB(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ')</p>'
                + '</div>';
            grid.appendChild(card);
        });
    }

    function hslToHex(h, s, l) {
        s /= 100; l /= 100;
        var c = (1 - Math.abs(2 * l - 1)) * s;
        var x = c * (1 - Math.abs((h / 60) % 2 - 1));
        var m = l - c / 2;
        var r, g, b;
        if (h < 60) { r=c; g=x; b=0; }
        else if (h < 120) { r=x; g=c; b=0; }
        else if (h < 180) { r=0; g=c; b=x; }
        else if (h < 240) { r=0; g=x; b=c; }
        else if (h < 300) { r=x; g=0; b=c; }
        else { r=c; g=0; b=x; }
        var toHex = function(v) { var hex = Math.round((v + m) * 255).toString(16); return hex.length === 1 ? '0' + hex : hex; };
        return '#' + toHex(r) + toHex(g) + toHex(b);
    }

    function renderRelatedGradients(current, all) {
        var grid = document.getElementById('relatedGradientsGrid');
        if (!grid) return;

        // Find related: same style first, then same type, exclude current
        var related = all.filter(function (g) {
            return g.id !== current.id && (g.style === current.style || g.type === current.type);
        });

        // Sort: same style first
        related.sort(function (a, b) {
            var aStyle = a.style === current.style ? 0 : 1;
            var bStyle = b.style === current.style ? 0 : 1;
            return aStyle - bStyle;
        });

        related = related.slice(0, 6);

        if (related.length === 0) {
            grid.innerHTML = '<p class="text-sm text-slate-400 col-span-full">No related gradients found.</p>';
            return;
        }

        related.forEach(function (g) {
            if (window.ColorMagic && window.ColorMagic.createGradientCard) {
                grid.appendChild(window.ColorMagic.createGradientCard(g));
            }
        });
    }

    function colorDistSq(a, b) {
        var ar = parseInt(a.substring(0, 2), 16), ag = parseInt(a.substring(2, 4), 16), ab = parseInt(a.substring(4, 6), 16);
        var br = parseInt(b.substring(0, 2), 16), bg = parseInt(b.substring(2, 4), 16), bb = parseInt(b.substring(4, 6), 16);
        var dr = ar - br, dg = ag - bg, db = ab - bb;
        return dr * dr + dg * dg + db * db;
    }

    function renderRelatedPalettes(gradient) {
        var grid = document.getElementById('relatedPalettesGrid');
        if (!grid || !window.ColorMagic || !window.ColorMagic.createPaletteCard) return;

        var gradientHexes = gradient.colors.map(function (c) { return c.replace('#', '').toLowerCase(); });

        var palPromise = (window.ColorMagic && window.ColorMagic.api)
            ? window.ColorMagic.api.getPalettes({ limit: 2000 })
            : fetch('/api/palettes.json').then(function(r){ return r.json(); }).then(function(d){ return { data: d }; });

        palPromise
            .then(function (res) {
                var palettes = (res && res.data) ? res.data : (Array.isArray(res) ? res : []);
                var scored = [];
                palettes.forEach(function (p) {
                    if (!Array.isArray(p.colors)) return;
                    var matchCount = 0;
                    var totalDist = 0;

                    gradientHexes.forEach(function (gh) {
                        var minD = Infinity;
                        p.colors.forEach(function (pc) {
                            var ph = pc.replace('#', '').toLowerCase();
                            if (gh === ph) { matchCount++; minD = 0; }
                            else {
                                var d = colorDistSq(gh, ph);
                                if (d < minD) minD = d;
                            }
                        });
                        totalDist += minD;
                    });

                    if (matchCount > 0 || totalDist / gradientHexes.length < 50000) {
                        scored.push({ palette: p, score: matchCount * 100000 - totalDist });
                    }
                });

                scored.sort(function (a, b) { return b.score - a.score; });
                var top = scored.slice(0, 6);

                if (top.length === 0) {
                    // Fallback: just pick the 6 closest palettes regardless of threshold
                    var allScored = [];
                    palettes.forEach(function (p) {
                        if (!Array.isArray(p.colors)) return;
                        var td = 0;
                        gradientHexes.forEach(function (gh) {
                            var minD = Infinity;
                            p.colors.forEach(function (pc) {
                                var ph = pc.replace('#', '').toLowerCase();
                                var d = colorDistSq(gh, ph);
                                if (d < minD) minD = d;
                            });
                            td += minD;
                        });
                        allScored.push({ palette: p, score: -td });
                    });
                    allScored.sort(function (a, b) { return b.score - a.score; });
                    top = allScored.slice(0, 6);
                }

                window.ColorMagic.markDuplicateSlugs(top.map(function (s) { return s.palette; }));
                var fragment = document.createDocumentFragment();
                top.forEach(function (s) {
                    fragment.appendChild(window.ColorMagic.createPaletteCard(s.palette));
                });
                grid.appendChild(fragment);

                // Delegated handlers for palette cards in this grid
                grid.addEventListener('click', function (e) {
                    var copyBtn = e.target.closest('.copy-palette-btn');
                    if (copyBtn) {
                        var colors = copyBtn.dataset.colors;
                        var icon = copyBtn.querySelector('i');
                        var origClass = icon ? icon.className : '';
                        navigator.clipboard.writeText(colors).then(function () {
                            if (icon) icon.className = 'bi bi-check-circle-fill text-xl';
                            copyBtn.classList.add('text-green-500');
                            setTimeout(function () {
                                if (icon) icon.className = origClass;
                                copyBtn.classList.remove('text-green-500');
                            }, 2000);
                        });
                        return;
                    }
                    var swatchBtn = e.target.closest('.swatch-copy-hex');
                    if (swatchBtn) {
                        var hex = swatchBtn.dataset.hex;
                        var swIcon = swatchBtn.querySelector('i');
                        var swOrig = swatchBtn.innerHTML;
                        navigator.clipboard.writeText(hex).then(function () {
                            if (swIcon) swIcon.className = 'bi bi-check-circle-fill text-[11px]';
                            swatchBtn.classList.add('text-green-600');
                            setTimeout(function () { swatchBtn.innerHTML = swOrig; swatchBtn.classList.remove('text-green-600'); }, 1500);
                        });
                        return;
                    }
                    var favColorBtn = e.target.closest('.swatch-fav-color');
                    if (favColorBtn && window.ColorMagic.ColorFavorites) {
                        var favHex = favColorBtn.dataset.hex;
                        var added = window.ColorMagic.ColorFavorites.toggleFavorite(favHex);
                        var fIcon = favColorBtn.querySelector('i');
                        if (fIcon) fIcon.className = added ? 'bi bi-heart-fill text-red-500' : 'bi bi-heart';
                        return;
                    }
                    var favPaletteBtn = e.target.closest('.favorite-btn');
                    if (favPaletteBtn && window.ColorMagic.Favorites) {
                        var paletteId = favPaletteBtn.dataset.paletteId;
                        window.ColorMagic.Favorites.toggleFavorite(paletteId);
                        window.ColorMagic.Favorites.updateFavoriteButton(favPaletteBtn, paletteId);
                    }
                });
            })
            .catch(function () {
                grid.innerHTML = '<p class="text-sm text-slate-400 col-span-full">Failed to load palettes.</p>';
            });
    }

    // ─── Init ─────────────────────────────────────────────────────────────────

    var gradientId = getGradientId();
    if (!gradientId) {
        var skel = document.getElementById('gradientSkeleton');
        if (skel) skel.classList.add('hidden');
        var errEl = document.getElementById('gradientError');
        if (errEl) errEl.classList.remove('hidden');
        return;
    }

    function slugify(name) {
        return (name || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    }

    var cacheKey = window.CM_CACHE_KEY || Date.now();
    var gradPromise = (window.ColorMagic && window.ColorMagic.api)
        ? window.ColorMagic.api.getGradients({ limit: 1000 })
        : fetch('/api/gradients.json?t=' + cacheKey).then(function(r){ return r.json(); }).then(function(d){ return { data: d }; });

    gradPromise
        .then(function (res) {
            var data = (res && res.data) ? res.data : (Array.isArray(res) ? res : []);
            var gradient = null;
            var target = gradientId.toLowerCase().trim();

            for (var i = 0; i < data.length; i++) {
                var g = data[i];
                if (!g) continue;
                var gId = (g.id || '').toLowerCase();
                var gSlug = slugify(g.name || '');
                var gIdNorm = gId.replace(/_/g, '-');
                var targetNorm = target.replace(/_/g, '-');

                if (gId === target || gIdNorm === targetNorm || gSlug === target) {
                    gradient = g;
                    break;
                }
            }

            if (!gradient) {
                var skel1 = document.getElementById('gradientSkeleton');
                if (skel1) skel1.classList.add('hidden');
                var err1 = document.getElementById('gradientError');
                if (err1) err1.classList.remove('hidden');
                return;
            }

            try {
                renderGradient(gradient);
            } catch (rErr) {
                console.error("renderGradient error:", rErr);
                var skelFix = document.getElementById('gradientSkeleton');
                if (skelFix) skelFix.classList.add('hidden');
                var detFix = document.getElementById('gradientDetail');
                if (detFix) detFix.classList.remove('hidden');
            }
            try {
                renderRelatedColors(gradient);
            } catch (e) { console.warn("renderRelatedColors failed:", e); }
            try {
                renderRelatedGradients(gradient, data);
            } catch (e) { console.warn("renderRelatedGradients failed:", e); }
            try {
                renderRelatedPalettes(gradient);
            } catch (e) { console.warn("renderRelatedPalettes failed:", e); }
        })
        .catch(function (err) {
            console.error("Gradient load failed:", err);
            var skel2 = document.getElementById('gradientSkeleton');
            if (skel2) skel2.classList.add('hidden');
            var err2 = document.getElementById('gradientError');
            if (err2) err2.classList.remove('hidden');
        });

})();

