# Accessibility Audit Report — Siram Tumbuh Customer Web

**Tanggal:** 16 Desember 2026  
**Standar Acuan:** WCAG 2.1 Level AA & UI/UX Pro Max UX Guidelines  
**Project:** `siram_tumbuh_customer_web`

---

## 1. Ringkasan Kepatuhan Implementasi

| Kriteria Aksesibilitas | Implementasi Aktual pada Kode | Status |
|---|---|---|
| **Skip Navigation Link** | `<a href="#main-content" class="sr-only focus:not-sr-only ...">Lewati ke konten utama</a>` terpasang di `components/layout.blade.php` menuju `<main id="main-content">`. | Terpenuhi |
| **Semantic HTML Landmarks** | Penggunaan `<header>`, `<nav aria-label="...">`, `<main id="main-content">`, `<section aria-labelledby="...">`, `<aside>`, dan `<footer>` secara konsisten di seluruh halaman. | Terpenuhi |
| **Breadcrumb Semantics** | `components/breadcrumb.blade.php` memakai `<nav aria-label="Breadcrumb">`, `<ol>`, separator `aria-hidden="true"`, dan `aria-current="page"`. | Terpenuhi |
| **Accessible Form Labels** | Seluruh `<input>`, `<select>`, dan `<textarea>` memiliki `<label for="...">` yang terhubung dengan `id` eksplisit (termasuk `sr-only` pada input chat `#chat-input`). | Terpenuhi |
| **Keyboard & Native Modals/Accordions** | Quick View paket menggunakan elemen HTML native `<dialog>` (`showModal()`, ESC-to-close otomatis, backdrop click); FAQ & matriks SPK menggunakan `<details>/<summary>` native yang 100% dapat dinavigasi dengan keyboard. | Terpenuhi |
| **Focus States** | Aturan global `:focus-visible` di `resources/css/app.css` dengan `outline: 2px solid #244B3A; outline-offset: 2px;` dan focus ring pada `.field-input`. | Terpenuhi |
| **Reduced Motion Support** | Media query `@media (prefers-reduced-motion: reduce)` menonaktifkan durasi animasi/transisi berlebih di `resources/css/app.css`. | Terpenuhi |
| **Image Alternative Text** | Hasil pemindaian seluruh file Blade (`resources/views/**/*.blade.php`): **0** tag `<img>` tanpa atribut `alt`. Ikon dekoratif SVG diberi `aria-hidden="true"`. | Terpenuhi |
| **Live Regions & Error Alerts** | Kontainer pesan chat memiliki `aria-live="polite"`; box error chat memiliki `role="alert"`; komponen alert flash & validasi jelas secara visual dan struktural. | Terpenuhi |
| **Color Contrast (WCAG AA)** | Kombinasi warna utama dirancang memenuhi rasio kontras ≥ 4.5:1 (teks normal): | Terpenuhi (Teoretis) |

### Verifikasi Kontras Palet Utama
- **Charcoal `#26332C` di atas Off-White `#F7F8F4`:** ~12.6:1 (AAA)
- **Forest Green `#244B3A` di atas Putih `#FFFFFF`:** ~9.9:1 (AAA)
- **Putih `#FFFFFF` di atas Forest Green `#244B3A`:** ~9.9:1 (AAA)
- **Putih `#FFFFFF` di atas Terracotta CTA `#B45309`:** ~5.0:1 (AA)
- **Muted Slate `#5A6860` di atas Putih `#FFFFFF`:** ~5.7:1 (AA)
- **Muted Slate `#5A6860` di atas Off-White `#F7F8F4`:** ~5.3:1 (AA)

---

## 2. Catatan & Area yang Belum Diaudit dengan Alat Otomatis

- **Automated Browser Scanner (Lighthouse / axe-core):** Belum dijalankan di lingkungan CLI ini; disarankan menjalankan Chrome DevTools Lighthouse Accessibility & axe DevTools pada halaman publik dan halaman terautentikasi sebelum rilis produksi.
- **Screen Reader Manual Check (NVDA/VoiceOver):** Belum dilakukan uji pembacaan langsung untuk alur SPK 4-step wizard dan live update pesan chat.
- **Teks di atas Gambar Hero Detail Tema:** Dilapisi scrim gradien gelap (`from-[#12261D]/85 via-[#12261D]/50`), namun tetap perlu diverifikasi visual apabila foto tema diganti melalui unggahan admin di masa depan.
