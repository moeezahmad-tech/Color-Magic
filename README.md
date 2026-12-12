# Color Magic

**Professional Color Palette Generator & Explorer**

A beautiful, fully-featured open-source web application for designers and developers to explore color palettes, discover CSS gradients, find color names from hex codes, and generate professional color schemes using color theory.

![Color Magic](assets/images/logo.png)

## Live Demo

Visit: [colormagic.techkreative.com](https://colormagic.techkreative.com)

## Features

### Explore Palettes (`/palettes`)
- Browse 1,006 curated and legacy color palettes
- Filter by style: Pastel, Vintage, Neon, Minimalist, Earthy, Eco
- Search palettes by name, theme, or hex code
- Copy entire palettes or individual swatches to clipboard
- Save favorites locally with heart toggle

### CSS Gradients (`/gradients`)
- Browse 616 curated and legacy CSS gradients (linear & radial)
- 10 style categories: Warm, Cool, Purple, Nature, Pink, Dark, Pastel, Neon, Earth, Mono
- Filter by type (Linear / Radial) and style
- Live gradient preview cards with copy-ready CSS output
- Copy individual hex codes from color swatches

### Find Color (`/find-color`)
- Enter any hex code to discover color information
- Get color names from a database of 2,027 named colors with alias support
- View RGB, HSL values, luminance, and contrast information
- Copy hex and RGB values with one click

### Generate Palette (`/generate-palette`)
- Create 5-color palettes from any base color
- Choose from color theory schemes: Mono, Contrast, Triade, Tetrade, Analogic
- Apply variations: Classic, Soft & Muted, Deep & Bold
- All calculations done locally — no API required

### Palette from Image (`/palette-from-image`)
- Upload any photo to extract its dominant color palette
- K-means++ clustering algorithm runs entirely in the browser — images never leave your device
- Adjustable color count (3–12) with a real-time slider
- Copy individual hex codes, open any color detail page, or copy the full palette at once
- Full RGB and HSL values for every extracted color

### Saved Palettes (`/palettes?filter=favorites`)
- Favorites are stored in the browser via `localStorage`
- Access from the home page card or the mobile sidebar

### Color Detail Pages
- **Hex route** (`/color/{hex}`) — e.g. `/color/FF5733` — shows full color info
- **Slug route** (`/color/{name}`) — e.g. `/color/midnight-blue` — named color lookup

### Palette Detail Page (`/palette/{slug}`)
- Full palette view with contrast checks, brightness chart, and export formats
- Export as HEX array, JSON, SCSS variables, or Tailwind config

## Page Routes

All pages use **clean, extensionless URLs** enforced by `.htaccess`.

| URL | PHP File | Description |
|-----|----------|-------------|
| `/` | `index.php` | Home page — hero section + 6-card feature grid |
| `/palettes` | `palettes.php` | Explore & search all palettes |
| `/palettes?filter=favorites` | `palettes.php` | Saved favorites view |
| `/gradients` | `gradients.php` | Browse CSS gradients |
| `/find-color` | `find-color.php` | Hex-to-name color lookup |
| `/generate-palette` | `generate-palette.php` | Color theory palette generator |
| `/palette-from-image` | `palette-from-image.php` | Extract palette from uploaded image |
| `/favorites` | `favorites.php` | Saved colors, palettes & gradients |
| `/hex-to-color-name` | `hex-to-color-name.php` | Hex-to-color-name lookup tool |
| `/hex-to-rgb` | `hex-to-rgb.php` | Hex-to-RGB converter |
| `/what-color-is` | `what-color-is.php` | Color identification tool |
| `/dark-color-finder` | `dark-color-finder.php` | Find dark shades of a color |
| `/brand-color-lookup` | `brand-color-lookup.php` | Brand color reference |
| `/color/{hex}` | `color.php?hex=` | Dynamic color detail (hex) |
| `/color/{slug}` | `color.php?slug=` | Dynamic color detail (name) |
| `/palette/{slug}` | `palette.php?slug=` | Palette detail page |
| `/colors/{hex}.webp` | `colorImage.php?hex=` | Color preview image (OG/SEO) |
| `/open-source` | `open-source.php` | GitHub & contributor info |

## Clean URL Routing (`.htaccess`)

The `.htaccess` file handles all URL rewriting with the following rule chain:

1. **Strip `index.php` / `index.html`** — `/index.php` redirects to `/`
2. **Strip extensions** — `/palettes.php` or `/page.html` redirects to `/palettes` or `/page`
3. **Custom dynamic routes** — `/color/FF5733` → `color.php?hex=FF5733`, `/palette/sunset` → `palette.php?slug=sunset`
4. **Generic extensionless resolution** — `/gradients` internally resolves to `gradients.php` if the file exists

All redirects use `THE_REQUEST` guards to prevent redirect loops from internal rewrites. Local and production hosts are handled with separate rules (local prepends `/ColorMagic/`).

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Frontend** | HTML5, CSS3, JavaScript (ES5-compatible IIFE modules) |
| **Backend** | PHP (page rendering, JSON serving, dynamic routes) |
| **Styling** | Tailwind CSS (CDN) + custom `main.css` |
| **Icons** | Bootstrap Icons 1.11 |
| **Fonts** | Inter (Google Fonts — Variable, 14–32pt, 100–900 weight) |
| **Deployment** | GitHub Actions → FTP via `main.yml` workflow |
| **SEO** | XML sitemap index + sub-sitemaps, `robots.txt`, OG meta tags |
| **PWA** | `manifest.json` with standalone display mode |

## Project Structure

```
ColorMagic/
├── .github/
│   └── workflows/
│       ├── main.yml                    ← CI/CD: deploy to FTP
│       └── test.yml                    ← CI: automated tests
│
├── .htaccess                           ← URL rewriting & clean routes
├── robots.txt                          ← Search engine crawl rules
├── sitemap.xml                         ← Sitemap index (points to sub-sitemaps)
├── manifest.json                       ← PWA manifest
├── BingSiteAuth.xml                    ← Bing verification
├── yandex_13ee0143663b95c8.html       ← Yandex verification
├── LICENSE                             ← MIT License
│
├── index.php                           ← Home page
├── palettes.php                        ← Explore palettes page
├── gradients.php                       ← CSS gradients browser
├── find-color.php                      ← Hex-to-name color finder
├── generate-palette.php                ← Color theory palette generator
├── palette-from-image.php                ← Image-to-palette extractor
├── favorites.php                         ← Saved favorites page
├── open-source.php                       ← GitHub & contributors
│
├── color.php                           ← Dynamic color detail (hex & slug)
├── palette.php                         ← Palette detail page (slug)
├── colorImage.php                      ← Color preview image generator (OG/SEO)
├── paletteImage.php                    ← Palette preview image (OG/SEO)
│
├── components/                         ← Shared PHP partials
│   ├── navbar.php                      ← Sticky header + Tools dropdown
│   └── footer.php                      ← Site footer
│
├── assets/
│   ├── css/
│   │   ├── main.css                    ← Global styles, dark-mode, glow effects
│   │   └── style.css                   ← Legacy / additional styles
│   ├── js/
│   │   ├── app.js                      ← Global app init
│   │   ├── tailwind-config.js          ← Tailwind theme & color tokens
│   │   ├── utils.js                    ← Shared helpers (hex/RGB conversion, etc.)
│   │   ├── explore-palettes.js         ← Palettes page controller
│   │   ├── gradients-page.js           ← Gradients page controller
│   │   ├── find-color-page.js          ← Find Color page logic
│   │   ├── generate-palette.js         ← Color theory math engine
│   │   ├── generate-palette-page.js    ← Generate Palette page controller
│   │   ├── palette-from-image.js         ← Image palette extraction engine
│   │   ├── favorites-page.js            ← Favorites page controller
│   │   ├── palette-page.js             ← Palette detail page controller
│   │   ├── components/
│   │   │   └── palette-card.js         ← Reusable palette card component
│   │   └── services/
│   │       └── favorites.js            ← localStorage favorites service
│   ├── images/
│   │   ├── logo.png
│   │   └── TopContributers/
│   │       └── MoeezAhmad.webp
│   └── Inter/                          ← Self-hosted Inter font files
│       ├── Inter-VariableFont_opsz,wght.ttf
│       ├── Inter-Italic-VariableFont_opsz,wght.ttf
│       └── static/                     ← Individual weight .ttf files
│
├── data/                               ← Authoritative JSON Datasets (Embedded & Cached)
│   ├── color-names.json                ← 2,027 named colors
│   ├── gradients.json                  ← 616 tiered CSS gradients
│   └── palettes.json                   ← 1,006 tiered palettes
│
└── sitemaps/                           ← Sub-sitemaps for SEO
    ├── pages.xml                       ← Static page URLs
    ├── palettes.xml                    ← All palette detail URLs
    └── colors.xml                      ← All color detail URLs
```

## Data Formats

Static datasets reside directly in the `data/` directory and are cached in-memory and by browsers for maximum speed.

### `data/palettes.json`

Array of palette objects:

```json
[
  {
    "id": "curated_palette_1",
    "style": "Pastel",
    "name": "Sage Wedding",
    "colors": ["#2F3E2E", "#95A88A", "#B7C9AD", "#E3B7A7", "#F7F3E9"],
    "featured": true,
    "source": "curated-2026",
    "quality": 1
  }
]
```

### `data/gradients.json`

Array of gradient objects. Linear gradients include an `angle`, radial gradients include a `shape`:

```json
[
  {
    "id": "cg_301",
    "name": "Marigold Afterglow",
    "style": "Sunset",
    "type": "linear",
    "colors": ["#ED9E73", "#E84F6A", "#E32BAC"],
    "css": "linear-gradient(135deg, #ED9E73, #E84F6A, #E32BAC)",
    "angle": 135,
    "featured": true,
    "source": "curated-2026",
    "quality": 1
  },
  {
    "id": "gradient_4",
    "name": "Tropical Dusk",
    "style": "Warm",
    "type": "radial",
    "colors": ["#FF5F6D", "#FFC371"],
    "css": "radial-gradient(circle, #FF5F6D, #FFC371)",
    "shape": "circle",
    "featured": false,
    "source": "legacy",
    "quality": 2
  }
]
```

To regenerate `gradients.json`, run the Python script:

```bash
python generate_gradients.py
```

### `data/color-names.json`

Object keyed by 6-digit lowercase hex (no `#`). Each entry has a name and optional aliases:

```json
{
  "ff5733": {
    "hex": "ff5733",
    "name": "Cinnabar",
    "aliases": ["orange-red"],
    "slug": "cinnabar",
    "featured": true,
    "source": "curated-2026",
    "quality": 1
  }
}
```

## Getting Started

### Prerequisites

- A local PHP server (e.g. `php -S localhost:8000`, XAMPP, or Laravel Valet)
- Clone the repository into a `ColorMagic` subfolder for local `.htaccess` paths to resolve correctly

### Run Locally

```bash
git clone https://github.com/moeezahmad-tech/Color-Magic.git
cd Color-Magic
php -S localhost:8080 router.php
```

Then visit `http://localhost:8080/` in your browser. All clean routes (e.g. `/palettes`, `/color/3498db/`, `/colors/3498db.webp`) and local datasets are automatically routed.

## SEO & Search Engines

- **Sitemap index**: `/sitemap.xml` points to sub-sitemaps for pages, colors, and palettes
- **robots.txt**: Allows all crawlers, references sitemap
- **OG meta tags**: Every page includes Open Graph tags for social sharing
- **Color images**: `/colors/{hex}.webp` serves generated preview images for social cards
- **Bing**: `BingSiteAuth.xml` for verification
- **Yandex**: `yandex_13ee0143663b95c8.html` for verification

## Connect & Social Media

- **Instagram:** [@colormagic.techkreative](https://www.instagram.com/colormagic.techkreative/)
- **Pinterest:** [Color Magic on Pinterest](https://www.pinterest.com/colormagic_techkreative/)
- **GitHub:** [moeezahmad-tech/Color-Magic](https://github.com/moeezahmad-tech/Color-Magic)

## Contributing

Contributions are welcome! Feel free to open issues or submit pull requests.

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/my-feature`)
3. Commit your changes (`git commit -m 'Add my feature'`)
4. Push to the branch (`git push origin feature/my-feature`)
5. Open a Pull Request

---

 Powered by  [TechKreative](https://techkreative.com)
