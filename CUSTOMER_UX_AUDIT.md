# CUSTOMER UX & FRONTEND AUDIT — SIRAM TUMBUH CUSTOMER WEB

**Tanggal Audit:** 16 Desember 2026  
**Repositori:** `C:\Users\User\siram_tumbuh_customer_web` (Laravel 12.77 + Blade + Tailwind CSS v4 + Vite 7.3)  
**Metodologi:** Ponytail Implementation Discipline + UI/UX Pro Max Design Intelligence

---

## 1. Inventaris Frontend Saat Ini
- **CSS & JS:** `resources/css/app.css` (1.5 KB), `resources/js/app.js` (22 B).
- **Blade Components (4):** `layout.blade.php`, `card.blade.php`, `badge.blade.php`, `alert.blade.php`.
- **Views Aktif (14):** `home.blade.php`, `services/{index,theme,compare}.blade.php`, `spk/{index,pdf}.blade.php`, `auth/{login,register}.blade.php`, `customer/{dashboard,booking,payments,invoice_pdf,chat,profile,notifications,wishlists}.blade.php`, `customer/projects/{index,show}.blade.php`.
- **Dead Code Ditemukan:** `resources/views/welcome.blade.php` (82.5 KB default boilerplate Laravel tidak terpakai — **dihapus**).

---

## 2. Temuan Masalah UI/UX & Inconsistency

| Area | Temuan Saat Ini | Dampak terhadap Pelanggan | Rencana Perbaikan |
|---|---|---|---|
| **Palet & Estetika** | Latar belakang `#ECFDF5` (mint terang), border `#A7F3D0` (terlalu kontras), dan tombol oranye `#EA580C` terasa seperti SaaS/dashboard generik, bukan brand arsitektur lanskap tropis premium. | Kesan pertama kurang tenang, kurang premium, dan terlalu ramai di layar lebar. | Migrasi ke palet **Modern Tropical Landscape**: Forest Green `#244B3A`, Sage `#8FAE91`, Warm Sand `#D9C5A1`, Off White `#F7F8F4`, White `#FFFFFF`, Charcoal `#26332C`, Warm Terracotta CTA `#B45309`. |
| **Tipografi** | Rubik + Nunito Sans cenderung playful/e-commerce massal. | Kurang mencerminkan kehalusan studio arsitektur lanskap. | Pairing **Lora** (serif botani editorial untuk heading) + **Inter** (sans bersih & tajam untuk UI/body) berdasarkan rekomendasi `ui-ux-pro-max`. |
| **Homepage** | Hero berupa gradient hijau polos tanpa foto taman nyata; belum ada kategori layanan, galeri inspirasi, maupun FAQ. | Pengunjung belum langsung melihat kualitas visual taman tropis Mitra Rizki & harus bertanya hal dasar ke admin. | Hero editorial dengan fotografi lanskap tropis nyata, kategori layanan, 7 tema berfoto, galeri portofolio, dan FAQ Center interaktif (`<details>`). |
| **Katalog Layanan** | Belum ada sorting (termurah/termahal/nama), quick view paket, maupun *Recently Viewed*. | Pelanggan harus bolak-balik antar halaman untuk membandingkan layanan. | Tambah sorting, smart search, Quick View berbasis native `<dialog>`, dan strip *Terakhir Dilihat* (`localStorage`). |
| **SPK SAW** | Formulir 6 input ditumpuk sekaligus dalam satu kolom panjang; matriks transparansi SAW langsung terbuka penuh di bawah hasil. | Terasa melelahkan diisi di smartphone; hasil terlihat terlalu padat angka. | Redesign ke **4-Step Progressive Wizard** dengan progress bar, ilustrasi bidang horizontal/vertikal, bantuan kontekstual tiap kriteria, grafik batang perbandingan skor, **Saved Quotation**, dan matriks SAW dalam `<details>` expandable. *(Rumus/bobot tidak berubah)* |
| **Dashboard & Proyek** | KPI memakai kotak generik; status proyek berupa 5 kotak kecil datar tanpa visual alur pengerjaan; belum ada rekomendasi layanan & tautan langsung ke invoice. | Pelanggan perlu menebak tahapan selanjutnya (*next action*). | Tambah visual stepper alur proyek (Booking → Survei → Desain → Pembayaran → Pengerjaan → Selesai), banner *Tindakan Berikutnya*, dan kartu rekomendasi tema/layanan di Dashboard. |
| **Notifikasi & Chat** | Notifikasi masih berupa satu daftar datar tanpa pengelompokan; chat belum menampilkan preview gambar/tautan dokumen. | Notifikasi penting tenggelam bersama yang lama; foto/dokumen di chat tampil sebagai teks URL biasa. | Kelompokkan notifikasi (Belum Dibaca vs Riwayat Terbaca) & tambahkan deteksi preview gambar/dokumen di bubble chat. |
| **Komponen Duplikat** | Gaya tombol, empty state, breadcrumb, dan input diulang manual dengan class panjang di 14 file Blade. | Sulit menjaga konsistensi radius, fokus, dan kontras. | Ekstrak 3 komponen reusable minimal (`x-button`, `x-empty-state`, `x-breadcrumb`) + class input terstandar di `app.css`. |
