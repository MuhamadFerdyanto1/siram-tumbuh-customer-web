# Dokumentasi Keadaan Sistem — Siram Tumbuh Customer Web (Laravel)

**Tanggal Pembaruan:** 16 Desember 2026  
**Mitra Usaha:** Mitra Rizki — Tukang Taman Pontianak, Kalimantan Barat  
**Status Sistem:** Aktif & Terverifikasi Terintegrasi (Laravel Customer Web ↔ CodeIgniter 4 REST API & Admin)

---

## 1. Ringkasan Ekosistem & Stack Teknologi

Platform **Siram Tumbuh** versi terbaru memisahkan portal pelanggan berbasis web menggunakan **Laravel 12** yang terhubung sepenuhnya melalui **REST API** ke backend & dashboard admin **CodeIgniter 4** yang sudah berjalan.

| Komponen | Lokasi Folder | Framework & Runtime | Peran |
|---|---|---|---|
| **Customer Web (BARU)** | `C:\Users\User\siram_tumbuh_customer_web` | Laravel 12.77, PHP 8.2.12, Blade, Tailwind CSS v4, Vite 7.3 | Portal B2C pelanggan (katalog, 7 tema tropis, SPK SAW, booking, tracking proyek, pembayaran, chat) |
| **Admin & REST API** | `C:\Users\User\siram_tumbuh_web` | CodeIgniter 4.7.2, PHP 8.2.12, MySQL 8 / MariaDB (`siram_tumbuh`) | Dashboard operasional admin (15 modul), pusat database, penyimpanan media, mesin SPK SAW 7 tema, webhook Midtrans |
| **Mobile Apps (Eksisting)** | `C:\Users\User\siram_tumbuh_customer` (+ Worker App) | Flutter | Aplikasi mobile pelanggan & pekerja lapangan (berbagi REST API yang sama) |

---

## 2. Arsitektur Integrasi REST API

```mermaid
flowchart LR
    Browser["Browser Pelanggan<br>(Desktop / Mobile Web)"] --> Laravel["Siram Tumbuh Customer Web<br>Laravel 12 (:8000)"]
    Laravel -->|"HTTP JSON + X-API-KEY<br>+ Bearer Token (Session)"| CI4["Backend REST API & Admin<br>CodeIgniter 4 (:8080)"]
    CI4 <--> MySQL[("MySQL DB<br>siram_tumbuh")]
    CI4 --> Uploads["public/uploads/<br>(Lokasi, Pembayaran, Progres)"]
    CI4 <--> Midtrans["Midtrans Snap<br>(Payment Gateway)"]
```

### Detail Koneksi & Konfigurasi
- **Konfigurasi Laravel:** `config/siram.php` dan `.env`:
  - `SIRAM_API_URL=http://localhost:8080/api` *(menggunakan `localhost` agar kompatibel dengan binding IPv6 `[::1]:8080` milik `php spark serve` di Windows)*
  - `SIRAM_BACKEND_URL=http://localhost:8080` *(resolusi URL media relatif seperti `uploads/locations/...` dan `uploads/payments/...`)*
  - `SIRAM_API_KEY=MitraRizkiSecureApiKey2026` *(dikirim otomatis melalui header `X-API-KEY` sesuai `App\Filters\ApiAuthFilter` di CI4)*
  - `SIRAM_API_TIMEOUT=10`
- **Client HTTP Terpusat:** `app/Services/SiramApiClient.php` menangani `GET`, `POST`, dan multipart `upload()` dengan fallback error `503` yang aman agar antarmuka tetap tampil rapi bila server CI4 sedang mati.

---

## 3. Peta Route & Fitur Web Customer Laravel

Seluruh 19 route aktif terdefinisi di `routes/web.php`:

### A. Halaman Publik (Tanpa Login)
| Method | URI | Nama Route | Controller | Endpoint CI4 yang Dikonsumsi | Fungsi |
|---|---|---|---|---|---|
| `GET` | `/` | `home` | `HomeController@index` | `GET /api/promos`, `GET /api/spk/themes`, `GET /api/packages`, `GET /api/testimonials` | Landing page Mitra Rizki, promo, 7 tema tropis, paket populer, portofolio |
| `GET` | `/layanan` | `services.index` | `HomeController@services` | `GET /api/spk/themes`, `GET /api/packages`, `GET /api/catalogs` | Jelajah 7 tema tropis, filter & pencarian paket layanan, tabel harga referensi katalog |
| `GET` | `/tema/{code}` | `themes.show` | `HomeController@themeDetail` | `GET /api/spk/themes/{code}` | Detail lengkap 1 tema tropis (karakter desain, kesesuaian gambut, hardscape/drainase, jadwal perawatan, rincian biaya/m², 6 tanaman) |
| `GET` | `/spk` | `spk.index` | `SpkController@index` | `GET /api/spk/criteria` | Form interaktif simulasi SPK SAW 7 tema tropis |
| `POST` | `/spk/hitung` | `spk.calculate` | `SpkController@calculate` | `POST /api/spk/calculate-saw`, `GET /api/spk/criteria` | Menghitung peringkat Top-3 tema layak, rincian komponen RAB min–max, 6 tanaman, daftar tema tersaring Tahap 1, dan tombol pesan langsung |

### B. Autentikasi Pelanggan
| Method | URI | Nama Route | Controller | Endpoint CI4 | Fungsi |
|---|---|---|---|---|---|
| `GET` | `/login` | `login` | `AuthController@showLogin` | — | Halaman masuk pelanggan |
| `POST` | `/login` | `login.submit` | `AuthController@login` | `POST /api/auth/login` | Verifikasi akun & simpan `customer_user` + `customer_token` ke Laravel Session (dengan regenerasi sesi) |
| `GET` | `/register` | `register` | `AuthController@showRegister` | — | Halaman registrasi pelanggan baru |
| `POST` | `/register` | `register.submit` | `AuthController@register` | `POST /api/auth/register` | Daftar akun pelanggan & otomatis masuk |
| `POST` | `/logout` | `logout` | `AuthController@logout` | `POST /api/auth/logout` | Keluar akun & invalidasi sesi + CSRF token |

### C. Area Pelanggan Terautentikasi (Middleware `customer.auth`)
| Method | URI | Nama Route | Controller | Endpoint CI4 | Fungsi |
|---|---|---|---|---|---|
| `GET` | `/booking` | `booking.create` | `CustomerController@createBooking` | `GET /api/spk/themes`, `GET /api/packages` | Form booking survei (mendukung pre-fill `?theme_code=`, `?package_id=`, `?luas=`) |
| `POST` | `/booking` | `booking.store` | `CustomerController@storeBooking` | `POST /api/projects`, `POST /api/projects/{id}/upload-location-photo` | Simpan proyek baru memakai `klien_email` dari session + unggah foto lokasi opsional |
| `GET` | `/proyek` | `projects.index` | `CustomerController@projects` | `GET /api/projects?email={session}` | Daftar seluruh proyek milik pelanggan login beserta status & progress bar |
| `GET` | `/proyek/{id}` | `projects.show` | `CustomerController@projectDetail` | `GET /api/projects/{id}`, `GET /api/projects/{id}/progress` | Detail proyek: timeline, desain 2D, foto lokasi, tabel RAB, pembayaran, dan galeri progres harian |
| `POST` | `/proyek/{id}/approve-design` | `projects.approve-design` | `CustomerController@approveDesign` | `POST /api/projects/{id}/approve-design` | Persetujuan desain 2D oleh pelanggan |
| `POST` | `/proyek/{id}/upload-location` | `projects.upload-location` | `CustomerController@uploadLocationPhoto` | `POST /api/projects/{id}/upload-location-photo` | Unggah / perbarui foto kondisi lahan (gambar maks 5 MB) |
| `POST` | `/proyek/{id}/upload-payment` | `projects.upload-payment` | `CustomerController@uploadPaymentProof` | `POST /api/projects/{id}/upload-payment` | Unggah bukti transfer manual (JPG/PNG/WebP/PDF maks 5 MB) |
| `POST` | `/proyek/{id}/pay` | `projects.pay` | `CustomerController@payMidtrans` | `POST /api/projects/{id}/pay` | Membuat transaksi Midtrans Snap & redirect ke halaman pembayaran |
| `GET` | `/chat` | `chat.index` | `CustomerController@chat` | `GET /api/projects`, `GET /api/chat` | Ruang chat konsultasi umum atau per proyek |
| `GET` | `/chat/poll` | `chat.poll` | `CustomerController@pollChat` | `GET /api/chat` | Endpoint JSON untuk auto-refresh chat setiap 8 detik |
| `POST` | `/chat/send` | `chat.send` | `CustomerController@sendChat` | `POST /api/chat/send` | Mengirim pesan pelanggan ke admin Mitra Rizki |

---

## 4. Upgrade Mesin SPK SAW: 7 Tema Taman Tropis Pontianak (`T01–T07`)

Sistem SPK di backend CI4 telah **di-upgrade penuh ke 7 Tema Taman Tropis** dan **seluruh skema 6 tema lama telah dihapus**.

### A. Perubahan & Pembersihan di Backend CI4 (`siram_tumbuh_web`)
- **Migrasi Penghapusan 6 Tema Lama:** `app/Database/Migrations/2026-12-16-000001_DropLegacySixThemeSpkTables.php` menghapus tabel `spk_theme_scores`, `spk_recipes`, dan `spk_results` (beserta relasi foreign key lama di `spk_dataset`).
- **File Usang Dihapus:** `SpkResultModel.php`, `SpkRecipeModel.php`, `SpkThemeScoreModel.php`, `SpkEstimateDraftSeeder.php`, dan `SpkSeeder.php`.
- **Komponen Diperbarui:**
  - `app/Controllers/Api/Spk.php`: membaca 100% dinamis dari `spk_themes`, `theme_profiles`, `theme_costs`, `theme_plants`, dan `spk_criteria`, serta menyimpan hasil pemeringkatan ke `spk_saw_results`.
  - `app/Controllers/Api/SpkThemeController.php` & `app/Config/Routes.php`: CRUD penuh untuk 7 tema tropis + endpoint tanaman (`POST /api/spk/themes/plant`, `DELETE /api/spk/themes/plant/{id}`).
  - `app/Controllers/Api/SpkDatasetController.php`: diarahkan ke `spk_themes`.
  - `app/Views/sections/spk_themes_content.php` & `public/assets/js/app.js`: tampilan Admin CI4 diperbarui untuk menampilkan kode tema, bidang, luas ideal, profil SAW, estimasi RAB/m², dan daftar tanaman.

### B. Bobot Kriteria & Algoritma 2-Tahap
1. **Tahap 1 — Filter Kelayakan Mutlak:**
   - **Orientasi Bidang:** menyaring tema berdasarkan kecocokan `horizontal` vs `vertikal`.
   - **Kelayakan Anggaran (C3 — Bobot 0%):** menghitung `estimated_rab_min = total_cost_min * luas` dan `estimated_rab_max = total_cost_max * luas`. Tema lolos bila `estimated_rab_max <= anggaran_maksimal`.
2. **Tahap 2 — Pemeringkatan SAW (Total Bobot Aktif = 100%):**
   - **C1 — Intensitas Cahaya (25%, Benefit):** kedekatan input cahaya (1–5) terhadap `theme_profiles.c1_score`.
   - **C2 — Intensitas Perawatan (30%, Cost/Preferensi):** kedekatan kesiapan perawatan (1–5) terhadap `theme_profiles.c2_score`.
   - **C4 — Kapasitas Luas Pengerjaan (20%, Benefit):** skala dinamis dari `luas_m2` (`1`: <5 m², `2`: 5–10 m², `3`: 10,1–20 m², `4`: 20,1–35 m², `5`: >35 m²) dibandingkan terhadap `theme_profiles.c4_reference`.
   - **C5 — Fungsi Utama Taman (25%, Benefit):** kecocokan `F1..F5` terhadap `theme_profiles.c5_function`.
   - Hasil tema yang lolos disimpan ke tabel `spk_saw_results`, lalu Top-3 dikembalikan ke Customer Web beserta rincian 4 komponen RAB (Media Tanam, Bibit, Hardscape/Drainase, Jasa) dan 6 spesies tanaman.

### C. Matriks 7 Tema Taman Tropis Aktif (`spk_themes`)
Sumber harga: *Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki), diperbarui 18 Mei 2026*.

| Kode | Nama Tema | Bidang | Luas Ideal | C1 | C2 | C4 Ref | C5 | Estimasi RAB / m² | Jumlah Tanaman |
|---|---|---|---|---|---|---|---|---|---|
| **T01** | Tropical Color Garden | Horizontal | 20–35 m² | 5 | 3 | 4 | F1 | Rp 390.000 – Rp 600.000 | 6 spesies |
| **T02** | Tropical Shade Retreat | Horizontal | 10–20 m² | 2 | 2 | 3 | F2 | Rp 430.000 – Rp 660.000 | 6 spesies |
| **T03** | Edible Tropical Garden | Horizontal | 15–25 m² | 5 | 4 | 3 | F3 | Rp 370.000 – Rp 570.000 | 6 spesies |
| **T04** | Tropical Water Garden | Horizontal | 20–35 m² | 4 | 5 | 4 | F4 | Rp 610.000 – Rp 990.000 | 6 spesies |
| **T05** | Tropical Vertical Garden | Vertikal | 5–10 m² | 2 | 3 | 2 | F5 | Rp 620.000 – Rp 970.000 | 6 spesies |
| **T06** | Tropical Peatland Adaptive Garden | Horizontal | > 35 m² | 3 | 2 | 5 | F1 | Rp 440.000 – Rp 670.000 | 6 spesies |
| **T07** | Tropical Pollinator Garden | Horizontal | 20–35 m² | 5 | 3 | 4 | F1 | Rp 350.000 – Rp 540.000 | 6 spesies |

---

## 5. Status Data Live Terverifikasi (MySQL `siram_tumbuh` via REST API)

Hasil pemeriksaan langsung terhadap endpoint aktif `http://localhost:8080/api/*`:

| Endpoint API | Jumlah Data Aktif | Keterangan |
|---|---|---|
| `GET /api/spk/themes` | **7 tema** | `T01–T07` lengkap dengan **42 rekomendasi tanaman**, profil SAW, dan komponen biaya |
| `GET /api/spk/criteria` | **5 kriteria** | `C1–C5` (bobot aktif 100%, `C3` filter anggaran) |
| `GET /api/packages` | **8 paket** | Paket layanan B2C siap pesan |
| `GET /api/promos` | **2 promo** | Banner promosi aktif |
| `GET /api/catalogs` | **57 item** | Katalog referensi harga tanaman, material, dan jasa |
| `GET /api/testimonials` | **4 item** | Portofolio hasil pengerjaan Mitra Rizki |

---

## 6. Struktur Codebase Laravel Customer Web

```text
siram_tumbuh_customer_web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Login, Register, Logout via REST API
│   │   │   ├── CustomerController.php      # Booking, Proyek, Desain, Bayar, Chat
│   │   │   ├── HomeController.php          # Beranda, Layanan/Katalog, Detail Tema
│   │   │   └── SpkController.php           # Form & Kalkulasi SPK SAW 7 Tema
│   │   └── Middleware/
│   │       └── EnsureCustomerAuthenticated.php  # Alias: customer.auth
│   └── Services/
│       └── SiramApiClient.php              # HTTP Client terpusat (X-API-KEY + Bearer)
├── config/
│   └── siram.php                           # Konfigurasi API URL, Key, Timeout, Midtrans
├── design-system/
│   └── siram-tumbuh/MASTER.md              # Design System (ui-ux-pro-max)
├── resources/
│   ├── css/app.css                         # Token Tailwind v4, Rubik + Nunito Sans, a11y
│   └── views/
│       ├── components/                     # Blade components anonim (layout, card, badge, alert)
│       ├── auth/                           # login.blade.php, register.blade.php
│       ├── services/                       # index.blade.php, theme.blade.php
│       ├── spk/                            # index.blade.php
│       ├── customer/                       # booking.blade.php, chat.blade.php, projects/{index,show}.blade.php
│       └── home.blade.php
├── routes/web.php                          # 19 route aktif
└── tests/Feature/CustomerWebTest.php       # 5 feature test terotomasi (Http::fake)
```

---

## 7. Design System UI/UX & Keamanan

### Design System (`design-system/siram-tumbuh/MASTER.md`)
- **Pola & Gaya:** *Feature-Rich Showcase* — *Vibrant & Block-based* (dibuat dengan `ui-ux-pro-max`).
- **Palet Warna:** Primary Emerald `#059669`, Secondary `#10B981`, CTA Orange `#EA580C`, Surface `#ECFDF5`, Foreground `#064E3B`, Card `#FFFFFF`, Border `#A7F3D0`.
- **Tipografi:** Heading **Rubik**, Body **Nunito Sans** (Google Fonts).
- **Standar Aksesibilitas & UI:** Ikon SVG vektor murni (tanpa emoji struktural), `old()` pada semua input form, focus ring terlihat (`:focus-visible`), dukungan `prefers-reduced-motion`, tata letak responsif 375px–1440px.

### Kontrol Keamanan Aktif
1. **Proteksi Route Pelanggan:** Middleware `customer.auth` mengarahkan tamu ke `/login` dan menyimpan intended URL.
2. **Isolasi Kepemilikan Proyek:** `CustomerController@findOwnedProject()` memverifikasi `klien_email === session('customer_user.email')` dan mengembalikan **HTTP 403** jika pelanggan mencoba mengakses/memodifikasi proyek milik orang lain.
3. **Trust Boundary Booking:** `klien_email` selalu diambil dari session server-side, bukan input browser.
4. **Sesi & Validasi:** Regenerasi session ID saat login/register, invalidasi sesi + CSRF token saat logout, serta validasi ketat tipe & ukuran file unggahan (maks 5 MB).

---

## 8. Hasil Pengujian & Verifikasi

| Jenis Pengujian | Perintah / Target | Hasil |
|---|---|---|
| **CI4 SPK Unit Tests** | `vendor\bin\phpunit tests\unit\SpkSevenThemesTest.php` | **LULUS** — 3/3 tests, 13 assertions |
| **Laravel Feature Tests** | `php artisan test` (`CustomerWebTest`) | **LULUS** — 6/6 tests, 18 assertions (0.95s) |
| **Build Frontend Assets** | `npm run build` (Vite 7 + Tailwind v4) | **LULUS** — CSS 54.71 kB, JS 60.15 kB |
| **Uji Live End-to-End** | `GET http://127.0.0.1:8000/` & `POST http://localhost:8080/api/spk/calculate-saw` | **LULUS** — 7 tema, paket, testimoni tampil live; SPK SAW mengembalikan Top-3 (`T01`, `T07`, `T06`) dan memfilter `T04` (anggaran) & `T05` (bidang) |

---

## 9. Panduan Menjalankan Sistem Lokal

1. Pastikan **MySQL** aktif (Laragon / XAMPP) dengan database `siram_tumbuh`.
2. Jalankan backend & admin CI4 di `C:\Users\User\siram_tumbuh_web`:
   ```powershell
   php spark serve --port 8080
   ```
   *(Jika belum pernah migrasi 7 tema di mesin baru, jalankan sekali: `php spark migrate`, `php spark db:seed SpkSawSeeder`, `php spark db:seed SpkTropicalThemesSeeder`)*
3. Jalankan web customer Laravel di `C:\Users\User\siram_tumbuh_customer_web`:
   ```powershell
   php artisan serve --port 8000
   ```
4. Akses aplikasi:
   - **Customer Web (Laravel):** `http://127.0.0.1:8000`
   - **Admin Panel (CodeIgniter 4):** `http://localhost:8080`

---

## 10. Catatan Teknis & Rencana Pengembangan Tahap Berikutnya

### Shortcut & Catatan Teknis Saat Ini
- **Chat Real-time:** menggunakan AJAX polling setiap 8 detik (`shortcut: 8s AJAX polling, upgrade ke Laravel Reverb/WebSockets jika traffic tinggi`).
- **Kunci API & Midtrans di CI4:** `ApiAuthFilter.php` (`X-API-KEY`) dan `Midtrans.php` (`serverKey`) saat ini masih menggunakan nilai default di kode CI4 — disarankan dipindah ke `.env` sebelum rilis produksi.

### Fitur Tambahan yang Sengaja Ditunda (Fase Berikutnya)
- Login Google OAuth web via **Laravel Socialite**.
- Halaman **Edit Profil & Ganti Password** pelanggan.
- Tombol **Minta Revisi Desain 2D** beserta catatan revisi.
- Form kirim **Ulasan / Testimoni** langsung dari halaman proyek berstatus Selesai.
- **Export PDF** estimasi RAB hasil simulasi SPK SAW & tombol pintas WhatsApp Mitra Rizki.
