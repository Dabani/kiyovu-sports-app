# Branding Guide

## Colors

| Token | Hex | Usage |
|---|---|---|
| `kiyovuGreen` (primary, shade 8) | `#006400` | Buttons, active nav items, headings, links |
| White | `#FFFFFF` | Backgrounds, cards, text-on-green |

Defined once in `frontend/src/theme/theme.ts` as a 10-shade Mantine color
tuple with `#006400` at index 8 (Mantine's convention for "the" brand shade).
**Never hard-code the hex value in a component** — always reference
`color="kiyovuGreen"` or `c="kiyovuGreen.8"` so a future palette adjustment is
a one-file change.

## Typography

**Lato**, loaded via Google Fonts in `index.html` and set as the default
`fontFamily` and heading font in the Mantine theme. Weights loaded: 300, 400,
700, 900, plus italic 400.

## Logo / Crest

Source: `kiyovu-logo-03.png` (1575×1575, transparent background, original
solid dark-green + white artwork — colors preserved, not altered).

Generated variants (in `frontend/public/`):
- `favicon.ico` / `favicon.png` — browser tab icon
- `crest-192.png` / `crest-512.png` — PWA home-screen icons (referenced in
  `vite.config.ts`'s `VitePWA` manifest and `index.html`)

Use the crest at the top of the login screen and in the app header
(`Header.tsx`). Do not recolor, add drop shadows, or place it on a colored
background other than white — the artwork's outer ring depends on background
transparency to read correctly on both light and dark UI surfaces.

## Applying branding to generated documents (PDF reports, Excel exports)

Every module's PDF export (Bundle-by-bundle, via the shared reporting engine
in M40) uses a common header partial with the crest + `#006400` accent bar,
and Excel exports use a green header row (`#006400` fill, white bold text) —
implemented once in the reporting service so it's automatic per-module,
not something each module reimplements.
