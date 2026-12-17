# UI Implementation Changelog — Siram Tumbuh Customer Web

**Project:** `siram_tumbuh_customer_web` (Laravel 12, Blade, Tailwind CSS v4, Vite)  
**Design System:** Modern Tropical Landscape (`design-system/MASTER.md` + 6 page overrides)  
**Metodologi:** UI/UX Pro Max (Design Intelligence) & Ponytail (Minimalist, Reuse-First Engineering)

---

## 1. Ringkasan Transformasi

Transformasi visual dan Customer Experience (CX) dilakukan menyeluruh pada seluruh 16 halaman Customer Web, 7 komponen Blade reusable, dan 2 template dokumen PDF DomPDF tanpa menambah dependency frontend/backend baru serta tanpa mengubah kontrak REST API CodeIgniter 4 maupun rumus SPK SAW.

---

## 2. Daftar Perubahan per File

### A. Design System & Global Styling
| File | Tujuan Perubahan | Komponen / Fitur Terdampak |
|---|---|---|
| `resources/css/app.css` | Migrasi token warna ke *Modern Tropical Landscape* (`#244B3A`, `#8FAE91`, `#D9C5A1`, `#F7F8F4`, `#26332C`, `#B45309`), tipografi `Lora` + `Inter`, utility `.field-input`, `.field-label`, `.skeleton`, `dialog::backdrop`, `overflow-x: clip`, dan `prefers-reduced-motion`. | Seluruh halaman Customer Web |
| `app/Services/SiramApiClient.php` | Penambahan helper `themePhoto(?string $code): string` untuk memetakan 7 tema tropis (`T01–T07`) ke fotografi taman tropis (diberi catatan `shortcut:` untuk upgrade ke kolom `photo_url` database). | Homepage, Katalog, Detail Tema, Perbandingan, SPK, Dashboard, Wishlist |

### B. Reusable Blade Components (`resources/views/components/`)
| File | Tujuan Perubahan | Status |
|---|---|---|
| `layout.blade.php` | Header editorial sticky, skip-to-content link, indikator notifikasi belum dibaca, avatar/chip profil, mobile drawer dengan `aria-expanded`, dan footer 4-kolom Forest Green. | Dimodifikasi |
| `card.blade.php` | Permukaan putih bersih dengan border `#E2E5DC`, radius `rounded-2xl`, shadow halus. | Dimodifikasi |
| `badge.blade.php` | Varian warna semantik (`forest`, `brand`, `sand`, `cta`, `success`, `warning`, `danger`, `neutral`). | Dimodifikasi |
| `alert.blade.php` | Alert feedback konsisten (`success`, `error`, `warning`, `info`) dengan kontras tinggi. | Dimodifikasi |
| `button.blade.php` | Komponen tombol/link terstandar (`primary`, `cta`, `outline`, `ghost`, `danger`; ukuran `sm`, `md`, `lg`). | Ditambahkan |
| `breadcrumb.blade.php` | Navigasi jejak halaman semantik (`<nav aria-label="Breadcrumb">`, `aria-current="page"`). | Ditambahkan |
| `empty-state.blade.php` | State kosong terstandar dengan ikon daun, judul, deskripsi, dan slot CTA. | Ditambahkan |
| `resources/views/welcome.blade.php` | Dihapus karena tidak terpakai (82,5 KB boilerplate default Laravel). | Dihapus |

### C. Controllers
| File | Tujuan Perubahan | Fitur Terdampak |
|---|---|---|
| `app/Http/Controllers/HomeController.php` | Penambahan parameter sorting (`default`, `price_asc`, `price_desc`, `name_asc`) pada `services()`. | Katalog Layanan (`/layanan`) |
| `app/Http/Controllers/SpkController.php` | Meneruskan `$api` dan `$savedQuotation` (`session('last_spk_result')`) ke halaman SPK. | Simulasi SPK & Saved Quotation (`/spk`) |
| `app/Http/Controllers/CustomerController.php` | `dashboard()` meneruskan `$activeProject`, `$recommendedThemes` (dari cache publik), dan `$savedQuotation`; `wishlists()` meneruskan `$api` untuk foto tema. | Dashboard & Wishlist |

### D. Halaman Publik (Phase 4)
| File | Perubahan Utama |
|---|---|
| `resources/views/home.blade.php` | Editorial Split Hero dengan fotografi taman tropis, 4 pilar layanan, promo aktif, 7 tema tropis + tombol wishlist, paket unggulan, galeri portofolio/testimoni, FAQ Center (`<details id="faq">`), dan CTA penutup. |
| `resources/views/services/index.blade.php` | Breadcrumb, smart search, filter kategori, sorting dropdown, strip *Terakhir Dilihat* (`localStorage` dengan safe DOM creation), 7 kartu tema, modal Quick View paket berbasis `<dialog>` native, dan tabel referensi harga. |
| `resources/views/services/theme.blade.php` | Hero banner penuh dengan scrim gradasi, breadcrumb, sidebar estimasi RAB/perawatan sticky, 6 kartu tanaman lengkap (cahaya, air, harga, adaptasi Pontianak), pencatatan *Recently Viewed*. |
| `resources/views/services/compare.blade.php` | Tabel perbandingan hingga 3 tema dengan foto header, perbandingan kriteria SAW, estimasi RAB, dan daftar tanaman. |

### E. Halaman Inti Pelanggan & Autentikasi (Phase 5)
| File | Perubahan Utama |
|---|---|
| `resources/views/spk/index.blade.php` | Wizard 4 langkah dengan progress bar, toggle *Tampilkan semua*, ilustrasi SVG orientasi Horizontal/Vertical, chip preset anggaran, loading state saat hitung, banner Saved Quotation, grafik batang perbandingan skor CSS murni, kartu Top-3, dan matriks transparansi SAW dalam `<details>` expandable. |
| `resources/views/customer/dashboard.blade.php` | Header Forest Green, Saved Quotation quick-export, 4 KPI, spotlight progres proyek aktif, ringkasan pembayaran, notifikasi terbaru, tabel proyek, dan rekomendasi tema. |
| `resources/views/customer/projects/index.blade.php` | Daftar proyek dengan badge status konsisten, progress bar, dan empty state terstandar. |
| `resources/views/customer/projects/show.blade.php` | Banner kontekstual *Langkah Berikutnya*, visual 6-tahap stepper, riwayat revisi desain + form setujui/revisi, foto lokasi, tabel RAB, kartu pembayaran Midtrans/manual + Invoice PDF, riwayat status, galeri progres. |
| `resources/views/customer/booking.blade.php` | Layout 2 kolom dengan kalkulator live luas lahan (`p × l = m²`), alur pasca-booking, dan validasi input. |
| `resources/views/customer/payments.blade.php` | 3 KPI ringkasan pembayaran (Total Lunas, Menunggu Verifikasi, Total Transaksi), tabel responsif, tautan bukti bayar, unduh Invoice PDF. |
| `resources/views/customer/chat.blade.php` | Layout pesan modern, selector proyek, bubble Forest Green vs putih, indikator terkirim/dibaca, preview aman tautan gambar/PDF (tetap 100% XSS-escaped), mempertahankan AJAX polling 6 detik visibility-aware. |
| `resources/views/customer/profile.blade.php` | Layout 2 kolom modern untuk avatar, informasi akun, konfirmasi perubahan email sensitif, dan manajemen password. |
| `resources/views/customer/notifications.blade.php` | Pengelompokan notifikasi menjadi *Belum Dibaca* dan *Riwayat Terbaca*, filter, mark as read, mark all as read. |
| `resources/views/customer/wishlists.blade.php` | Grid kartu tema dengan foto, harga/m², tombol Bandingkan Favorit, Hapus, Detail, dan Booking. |
| `resources/views/auth/login.blade.php` & `register.blade.php` | Kartu autentikasi editorial yang selaras dengan palet Modern Tropical Landscape. |
| `resources/views/customer/invoice_pdf.blade.php` & `resources/views/spk/pdf.blade.php` | Penyelarasan warna dokumen PDF DomPDF ke Forest Green `#244B3A`, Sage Tint `#ECF2EE`, Warm Sand `#F2EDE3`, dan Terracotta `#B45309`. |

### F. Automated Tests
| File | Perubahan |
|---|---|
| `tests/Feature/CustomerWebTest.php` | Penambahan 3 feature test baru: sorting katalog (`price_asc`), SPK 4-step wizard + Saved Quotation banner, dan pengelompokan notifikasi (`Belum Dibaca` & `Riwayat Terbaca`). Total: 22 test lulus (81 assertions). |
