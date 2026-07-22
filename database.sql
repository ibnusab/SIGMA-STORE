-- SQL Database Schema for Sigma Store
-- For import in phpMyAdmin / MySQL / MariaDB (PHP 8 Native project)

CREATE DATABASE IF NOT EXISTS `sigma_store`;
USE `sigma_store`;

-- 1. Roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_role` VARCHAR(50) NOT NULL UNIQUE,
  `deskripsi` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role_id` INT NOT NULL,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Customers
CREATE TABLE IF NOT EXISTS `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `foto` VARCHAR(255) DEFAULT 'default_avatar.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `foto` VARCHAR(255) DEFAULT 'default_avatar.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Kasir
CREATE TABLE IF NOT EXISTS `kasir` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `foto` VARCHAR(255) DEFAULT 'default_avatar.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Kategori
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Brand
CREATE TABLE IF NOT EXISTS `brand` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_brand` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Produk
CREATE TABLE IF NOT EXISTS `produk` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kategori_id` INT,
  `brand_id` INT,
  `sku` VARCHAR(100) NOT NULL UNIQUE,
  `barcode` VARCHAR(100) NOT NULL UNIQUE,
  `nama_produk` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `deskripsi` TEXT,
  `harga` DECIMAL(12,2) NOT NULL,
  `diskon` DECIMAL(5,2) DEFAULT 0.00,
  `stok` INT NOT NULL DEFAULT 0,
  `min_stok` INT NOT NULL DEFAULT 5,
  `berat` INT NOT NULL DEFAULT 0, -- dalam gram
  `foto_utama` VARCHAR(255) DEFAULT 'default_product.png',
  `status` ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
  `unggulan` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`brand_id`) REFERENCES `brand` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Produk Gambar (Galeri)
CREATE TABLE IF NOT EXISTS `produk_gambar` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `produk_id` INT NOT NULL,
  `file_gambar` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Alamat
CREATE TABLE IF NOT EXISTS `alamat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `label_alamat` VARCHAR(50) DEFAULT 'Rumah', -- Rumah, Kantor, dll
  `penerima` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `provinsi` VARCHAR(100) NOT NULL,
  `kota_kabupaten` VARCHAR(100) NOT NULL,
  `kecamatan` VARCHAR(100) NOT NULL,
  `kode_pos` VARCHAR(10) NOT NULL,
  `detail_alamat` TEXT NOT NULL,
  `status_utama` TINYINT(1) DEFAULT 0,
  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Cart
CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Cart Item
CREATE TABLE IF NOT EXISTS `cart_item` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cart_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `qty` INT NOT NULL DEFAULT 1,
  FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Wishlist
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_wishlist` (`customer_id`, `produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 14. Kurir
CREATE TABLE IF NOT EXISTS `kurir` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kurir` VARCHAR(50) NOT NULL, -- JNE, POS, TIKI, dll
  `layanan` VARCHAR(50) NOT NULL, -- Reguler, YES, OKE, dll
  `tarif_per_kg` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 15. Promo / Banner
CREATE TABLE IF NOT EXISTS `banner` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT,
  `gambar` VARCHAR(255) NOT NULL,
  `link` VARCHAR(255) DEFAULT '#',
  `status` ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 16. Voucher / Promo Discount
CREATE TABLE IF NOT EXISTS `voucher` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_voucher` VARCHAR(50) NOT NULL UNIQUE,
  `tipe` ENUM('persen', 'nominal') NOT NULL,
  `nilai` DECIMAL(12,2) NOT NULL,
  `min_belanja` DECIMAL(12,2) DEFAULT 0.00,
  `kuota` INT NOT NULL DEFAULT 0,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_berakhir` DATE NOT NULL,
  `status` ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 17. Orders (Pesanan)
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_order` VARCHAR(50) NOT NULL UNIQUE,
  `customer_id` INT,
  `kasir_id` INT NULL, -- jika order diinput kasir secara offline (POS)
  `tanggal_order` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `total_belanja` DECIMAL(12,2) NOT NULL,
  `potongan_voucher` DECIMAL(12,2) DEFAULT 0.00,
  `ongkir` DECIMAL(12,2) DEFAULT 0.00,
  `total_bayar` DECIMAL(12,2) NOT NULL,
  `status_order` ENUM('pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'pending',
  `catatan` TEXT,
  `alamat_pengiriman` TEXT,
  `kurir_info` VARCHAR(100),
  `resi` VARCHAR(100) NULL,
  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`kasir_id`) REFERENCES `kasir` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 18. Order Detail
CREATE TABLE IF NOT EXISTS `order_detail` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `produk_id` INT,
  `nama_produk` VARCHAR(255) NOT NULL,
  `harga_beli` DECIMAL(12,2) NOT NULL, -- harga saat dibeli (antisipasi perubahan harga produk)
  `diskon` DECIMAL(5,2) DEFAULT 0.00,
  `qty` INT NOT NULL DEFAULT 1,
  `subtotal` DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 19. Payments (Pembayaran)
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL UNIQUE,
  `metode_pembayaran` ENUM('transfer', 'cod', 'qris') NOT NULL,
  `bukti_pembayaran` VARCHAR(255) NULL,
  `status_pembayaran` ENUM('pending', 'terverifikasi', 'ditolak') DEFAULT 'pending',
  `tanggal_bayar` TIMESTAMP NULL,
  `verifikator_user_id` INT NULL, -- admin/kasir yang memverifikasi
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`verifikator_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 20. Invoice
CREATE TABLE IF NOT EXISTS `invoice` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL UNIQUE,
  `no_invoice` VARCHAR(50) NOT NULL UNIQUE,
  `file_pdf` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 21. Review (Ulasan)
CREATE TABLE IF NOT EXISTS `review` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `rating` INT NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `ulasan` TEXT,
  `balasan_admin` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_review` (`customer_id`, `produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 22. Activity Log
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `aktivitas` VARCHAR(255) NOT NULL,
  `detail` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 23. Settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `key_name` VARCHAR(100) NOT NULL UNIQUE,
  `val` TEXT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ==========================================
-- SEED DATA AWAL (DEFAULT VALUES)
-- ==========================================

-- Seed Roles
INSERT INTO `roles` (`id`, `nama_role`, `deskripsi`) VALUES
(1, 'admin', 'Administrator dengan akses penuh sistem'),
(2, 'kasir', 'Kasir dengan akses mengelola pesanan offline/online dan POS'),
(3, 'customer', 'Pelanggan dengan akses belanja online');

-- Seed Users (Password Default: 'password' di-hash dengan bcrypt '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
INSERT INTO `users` (`id`, `username`, `email`, `password`, `role_id`) VALUES
(1, 'admin', 'admin@sigmastore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
(2, 'kasir1', 'kasir1@sigmastore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
(3, 'budi', 'budi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3);

-- Seed Profile Admins, Kasir, Customers
INSERT INTO `admins` (`id`, `user_id`, `nama_lengkap`, `no_hp`) VALUES
(1, 1, 'Super Admin Sigma', '081234567890');

INSERT INTO `kasir` (`id`, `user_id`, `nama_lengkap`, `no_hp`) VALUES
(1, 2, 'Kasir Sigma Store', '081234567891');

INSERT INTO `customers` (`id`, `user_id`, `nama_lengkap`, `no_hp`) VALUES
(1, 3, 'Budi Santoso', '085712345678');

-- Seed Alamat
INSERT INTO `alamat` (`id`, `customer_id`, `label_alamat`, `penerima`, `no_hp`, `provinsi`, `kota_kabupaten`, `kecamatan`, `kode_pos`, `detail_alamat`, `status_utama`) VALUES
(1, 1, 'Rumah', 'Budi Santoso', '085712345678', 'DKI Jakarta', 'Jakarta Selatan', 'Kebayoran Baru', '12110', 'Jl. Melati No. 45 RT 02 RW 05', 1);

-- Seed Kategori
INSERT INTO `kategori` (`id`, `nama_kategori`, `slug`) VALUES
(1, 'Handphone & Gadget', 'handphone-gadget'),
(2, 'Komputer & Laptop', 'komputer-laptop'),
(3, 'Aksesoris Elektronik', 'aksesoris-elektronik'),
(4, 'Pakaian Pria', 'pakaian-pria');

-- Seed Brand
INSERT INTO `brand` (`id`, `nama_brand`, `slug`) VALUES
(1, 'Apple', 'apple'),
(2, 'Samsung', 'samsung'),
(3, 'Asus', 'asus'),
(4, 'Xiaomi', 'xiaomi');

-- Seed Produk
INSERT INTO `produk` (`id`, `kategori_id`, `brand_id`, `sku`, `barcode`, `nama_produk`, `slug`, `deskripsi`, `harga`, `diskon`, `stok`, `min_stok`, `berat`, `foto_utama`, `unggulan`) VALUES
(1, 1, 1, 'AP-IP15P', '195949023141', 'iPhone 15 Pro 128GB', 'iphone-15-pro-128gb', 'Apple iPhone 15 Pro, body titanium, chip A17 Pro super kencang, kamera 48MP.', 20999000.00, 5.00, 15, 3, 187, 'iphone15pro.png', 1),
(2, 1, 2, 'SS-S24U', '880609530491', 'Samsung Galaxy S24 Ultra 256GB', 'samsung-galaxy-s24-ultra-256gb', 'Samsung Galaxy S24 Ultra, AI camera 200MP, layar cerah Dynamic AMOLED 2X, S-Pen included.', 21999000.00, 10.00, 8, 2, 232, 's24ultra.png', 1),
(3, 2, 3, 'AS-ROGG16', '471108190281', 'ASUS ROG Zephyrus G16', 'asus-rog-zephyrus-g16', 'Laptop gaming tipis premium Asus ROG Zephyrus G16, Intel Core i9, RTX 4070, RAM 32GB, SSD 1TB.', 35999000.00, 0.00, 5, 2, 1850, 'rog_g16.png', 1),
(4, 3, 4, 'XM-PWB20', '693417772341', 'Redmi Power Bank 20000mAh 18W', 'redmi-power-bank-20000mah-18w', 'Power bank berkapasitas besar dari Xiaomi, fast charging 18W, dual port input/output.', 249000.00, 15.00, 50, 10, 420, 'powerbank_redmi.png', 0);

-- Seed Kurir
INSERT INTO `kurir` (`id`, `nama_kurir`, `layanan`, `tarif_per_kg`) VALUES
(1, 'JNE', 'REG (Reguler)', 10000.00),
(2, 'JNE', 'YES (Yakin Esok Sampai)', 22000.00),
(3, 'SiCepat', 'REG (Reguler)', 9000.00),
(4, 'POS Indonesia', 'Kilat Khusus', 8000.00);

-- Seed Banner
INSERT INTO `banner` (`id`, `judul`, `deskripsi`, `gambar`, `link`) VALUES
(1, 'Mega Promo Gadget Impian', 'Dapatkan diskon hingga 15% untuk iPhone dan Samsung Galaxy terbaru hanya di Sigma Store!', 'banner1.png', 'index.php?kategori=handphone-gadget'),
(2, 'Laptop Gaming Super Gahar', 'ASUS ROG & TUF Gaming sikat habis! Free aksesoris gaming eksklusif.', 'banner2.png', 'index.php?brand=asus');

-- Seed Voucher
INSERT INTO `voucher` (`id`, `kode_voucher`, `tipe`, `nilai`, `min_belanja`, `kuota`, `tanggal_mulai`, `tanggal_berakhir`) VALUES
(1, 'SIGMAGADGET', 'nominal', 500000.00, 10000000.00, 50, '2026-01-01', '2026-12-31'),
(2, 'SIGMAMERDEKA', 'persen', 10.00, 150000.00, 100, '2026-08-01', '2026-08-31');

-- Seed Settings
INSERT INTO `settings` (`key_name`, `val`) VALUES
('nama_toko', 'SIGMA STORE'),
('alamat_toko', 'Ruko Emerald Blok B No. 12, Sudirman, Jakarta Selatan'),
('no_telp_toko', '021-99887766'),
('email_toko', 'support@sigmastore.com'),
('instagram_toko', '@sigmastore_official'),
('logo_toko', 'logo.png');
