# Color Magic - Cloudflare Settings

Last verified live: Friday 11 December 2026, about 9:11pm PKT, through the connected Cloudflare account (read-only check, nothing was changed).
Source: Cloudflare API for zone `techkreative.com`, plus live header checks on colormagic.techkreative.com.
This file is a snapshot for future sessions. Re-check live before changing anything, settings may have moved since the date above.
No passwords, API tokens or origin IP addresses are stored in this file, and none should be added.

## Zone

- Site: Color Magic, https://colormagic.techkreative.com/
- Cloudflare zone: `techkreative.com` (Color Magic is a subdomain of this zone, there is no separate colormagic zone)
- Zone ID: `961f8ddb51678ec0ebe235c7c79ab7dc`
- Account ID: `cdcef39895c53f0bb250e64635f05261`
- Plan: Free Website
- Status: active, not paused, full setup, development mode off
- Nameservers: `jermaine.ns.cloudflare.com`, `zita.ns.cloudflare.com`
- Original nameservers before Cloudflare: StackDNS (`ns1` to `ns4.stackdns.com`)
- Registrar: Hostinger Operations, UAB

## DNS for Color Magic

- `colormagic.techkreative.com`: A record, proxied through Cloudflare (orange cloud), TTL auto. Origin address is deliberately not recorded here.
- `colormagic-api.techkreative.com`: no DNS record found in the zone on 11 Dec 2026, even though an old page rule for it still exists (see Page Rules below). Do not assume that hostname resolves.
- Muse has Cloudflare connector access and can read zone settings, rules and DNS, and can purge cache. Cache purges need Moeez's go-ahead for the specific URL. The 6 Dec 2026 purge of `/color/004080/` was approved for that URL only, it is not blanket permission for future purges.

## Zone settings that matter for Color Magic

These are zone-wide for techkreative.com, so they also affect the main site and other subdomains. Do not change them for Color Magic alone without checking the impact on the rest of the zone.

- SSL/TLS mode: **Flexible**, certificate active. Cloudflare talks to the origin over HTTP. This is a known weakness, Full (Strict) would be better, but only change it once the origin has a valid certificate, or the site will break.
- Always Use HTTPS: on
- Automatic HTTPS Rewrites: on
- Minimum TLS version: 1.0 (tls_1_2_only off), TLS 1.3 on (zrt), 0-RTT on
- HSTS (security_header): off, max-age 0, no preload, no nosniff
- Security level: medium
- Browser Integrity Check (browser_check): on
- WAF (legacy zone setting): off. The Cloudflare Managed Free Ruleset is still present, see Rules below.
- Challenge TTL: 1800 seconds (30 minutes)
- Cache level: aggressive
- Browser Cache TTL (zone default): 0, meaning respect origin headers. Cache rules below override this for Color Magic detail pages.
- Edge Cache TTL (zone default): 7200 seconds (2 hours)
- Development mode: off
- Always Online: off
- Brotli: on, HTTP/2 on, HTTP/3 on, IPv6 on, WebSockets on, Early Hints on
- Rocket Loader: off, Auto Minify css/html/js: all off, Polish off, Mirage off, WebP off
- Email Obfuscation: on, Server Side Excludes: on, IP Geolocation: on
- Hotlink Protection: off
- Tiered Caching (Argo): off
- Max upload: 100 MB

## Cache rules (http_request_cache_settings)

Two enabled rules, both scoped to host `colormagic.techkreative.com`:

1. **ColorMagic - Bypass Cache for Home, Auth, Profile, and Admin**
   - Expression: host is colormagic.techkreative.com AND path is `/` OR starts with `/auth`, `/profile`, `/admin` or `/api/`
   - Action: cache = false (bypass)
2. **ColorMagic - Cache Color, Palette, and Gradient Pages**
   - Expression: host is colormagic.techkreative.com AND path starts with `/color/`, `/palette/` or `/gradient/`
   - Action: cache = true, Edge TTL override 2592000 seconds (30 days), Browser TTL override 86400 seconds (1 day)

Practical effect: colour, palette and gradient detail pages are cached at the edge for up to 30 days. After deploying a fix to a detail page, the old version can keep serving from cache until it expires or that exact URL is purged. This already happened twice:
- 30 Nov 2026: plain `/color/00A2FF/` served a stale cached 200 after the lowercase 301 went live. Rechecked 11 Dec 2026, it now returns the redirect to `/color/00a2ff/` with cf-cache-status MISS, so that stale entry is gone.
- 6 Dec 2026: `/color/004080/` served a cached 404 for about 22 hours after the dynamic-page deploy, until that single URL was purged with Moeez's approval, after which it returned 200.

Homepage check 11 Dec 2026: cf-cache-status DYNAMIC, as expected from the bypass rule. `/color/00a2ff/`: cf-cache-status HIT. Poster image `/posters/colors/00a2ff.jpg`: cf-cache-status MISS, cache-control public, max-age 31536000, immutable from origin.

Warning seen 11 Dec 2026: a header check on `/palette/about-me-palette/` returned a redirect to `/verify-human?redirect=...&reason=limit` with cf-cache-status HIT. If a verify-human redirect ever gets cached on a detail URL, visitors and crawlers could keep getting the wall for that URL from cache. After any verify-human fix is deployed, purge and recheck the affected detail URLs, and consider excluding redirects and `/verify-human/` from the 30-day cache rule.

## Firewall and security rules

- One custom firewall rule (http_request_firewall_custom), enabled:
  - **Allow Pinterest and Media Posters**
  - Expression: `(http.request.uri.path contains "/posters/") or (http.user_agent contains "Pinterest")`
  - Action: skip, phases `http_request_firewall_managed`, products bic, securityLevel, waf, zoneLockdown, ruleset current
  - Purpose: Pinterest must be able to fetch poster images and crawl pins without being challenged. Do not remove or narrow this without testing Pinterest fetching afterwards.
- No custom rule blocks `/color/`, lowercase URLs or trailing-slash URLs. Checked 30 Nov 2026 and again 11 Dec 2026.
- Managed rulesets present (Cloudflare defaults, not customised for Color Magic): Cloudflare Normalization Ruleset, Cloudflare Managed Free Ruleset (48 rules), DDoS L7 ruleset, Cloudflare Managed Response Firewall Default.
- Rate limiting ruleset exists but has 0 rules. There is no Cloudflare rate limit configured.
- No redirect ruleset and no transform ruleset were found in the zone on 11 Dec 2026. URL redirects for Color Magic (lowercase, trailing slash, slug redirects) are done by the origin app and .htaccess, not by Cloudflare.

## Page Rules (legacy)

- `colormagic.techkreative.com/*`, priority 1, **disabled**: cache everything, Edge TTL 2678400 (31 days), Browser TTL 86400. This is off, the cache rules above replaced it. Do not re-enable it, it would cache auth, profile and admin pages too.
- `*colormagic-api.techkreative.com/v2/*`, priority 2, active: Edge TTL 2678400. Note there is currently no DNS record for colormagic-api, see DNS above.

## URL structure rule (decided by Moeez, 30 Nov 2026)

- Index and link only lowercase URLs with a trailing slash: `/color/00a2ff/`, `/color/abbey/`, `/palette/about-me-palette/`, `/gradient/wg_1/`.
- Never use an uppercase hex URL for a new link or pin. Uppercase hex 301s to lowercase at origin.
- Valid unknown hexes render a dynamic page, HTTP 200, noindex, follow (since 6 Dec 2026). Invalid hex and unknown palette or gradient slugs return 404. Sitemap stays at the real pages only.

## Verify-human wall (origin app, not Cloudflare)

- Confirmed live 11 Dec 2026: after 5 free page views, pages redirect once to `/verify-human/?redirect=<path>&reason=limit`, with a message about a 1-click check unlocking 30 days of unlimited browsing. No redirect loop.
- No Cloudflare rule found that creates this wall, it is enforced by the Color Magic app or origin server.
- Whether Googlebot is being walled is not verified. Risk: server-side counting by IP or session could wall crawlers and Pinterest visitors past 5 pages, including `/color/00a2ff/` and `/palette/about-me-palette/`, which already show old 403s in Search Console.
- Pending decision from Moeez, 11 Dec 2026: keep the 5-view wall for visitors with crawlers exempt, or remove the wall completely. A ready Antigravity prompt for the crawler-exempt version was given in the ColorMagic chat that day.
- Also seen 11 Dec 2026: homepage returned a plain 403 Access denied once, then loaded after reload. Cause not confirmed, check origin and Cloudflare logs if it repeats.

## Checking and purging, how to do it safely

- For live checks with curl, use a full browser User-Agent. Short or default tool user-agents can get a Cloudflare 403, which does not prove the page is blocked for real visitors or Googlebot. The origin .htaccess also blocks some tool user-agents (noted 30 Nov 2026: Wget, node-fetch, Scrapy, PostmanRuntime).
- Read cf-cache-status before concluding a deploy did not work: HIT with a high Age usually means stale cache, test the same URL with a cache-busting query string to see origin.
- Purge by exact URL only, with Moeez's approval for that URL, through the Cloudflare connector. Do not purge everything. After purging, recheck the plain URL and report the status code and cf-cache-status.
- Do not change zone settings, cache rules, firewall rules, DNS or page rules without Moeez's explicit go-ahead. Zone settings affect techkreative.com and every subdomain, not just Color Magic.
- Known open items that are not Cloudflare settings: `/assets/og-preview.png` returns 404 (og:image falls back to logo-512.png), sitemap.xml has 3 warnings in Search Console, and indexing for `/color/00a2ff/` and `/palette/about-me-palette/` should be requested again after the verify-human fix is deployed.
