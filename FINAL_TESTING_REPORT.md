# Final Testing & Quality Review Report — Siram Tumbuh Customer Web

**Tanggal:** 16 Desember 2026  
**Scope:** Transformasi Customer Experience & UI/UX Customer Web (`siram_tumbuh_customer_web`) + Verifikasi Zero-Regression Backend API (`siram_tumbuh_web`)

---

## 1. Pengujian yang Benar-Benar Dijalankan

### A. Laravel Feature & Unit Tests (`siram_tumbuh_customer_web`)
- **Perintah:** `php artisan test`
- **Hasil:** **PASS — 22 passed (81 assertions), 0 failed** (durasi 4,44 detik)
- **Cakupan Uji:**
  1. `ExampleTest` (unit baseline)
  2. `home renders tropical themes and packages from api`
  3. `spk calculate displays ranked tropical theme`
  4. `guest is redirected from all protected routes`
  5. `customer dashboard aggregates projects notifications and wishlists`
  6. `profile update requires confirmation when changing email`
  7. `profile update syncs session with backend`
  8. `customer cannot view or request revision on another customers project` (IDOR check)
  9. `customer can request design revision with notes`
  10. `wishlist store and notifications mark read`
  11. `authenticated customer can submit booking using session email`
  12. `spk transparency matrix and rab pdf export` (validasi `%PDF-` + skor SAW backend)
  13. `theme comparison enforces max three themes`
  14. `theme detail displays enriched plant information`
  15. `payment history and invoice pdf download` (validasi `%PDF-`)
  16. `customer cannot download another customers invoice` (IDOR check)
  17. `chat ajax send and xss payload is escaped` (XSS escaping + JSON 201)
  18. `home public cache prevents redundant api calls`
  19. `login endpoint is rate limited` (HTTP 429)
  20. `catalog sorting orders packages by price ascending` *(baru)*
  21. `spk wizard and saved quotation banner render cleanly` *(baru)*
  22. `notifications group unread and read items separately` *(baru)*

### B. Vite Production Build (`siram_tumbuh_customer_web`)
- **Perintah:** `npm run build`
- **Hasil:** **PASS — Built in 735ms**
- **Output:**
  - `public/build/manifest.json` — `0.33 kB` (`0.17 kB` gzip)
  - `public/build/assets/app-BfXfirz6.css` — `65.31 kB` (`11.64 kB` gzip)
  - `public/build/assets/app-BRb90cA6.js` — `60.15 kB` (`22.59 kB` gzip)

### C. CodeIgniter 4 Backend Regression Tests (`siram_tumbuh_web`)
- **Perintah:** `php vendor\phpunit\phpunit\phpunit --no-coverage tests\unit\{SpkSevenThemesTest,PaymentValidationTest,SecurityHardeningTest}.php`
- **Hasil:** **PASS — 7 passed (35 assertions), 0 failed**
  - `SpkSevenThemesTest`: 3 tests, 13 assertions (memastikan algoritma SAW 7 tema & bobot C1 25%, C2 30%, C4 20%, C5 25% + filter C3 tetap utuh)
  - `PaymentValidationTest`: 2 tests, 5 assertions
  - `SecurityHardeningTest`: 2 tests, 17 assertions

### D. Live HTTP Route Verification (Terhubung ke CI4 API + MySQL `siram_tumbuh`)
Seluruh rute publik Customer Web di `http://127.0.0.1:8000` diuji langsung terhadap API live di `http://localhost:8080/api`:
- `GET /` → **HTTP 200** (`69.742 B`)
- `GET /layanan?sort=price_asc` → **HTTP 200** (`80.502 B`)
- `GET /tema/T01` → **HTTP 200** (`40.177 B`)
- `GET /tema/bandingkan?codes=T01,T02` → **HTTP 200** (`32.174 B`)
- `GET /spk` → **HTTP 200** (`28.523 B`)
- `GET /login` → **HTTP 200** (`10.793 B`)
- `GET /register` → **HTTP 200** (`12.062 B`)

---

## 2. Hasil Ponytail Quality Review

Pemeriksaan akhir dilakukan terhadap seluruh file yang diubah/ditambahkan mencakup:
1. **Keamanan & XSS:**
   - **Ditemukan & Diperbaiki:** Render *Recently Viewed* (`localStorage`) di `services/index.blade.php` awalnya menggunakan template string `innerHTML` dengan `encodeURI(t.url)` (berisiko jika `localStorage` dimodifikasi dengan skema `javascript:`). Diperbaiki menjadi `document.createElement` + `textContent` + validasi regex skema `/^(https?:\/\/|\/)/`.
   - **Terverifikasi Aman:** `0` penggunaan unescaped `{!! !!}` di seluruh Blade; payload XSS pada chat ter-escape penuh di server-side Blade maupun client-side JS; lampiran URL gambar/PDF pada chat hanya menerima skema `https?://`.
   - **Authorization & IDOR:** Pemeriksaan kepemilikan proyek dan invoice tetap lolos uji 403 Forbidden.
2. **Konsistensi Visual & Beban Kode:**
   - **Ditemukan & Diperbaiki:** Template print DomPDF (`customer/invoice_pdf.blade.php` dan `spk/pdf.blade.php`) masih memakai hex lama `#059669/#064E3B/#EA580C`. Telah diselaraskan ke palet Modern Tropical Landscape (`#244B3A`, `#ECF2EE`, `#F2EDE3`, `#B45309`).
   - **Tanpa Bloat:** Zero dependency NPM/Composer baru; modal Quick View menggunakan `<dialog>` native; accordion FAQ & transparansi SAW menggunakan `<details>` native; file boilerplate `welcome.blade.php` (82,5 KB) telah dihapus.
3. **Catatan Technical Debt (`shortcut:`):**
   - `SiramApiClient::themePhoto()` memakai URL fotografi Unsplash terkurasi sebagai pemetaan statis `T01–T07` hingga tabel `spk_themes` di CI4 menambahkan kolom `photo_url` yang dikelola Admin.
   - `customer/chat.blade.php` memakai AJAX polling 6 detik *visibility-aware* hingga server WebSocket/Laravel Reverb disediakan di produksi.

---

## 3. Pengujian yang Belum Dilakukan

1. **Visual & Browser Console Inspection:** Tidak dilakukan rendering browser interaktif (Chrome/Firefox/Safari) atau tangkapan layar pada perangkat nyata (`375px`–`1440px`) di sesi CLI ini.
2. **End-to-End Transaksi Midtrans Live Sandbox:** Alur callback webhook & pembayaran Midtrans diuji lewat unit/feature mock, belum dieksekusi live end-to-end dengan kredensial sandbox Midtrans eksternal.
3. **Build & Uji Aplikasi Flutter (`siram_tumbuh_customer`):** Tidak dijalankan karena tidak ada perubahan kontrak REST API CI4; namun kompatibilitas penuh tetap disarankan diverifikasi ulang saat rilis mobile berikutnya.

---

## 4. Risiko yang Masih Tersisa

1. **Ketergantungan CDN Eksternal untuk Foto Tema & Google Fonts:** Fotografi tema (`images.unsplash.com`) dan font (`fonts.googleapis.com`) membutuhkan akses internet dari browser pelanggan; apabila jaringan lambat/terblokir, font akan fallback ke sistem serif/sans-serif dan gambar tema mungkin gagal tampil hingga di-host lokal melalui kolom `photo_url` di backend CI4.
2. **Kinerja Polling Chat pada Skala Tinggi:** Polling 6 detik per tab aktif cocok untuk volume UMKM/menengah, namun perlu ditingkatkan ke WebSocket/Reverb jika jumlah pengguna bersamaan meningkat drastis.
3. **Environment Server Lokal:** Saat pengujian lokal di Windows, `php spark serve` terikat ke IPv6 `localhost:8080`, sedangkan konfigurasi produksi perlu menggunakan reverse proxy HTTPS (Nginx/Apache) yang mengarah ke alamat internal stabil.
