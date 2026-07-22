# 🛒 Sigma Store - Aplikasi E-Commerce & Point of Sale (POS) Full-Stack

**Sigma Store** adalah aplikasi E-Commerce dan Point of Sale (POS) Kasir serbaguna yang dirancang dengan antarmuka modern, responsif, dan kaya fitur. Aplikasi ini mendukung sistem *multi-role* (Customer, Staff Kasir, dan Super Admin) untuk memenuhi kebutuhan operasional toko online maupun offline secara terintegrasi.

---

## 🚀 Fitur Utama Berdasarkan Hak Akses (Role)

### 👤 1. Customer (Pembeli)
* **Katalog Produk Interaktif:** Pencarian produk serbaguna, filter berdasarkan kategori, brand, serta pengurutan harga/populitas.
* **Keranjang Belanja & Voucher:** Manajemen keranjang belanja, kalkulasi otomatis, dan penggunaan voucher promo diskon.
* **Checkout & Multi-Alamat:** Pemilihan alamat pengiriman, opsi kurir/ekspedisi, dan estimasi ongkos kirim.
* **Manajemen Profil & Alamat:** Tambah, edit, dan atur alamat pengiriman utama melalui dashboard akun customer.
* **Invoice & Upload Bukti Pembayaran:** Pelacakan status pesanan, pengunggahan bukti transfer bank, dan cetak invoice.
* **Ulasan & Rating Produk:** Memberikan penilaian dan ulasan bintang pada produk yang telah dibeli.

### 🏪 2. Kasir (Staff Penjualan POS)
* **Antarmuka POS Cepat & Responsif:** Transaksi kasir toko offline secara instan dengan pencarian barang dan input kuantitas otomatis.
* **Perhitungan Otomatis:** Perhitungan total, diskon kasir, kembalian, dan berbagai metode pembayaran (Cash/Tunai, QRIS, Debit/Kredit).
* **Cetak Struk:** Fitur langsung cetak struk belanja kasir dengan format *thermal printer*.

### 🛡️ 3. Super Admin (Owner / Pengelola)
* **Dashboard Statistik:** Ringkasan total omset, grafik penjualan, jumlah pesanan, produk terlaris, dan stok menipis.
* **Manajemen Produk & Stok:** CRUD produk lengkap dengan gambar, SKU, stok, harga, deskripsi, dan status publikasi.
* **Kategori & Brand:** Pengelolaan data master kategori dan merek/brand produk.
* **Kelola Pesanan & Resi:** Verifikasi bukti pembayaran, update status pesanan (Diproses, Dikirim, Selesai, Dibatalkan), dan input nomor resi kurir.
* **Kelola User & Hak Akses:** CRUD pengguna sistem lengkap (Tambah/Edit/Hapus Super Admin, Staff Kasir, dan Customer).
* **Laporan Keuangan & Penjualan Complete:**
  * Filtering berdasarkan rentang tanggal.
  * Ringkasan eksekutif omset, total unit terjual, dan rata-rata order (AOV).
  * **Cetak PDF Laporan Keuangan** resmi lengkap dengan kop surat dan tanda tangan pengesahan.
  * **Ekspor Data Laporan ke Excel (.CSV)** untuk analisis akuntansi.
* **Pengaturan Toko & Promo:** Manajemen banner promo, voucher diskon, dan konfigurasi profil toko.

---

## 🛠️ Teknologi & Stack yang Digunakan

* **Frontend & Tampilan UI:** HTML5, CSS3, Bootstrap 5, FontAwesome 6, jQuery, SweetAlert2 (Notifikasi & Alert Modals).
* **Backend Runtime & API:** Node.js, Express.js (TypeScript), Vite, ESBuild.
* **Database Persisten:** Simulasi database relational JSON (`local_db.json`) dengan skema SQL standar (`database.sql`).

---

## 💻 Cara Menjalankan Aplikasi di Lokal (Local Setup)

### 📌 Persyaratan Sistem
* **Node.js**: Versi 18.x atau lebih baru.
* **NPM / Yarn / Bun / PNPM**: Package manager bawaan Node.js.

### 📥 Langkah-langkah Instalasi

1. **Clone atau Unduh Repository**
   ```bash
   git clone <URL_REPOSITORY_ANDA>
   cd <NAMA_FOLDER_PROJECT>
   ```

2. **Install Dependensi Project**
   Jalankan perintah berikut di terminal untuk memasang seluruh paket yang dibutuhkan:
   ```bash
   npm install
   ```

3. **Jalankan Development Server**
   ```bash
   npm run dev
   ```

4. **Buka Aplikasi di Browser**
   Buka browser favorit Anda dan akses URL:
   ```
   http://localhost:3000
   ```

---

## 🔑 Akun Demo (Quick Login)

Gunakan kredensial berikut untuk menguji berbagai role dalam aplikasi:

| Role | Username | Password | Akses Halaman |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin` | `password` | Dashboard Admin (`/admin/index.php`) |
| **Staff Kasir** | `kasir1` | `password` | Sistem POS Kasir (`/kasir/index.php`) |
| **Customer** | `budi` | `password` | Toko Online & Akun (`/customer/index.php`) |

*Catatan: Anda juga dapat menggunakan tombol **"Masuk Cepat (Satu Klik)"** di halaman `/login.php` untuk berpindah role secara otomatis.*

---

## 📁 Struktur Direktori Project

```text
├── admin/               # Modul & Halaman Dashboard Super Admin
│   ├── brand.php        # Manajemen Brand
│   ├── cetak-laporan.php# Modul Cetak PDF Laporan Keuangan
│   ├── customer.php     # Data Pelanggan
│   ├── index.php        # Dashboard Utama Admin
│   ├── kategori.php     # Manajemen Kategori Produk
│   ├── laporan.php      # Laporan Keuangan & Penjualan
│   ├── pesanan.php      # Manajemen Pesanan & Resi Pengiriman
│   ├── produk.php       # Manajemen Produk & Stok
│   ├── promo.php        # Manajemen Voucher Promo
│   ├── setting.php      # Pengaturan Toko
│   └── users.php        # Kelola User & Hak Akses System (CRUD)
├── assets/              # File Statis (CSS, JS, Gambar/Uploads)
├── customer/            # Dashboard Akun Customer & Alamat Pengiriman
├── includes/            # Component Header & Footer Utama
├── kasir/               # Modul Point of Sale (POS) Kasir
├── cart.php             # Halaman Keranjang Belanja
├── checkout.php         # Halaman Checkout & Pembayaran
├── database.sql         # Skema Database SQL
├── index.php            # Halaman Utama (Beranda Toko)
├── invoice.php          # Detail Transaksi & Upload Bukti Bayar
├── local_db.json        # Database Persisten Lokal (JSON Store)
├── login.php            # Halaman Login Multi-Role
├── product-detail.php   # Detail Produk & Ulasan
├── register.php         # Pendaftaran Akun Baru
├── server.ts            # Server Backend Express & API Emulator
└── package.json         # Konfigurasi npm scripts & dependensi
```

---

## 📜 Lisensi & Penggunaan

Proyek ini dibuat untuk tujuan pembelajaran, demonstrasi, dan pengembangan aplikasi e-commerce & kasir profesional. Bebas dikembangkan lebih lanjut sesuai kebutuhan bisnis Anda.
