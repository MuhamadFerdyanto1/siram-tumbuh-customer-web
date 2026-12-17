# DESIGN SYSTEM MASTER — SIRAM TUMBUH
**Direction:** Modern Tropical Landscape Platform (Editorial, Natural, Calm, Premium)  
**Generated & Validated with:** UI/UX Pro Max (`--design-system`, `--domain typography`, `--domain color`, `--domain ux`, `--stack html-tailwind`, `--stack laravel`) + Ponytail Discipline.

## 1. Visual Identity & Color Tokens
| Token | Hex | CSS Variable | Penggunaan | Kontras Min |
|---|---|---|---|---|
| Forest Green (Primary) | `#244B3A` | `--color-forest` | Primary CTA, brand mark, active nav, dark editorial surface | 10.1:1 vs `#FFFFFF` |
| Deep Canopy (Primary Hover) | `#1A382B` | `--color-forest-dark` | Hover state primary button & footer accent | 12.9:1 vs `#FFFFFF` |
| Sage Green (Secondary) | `#8FAE91` | `--color-sage` | Subtle decorative accents, dividers, progress track | — |
| Deep Sage (Text Accent) | `#3E6250` | `--color-sage-dark` | Eyebrow labels, botanical metadata, secondary links | 6.2:1 vs `#FFFFFF` |
| Warm Sand | `#D9C5A1` | `--color-sand` | Soft warm badge background, sand accent strips | — |
| Sand Tint | `#F2EDE3` | `--color-sand-soft` | Warm editorial callout surface, alternating sections | — |
| Terracotta CTA (Accent) | `#B45309` | `--color-terracotta` | High-priority conversion CTA (SPK, Booking, Pay) | 5.0:1 vs `#FFFFFF` |
| Off White (Canvas) | `#F7F8F4` | `--color-canvas` | Global page background | — |
| Pure White (Card) | `#FFFFFF` | `--color-card` | Cards, forms, modals, sticky navbar | — |
| Dark Charcoal (Foreground) | `#26332C` | `--color-ink` | Primary headings & body copy | 12.6:1 vs `#F7F8F4` |
| Slate Sage (Muted Ink) | `#5A6860` | `--color-ink-muted` | Secondary copy, captions, timestamps | 5.6:1 vs `#FFFFFF` |
| Stone Border | `#E2E5DC` | `--color-line` | Hairline 1px card/table/input borders | — |
| Semantic Success | `#1E6B4B` / `#ECF6F1` | `--color-success` | Lunas, Disetujui, Selesai | 6.1:1 |
| Semantic Warning | `#9A5813` / `#FDF5E8` | `--color-warning` | Verifikasi, Menunggu Survei | 5.2:1 |
| Semantic Danger | `#B91C1C` / `#FEF2F2` | `--color-danger` | Revisi Diminta, Gagal, Error Validasi | 6.5:1 |

## 2. Typography Pairing
- **Heading Font:** `Lora` (Serif organik editorial, weight `500, 600, 700`) — `font-heading`
- **Body & UI Font:** `Inter` (Sans geometris bersih, weight `400, 500, 600, 700`) — `font-sans`
- **Scale:** Display `text-3xl sm:text-5xl leading-[1.12]`, H2 `text-2xl sm:text-3xl`, H3 `text-lg`, Body `text-sm sm:text-base leading-relaxed`, Micro/Eyebrow `text-xs uppercase tracking-[0.12em]`.

## 3. Layout, Spacing & Elevation Rules
- **Container:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`
- **Section Rhythm:** `py-12 lg:py-16`, grid gaps `gap-6` / `gap-8`, card internal padding `p-6` (`space-y-4`).
- **Radius:** Cards `rounded-2xl`, Buttons & Inputs `rounded-xl`, Badges `rounded-full`.
- **Shadow:** Subtle architectural depth only (`shadow-[0_1px_2px_rgba(36,75,58,0.06)]`, hover `shadow-[0_8px_24px_rgba(36,75,58,0.08)]`). Hindari drop shadow berat atau gradient berlebihan.

## 4. Reusable Blade Components
- `<x-layout>` — Sticky header, unread badge, mobile drawer, toast/alert flash, editorial footer.
- `<x-card>` — Clean white surface + hairline border `#E2E5DC` + subtle elevation.
- `<x-button>` — Variants `primary`, `cta`, `outline`, `ghost`, `danger`; sizes `sm`, `md`, `lg`; native `<button>` atau `<a>`.
- `<x-badge>` — Variants `forest`, `sand`, `cta`, `neutral`, `success`, `warning`, `danger`.
- `<x-alert>` — Variants `success`, `error`, `warning`, `info` dengan ikon SVG vektor.
- `<x-breadcrumb>` — Navigasi hierarki aksesibel (`aria-label="Breadcrumb"`).
- `<x-empty-state>` — Empty state terstandar dengan ikon vektor, pesan jelas, dan CTA aksi berikutnya.

## 5. Motion & Accessibility
- Transisi halus `150ms–250ms ease-out`, menghormati `prefers-reduced-motion: reduce`.
- Seluruh ikon menggunakan SVG vektor (`aria-hidden="true"` untuk dekoratif); nol emoji struktural.
- Focus ring terlihat (`2px solid #244B3A`, `offset 2px`), target sentuh minimal `40–44px`, nol horizontal overflow di `375px–1440px`, dan `old()` pada semua input form.
