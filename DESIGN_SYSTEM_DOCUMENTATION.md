# DESIGN SYSTEM DOCUMENTATION — SIRAM TUMBUH CUSTOMER WEB

Dokumentasi ini merangkum implementasi Design System **Modern Tropical Landscape Platform** pada `siram_tumbuh_customer_web`.

## 1. Sumber Keputusan Desain
- **UI/UX Pro Max (`search.py`):**
  - `--design-system` ("premium tropical landscaping garden design service customer website")
  - `--domain typography` ("luxury organic natural editorial") → pairing **Lora** + **Inter**
  - `--domain ux` ("multi step wizard form validation accessible") → step indicator, submit loading state, label association
  - `--stack html-tailwind` & `--stack laravel` → consistent grid gaps, card spacing, anonymous Blade `x-*` components, `old()` input preservation
- **Ponytail Discipline:** Reuse `resources/css/app.css` & anonymous Blade components tanpa menambah library JS/CSS baru; native `<dialog>` untuk Quick View dan `<details>` untuk FAQ & Matriks SAW.

## 2. Arsitektur File Design System
- Master Rules: `design-system/MASTER.md`
- Page Overrides:
  - `design-system/pages/homepage.md`
  - `design-system/pages/catalog.md`
  - `design-system/pages/theme-detail.md`
  - `design-system/pages/spk.md`
  - `design-system/pages/dashboard.md`
  - `design-system/pages/project-detail.md`
- Token Implementasi CSS: `resources/css/app.css` (`@theme` Tailwind v4 + semantic CSS variables + `.field-input`, `.skeleton`, reduced-motion).
- Primitif Blade Components (`resources/views/components/`): `layout`, `card`, `button`, `badge`, `alert`, `breadcrumb`, `empty-state`.

## 3. Panduan Kontras & Aksesibilitas
Seluruh kombinasi warna teks utama dan tombol memenuhi WCAG 2.1 AA (`>= 4.5:1`), fokus keyboard memakai outline 2px `#244B3A`, dan seluruh ikon memakai SVG vektor dengan `aria-hidden="true"` saat dekoratif.
