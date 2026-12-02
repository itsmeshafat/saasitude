# Brand Identity — SaaSitude

## Logo Mark: Lightning Bolt
- **Symbol**: Bold lightning bolt on lime green rounded square
- **Meaning**: Speed, power, shipping fast — "get your SaaS live in minutes"
- **Config**: `config('public-branding.logo')` → env(`PUBLIC_LOGO`)

## Configuration (fully dynamic)

Set these in `.env` — no code changes needed to update branding:

```bash
APP_NAME=SaaSitude
PUBLIC_LOGO="/images/brand/logo-mark.svg"        # light mode logo
PUBLIC_LOGO_DARK="/images/brand/logo-dark.svg"   # dark mode logo (optional)
PUBLIC_FAVICON="/favicon.svg"
PUBLIC_APPLE_TOUCH_ICON="/apple-touch-icon.png"
PUBLIC_LOGO_HEIGHT="32px"
```

- Set `PUBLIC_LOGO=null` to use text-only fallback
- Set `PUBLIC_LOGO_DARK=null` to use same logo in both modes
- Run `php artisan config:clear` after changing

### Config file
`config/public-branding.php` — mirrors the pattern used by `tyro-dashboard` and `tyro-login`.

## Asset Files

| File | Size | Purpose |
|------|------|---------|
| `public/favicon.svg` | 184 B | Browser tab icon (adaptive colors via CSS media query) |
| `public/favicon-16.png` | 335 B | PNG fallback for legacy browsers |
| `public/favicon-32.png` | 577 B | Standard favicon size |
| `public/apple-touch-icon.png` | 2.8 KB | iOS home screen (180×180) |
| `public/images/brand/logo-mark.svg` | 186 B | Nav header icon only |
| `public/images/brand/logo-dark.svg` | 566 B | Full lockup (bolt + wordmark) on dark bg |
| `public/images/brand/logo-light.svg` | 602 B | Full lockup on light bg |
| `public/images/brand/logo-mark-192.png` | 3 KB | PWA raster variant |
| `public/images/brand/logo-mark-512.png` | 12 KB | PWA raster variant |

## Color System

| Role | Hex | Usage |
|------|-----|-------|
| Lime accent (dark mode) | `#c6fb4b` | Fills, CTAs, highlights |
| Dark lime (light mode) | `#4d7c0f` | Primary button, AA-safe on white |
| Dark fill | `#0a1616` | Text on lime, icon stroke |
| White | `#ffffff` | Text on dark/lime backgrounds |

All colors match the existing [MASTER.md](../design-system/saas-boilerplate/MASTER.md) design tokens.

## Typography

- **Stack**: `Aeonik`, `Segoe UI`, system-ui, sans-serif
- **Weight**: 700 (bold) for wordmark
- **Size**: 24px for full lockup, inherited from parent in nav

## View Integration

Logo rendered in `resources/views/layouts/public.blade.php`:
```blade
@if(config('public-branding.logo'))
    <img src="{{ asset(config('public-branding.logo')) }}" class="logo-light" ...>
    @if(config('public-branding.logo_dark'))
        <img src="{{ asset(config('public-branding.logo_dark')) }}" class="logo-dark" ...>
    @endif
@endif
```

CSS toggle (in `app.css`):
```css
.pub-logo .logo-dark { display: none; }
html.dark .pub-logo .logo-light { display: none; }
html.dark .pub-logo .logo-dark { display: inline-flex; }
```

## SVG Specifications

### Favicon (`favicon.svg`)
```svg
<svg viewBox="0 0 32 32">
  <rect width="32" height="32" rx="8" fill="#c6fb4b"/>
  <path d="M19 3L11 16h5l-2 13 9-14h-5z" fill="#0a1616"/>
</svg>
```
Adaptive: CSS `prefers-color-scheme` swaps fills between light/dark.

### Icon Mark (`logo-mark.svg`)
```svg
<svg viewBox="0 0 48 48">
  <rect width="48" height="48" rx="12" fill="#c6fb4b"/>
  <path d="M28 8L16 26h8l-4 14 12-18h-8z" fill="#0a1616"/>
</svg>
```
48×48 viewBox, 12px corner radius matching design system `--radius`.

## What's NOT included (future work)

- [ ] OG social image (1200×630px) — needs design tool or screenshot of landing page
- [ ] Web manifest (`site.webmanifest`) for PWA installability
- [ ] Social media avatars (400×400 PNG per platform)
- [ ] Animated favicon or loading states