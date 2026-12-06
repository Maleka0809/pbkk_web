-- ============================================================================
-- TIKETIN - Online Ticket Booking & Management System (CodeIgniter 4)
-- Database Schema (13 Relational Tables) & Seed Data
-- Mengacu pada PRD TIKETIN Versi 1.0 (Section 8: Database Design & ERD)
-- ============================================================================

DROP DATABASE IF EXISTS `db_tiketin`;
CREATE DATABASE `db_tiketin` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_tiketin`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabel roles (Jenis hak akses - RBAC)
CREATE TABLE `roles` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `role_name` VARCHAR(50) NOT NULL UNIQUE COMMENT 'admin, organizer, officer, customer',
    `display_name` VARCHAR(80) NOT NULL,
    `description` VARCHAR(255) NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel users (Data pengguna sistem)
CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `role_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(120) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(25) NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `reset_token` VARCHAR(100) NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    INDEX `idx_users_role` (`role_id`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel event_categories (Kategori acara)
CREATE TABLE `event_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `icon` VARCHAR(60) NOT NULL DEFAULT 'bi-calendar-event',
    `description` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel events (Data acara utama)
CREATE TABLE `events` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `organizer_id` INT UNSIGNED NOT NULL,
    `category_id` INT UNSIGNED NOT NULL,
    `event_name` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `poster` VARCHAR(255) NULL DEFAULT 'poster-default.svg',
    `event_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `venue` VARCHAR(180) NOT NULL,
    `address` TEXT NOT NULL,
    `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    INDEX `idx_events_organizer` (`organizer_id`),
    INDEX `idx_events_category` (`category_id`),
    INDEX `idx_events_status_date` (`status`, `event_date`),
    CONSTRAINT `fk_events_organizer` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_events_category` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel ticket_categories (Jenis tiket, harga, dan kuota stok)
-- Rumus Stok (PRD 8.4): Available = quota - reserved_qty - sold_qty
CREATE TABLE `ticket_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED NOT NULL,
    `ticket_name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `quota` INT NOT NULL DEFAULT 0,
    `reserved_qty` INT NOT NULL DEFAULT 0,
    `sold_qty` INT NOT NULL DEFAULT 0,
    `max_per_order` INT NOT NULL DEFAULT 5,
    `sale_start` DATETIME NOT NULL,
    `sale_end` DATETIME NOT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    INDEX `idx_ticket_event` (`event_id`),
    CONSTRAINT `fk_ticket_categories_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel bookings (Transaksi pemesanan tiket)
CREATE TABLE `bookings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(40) NOT NULL UNIQUE,
    `user_id` INT UNSIGNED NOT NULL,
    `event_id` INT UNSIGNED NOT NULL,
    `customer_name` VARCHAR(120) NOT NULL,
    `customer_email` VARCHAR(120) NOT NULL,
    `customer_phone` VARCHAR(25) NULL,
    `booking_date` DATETIME NOT NULL,
    `subtotal` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `admin_fee` DECIMAL(12, 2) NOT NULL DEFAULT 5000.00,
    `discount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `total_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `status` ENUM('Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded') NOT NULL DEFAULT 'Pending',
    `expired_at` DATETIME NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_bookings_user` (`user_id`),
    INDEX `idx_bookings_event` (`event_id`),
    INDEX `idx_bookings_status` (`status`),
    CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_bookings_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel booking_items (Detail item tiket & snapshot harga saat pemesanan)
CREATE TABLE `booking_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `ticket_category_id` INT UNSIGNED NOT NULL,
    `quantity` INT NOT NULL,
    `unit_price` DECIMAL(12, 2) NOT NULL COMMENT 'Snapshot harga tiket saat booking dibuat',
    `subtotal` DECIMAL(12, 2) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_booking_items_booking` (`booking_id`),
    CONSTRAINT `fk_booking_items_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_booking_items_ticket` FOREIGN KEY (`ticket_category_id`) REFERENCES `ticket_categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel payments (Informasi pembayaran transaksi)
CREATE TABLE `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `payment_reference` VARCHAR(60) NOT NULL UNIQUE,
    `payment_method` ENUM('QRIS', 'Virtual Account', 'E-Wallet', 'Transfer Bank', 'Manual Confirmation') NOT NULL DEFAULT 'QRIS',
    `amount` DECIMAL(12, 2) NOT NULL,
    `payment_proof` VARCHAR(255) NULL,
    `payment_status` ENUM('Pending', 'Paid', 'Failed', 'Expired', 'Refunded') NOT NULL DEFAULT 'Pending',
    `paid_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_payments_booking` (`booking_id`),
    INDEX `idx_payments_ref` (`payment_reference`),
    CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabel e_tickets (Tiket elektronik & QR Token unik)
CREATE TABLE `e_tickets` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_item_id` INT UNSIGNED NOT NULL,
    `ticket_code` VARCHAR(50) NOT NULL UNIQUE,
    `attendee_name` VARCHAR(120) NOT NULL,
    `attendee_email` VARCHAR(120) NOT NULL,
    `qr_token` VARCHAR(128) NOT NULL UNIQUE,
    `status` ENUM('Valid', 'Used', 'Cancelled') NOT NULL DEFAULT 'Valid',
    `issued_at` DATETIME NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_etickets_item` (`booking_item_id`),
    CONSTRAINT `fk_etickets_booking_item` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Tabel check_ins (Data validasi tiket & kehadiran saat check-in)
CREATE TABLE `check_ins` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `e_ticket_id` INT UNSIGNED NOT NULL,
    `officer_id` INT UNSIGNED NOT NULL,
    `checkin_time` DATETIME NOT NULL,
    `status` ENUM('success', 'rejected') NOT NULL DEFAULT 'success',
    `notes` VARCHAR(255) NULL,
    INDEX `idx_checkins_ticket` (`e_ticket_id`),
    INDEX `idx_checkins_officer` (`officer_id`),
    CONSTRAINT `fk_checkins_eticket` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_checkins_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Tabel payment_logs (Riwayat webhook/callback notifikasi pembayaran & idempotency)
CREATE TABLE `payment_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `payment_id` INT UNSIGNED NOT NULL,
    `gateway_event_id` VARCHAR(80) NOT NULL UNIQUE,
    `payload` LONGTEXT NULL,
    `signature_valid` TINYINT(1) NOT NULL DEFAULT 1,
    `processed_at` DATETIME NOT NULL,
    INDEX `idx_payment_logs_payment` (`payment_id`),
    CONSTRAINT `fk_payment_logs_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Tabel activity_logs (Audit trail aktivitas penting admin & pengguna)
CREATE TABLE `activity_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL,
    `activity` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_activity_user` (`user_id`),
    CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Tabel event_officers (Relasi penugasan Ticket Officer dengan acara)
CREATE TABLE `event_officers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED NOT NULL,
    `officer_id` INT UNSIGNED NOT NULL,
    `assigned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_event_officer` (`event_id`, `officer_id`),
    CONSTRAINT `fk_event_officers_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_event_officers_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- SEED DATA AWAL (4 ROLES, 6 USERS, 5 CATEGORIES, 6 EVENTS, TRANSAKSI & QR)
-- Semua akun menggunakan password: password123
-- ============================================================================

INSERT INTO `roles` (`id`, `role_name`, `display_name`, `description`) VALUES
(1, 'admin', 'Super Admin', 'Akses penuh terhadap pengguna, acara, transaksi, konfigurasi, dan laporan.'),
(2, 'organizer', 'Event Organizer', 'Mengelola acara, kategori tiket, kuota, peserta, dan laporan acara yang menjadi kewenangannya.'),
(3, 'officer', 'Ticket Officer', 'Memindai QR Code, memvalidasi tiket, dan memeriksa status kehadiran peserta.'),
(4, 'customer', 'Customer', 'Mencari acara, memesan tiket, membayar, mengunduh e-ticket PDF, dan melihat riwayat.');

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `status`) VALUES
(1, 1, 'Super Admin TIKETIN', 'admin@tiketin.id', '$2y$10$34SmWBHMTzDO.r7QPL7Wueqxheic/PyRtXODGpfoA28a2Vo0DPkLC', '08113001001', 'active'),
(2, 2, 'Nusantara Live Organizer', 'organizer@tiketin.id', '$2y$10$34SmWBHMTzDO.r7QPL7Wueqxheic/PyRtXODGpfoA28a2Vo0DPkLC', '08123002002', 'active'),
(3, 2, 'ITS Tech & Edu Hub', 'eduhub@tiketin.id', '$2y$10$34SmWBHMTzDO.r7QPL7Wueqxheic/PyRtXODGpfoA28a2Vo0DPkLC', '08123002003', 'active'),
(4, 3, 'Rizky Pratama (Gate Officer)', 'officer@tiketin.id', '$2y$10$34SmWBHMTzDO.r7QPL7Wueqxheic/PyRtXODGpfoA28a2Vo0DPkLC', '08133003004', 'active'),
(5, 4, 'Maleka Ghaniya', 'malekaghaniya0809@gmail.com', '$2y$10$34SmWBHMTzDO.r7QPL7Wueqxheic/PyRtXODGpfoA28a2Vo0DPkLC', '085731890809', 'active'),
(6, 4, 'Budi Santoso', 'budi.santoso@gmail.com', '$2y$10$34SmWBHMTzDO.r7QPL7Wueqxheic/PyRtXODGpfoA28a2Vo0DPkLC', '081988776655', 'active');

INSERT INTO `event_categories` (`id`, `category_name`, `slug`, `icon`, `description`) VALUES
(1, 'Seminar & Workshop', 'seminar-workshop', 'bi-easel2-fill', 'Seminar teknologi, workshop pengembangan karier, dan konferensi profesional.'),
(2, 'Konser & Pertunjukan', 'konser-pertunjukan', 'bi-music-note-beamed', 'Konser musik live, pertunjukan teater, dan panggung hiburan.'),
(3, 'Kegiatan Pendidikan', 'kegiatan-pendidikan', 'bi-mortarboard-fill', 'Olimpiade akademik, kuliah tamu, bootcamp kampus, dan simposium ilmiah.'),
(4, 'Festival & Pameran', 'festival-pameran', 'bi-stars', 'Pameran seni kreatif, expo teknologi, dan festival kuliner Nusantara.'),
(5, 'Kegiatan Komunitas', 'kegiatan-komunitas', 'bi-people-fill', 'Meetup komunitas developer, gathering hobi, dan aksi sosial.');

INSERT INTO `events` (`id`, `organizer_id`, `category_id`, `event_name`, `slug`, `description`, `poster`, `event_date`, `start_time`, `end_time`, `venue`, `address`, `status`) VALUES
(1, 3, 1, 'Indonesia AI & Cloud Engineering Summit 2026', 'indonesia-ai-cloud-summit-2026', 'Konferensi nasional tahunan yang membahas arsitektur Generative AI, Cloud Native, dan keamanan siber bersama praktisi industri teknologi terkemuka Indonesia. Peserta mendapatkan sertifikat resmi, modul hands-on, serta akses jejaring eksklusif.', 'poster-ai-summit.svg', '2026-12-20', '08:30:00', '16:30:00', 'Grand Ballroom Ciputra World Surabaya', 'Jl. Mayjen Sungkono No. 89, Gunung Sari, Kec. Dukuhpakis, Surabaya, Jawa Timur', 'published'),
(2, 2, 2, 'SoundWave Nusantara Music Fest 2026', 'soundwave-nusantara-music-fest-2026', 'Konser musik spektakuler akhir tahun menghadirkan kolaborasi musisi pop, indie, dan orkestra modern Indonesia dengan tata panggung imersif dan sistem tiket QR nirsentuh.', 'poster-soundwave.svg', '2026-12-27', '17:00:00', '23:00:00', 'Jatim International Expo (JIExpo) Arena', 'Jl. Ahmad Yani No. 99, Wonocolo, Surabaya, Jawa Timur', 'published'),
(3, 3, 3, 'Bootcamp Intensif Full-Stack CodeIgniter 4 & Microservices', 'bootcamp-fullstack-codeigniter4-2026', 'Workshop intensif membangun aplikasi enterprise dengan arsitektur MVC + Service Layer di CodeIgniter 4, transaksi database atomik, keamanan OWASP, dan pengujian otomatis.', 'poster-ci4-workshop.svg', '2026-12-18', '09:00:00', '15:30:00', 'Auditorium Gedung Riset ITS Sukolilo', 'Kampus ITS Sukolilo, Jl. Raya ITS, Keputih, Surabaya, Jawa Timur', 'published'),
(4, 2, 4, 'Nusantara Creative Art & Culinary Expo 2027', 'nusantara-creative-art-culinary-expo-2027', 'Pameran instalasi seni digital interaktif yang dipadukan dengan festival lebih dari 80 tenant kuliner autentik Nusantara dan lokakarya kriya kreatif.', 'poster-nusantara-fest.svg', '2027-01-10', '10:00:00', '21:00:00', 'Exhibition Hall Grand City Convex', 'Jl. Walikota Mustajab No. 1, Ketabang, Kec. Genteng, Surabaya, Jawa Timur', 'published'),
(5, 3, 5, 'Surabaya Developers Year-End Meetup & Tech Talk', 'surabaya-developers-meetup-2026', 'Temu komunitas software engineer, UI/UX designer, dan mahasiswa informatika se-Jawa Timur membahas tren karier rekayasa perangkat lunak tahun 2027.', 'poster-surabaya-dev.svg', '2026-12-15', '18:30:00', '21:30:00', 'Koridor Co-Working Space Tunjungan', 'Gedung Siola Lt. 3, Jl. Tunjungan No. 1, Genteng, Surabaya, Jawa Timur', 'published'),
(6, 3, 3, 'Simposium Nasional Riset Data Science & IoT 2027', 'simposium-data-science-iot-2027', 'Forum presentasi makalah ilmiah dan pameran prototipe Internet of Things dari peneliti dan mahasiswa perguruan tinggi seluruh Indonesia.', 'poster-edutech.svg', '2027-01-24', '08:00:00', '16:00:00', 'Graha Sepuluh Nopember ITS', 'Kampus ITS Sukolilo, Surabaya, Jawa Timur', 'published');

INSERT INTO `ticket_categories` (`id`, `event_id`, `ticket_name`, `price`, `quota`, `reserved_qty`, `sold_qty`, `max_per_order`, `sale_start`, `sale_end`, `status`) VALUES
(1, 1, 'Early Bird Pass', 150000.00, 100, 0, 42, 4, '2026-11-01 00:00:00', '2026-12-19 23:59:59', 'active'),
(2, 1, 'Regular Conference', 250000.00, 200, 2, 68, 5, '2026-11-01 00:00:00', '2026-12-20 08:00:00', 'active'),
(3, 1, 'VIP Executive + Workshop', 450000.00, 50, 0, 19, 2, '2026-11-01 00:00:00', '2026-12-20 08:00:00', 'active'),
(4, 2, 'Festival Presale', 175000.00, 300, 0, 185, 4, '2026-11-10 00:00:00', '2026-12-26 23:59:59', 'active'),
(5, 2, 'Regular Standing', 250000.00, 500, 0, 142, 5, '2026-11-15 00:00:00', '2026-12-27 16:00:00', 'active'),
(6, 2, 'VIP Front Row Lounge', 550000.00, 80, 0, 34, 4, '2026-11-15 00:00:00', '2026-12-27 16:00:00', 'active'),
(7, 3, 'Student Pass (Mahasiswa)', 95000.00, 80, 0, 35, 3, '2026-11-05 00:00:00', '2026-12-17 23:59:59', 'active'),
(8, 3, 'Professional Pass', 200000.00, 60, 0, 22, 4, '2026-11-05 00:00:00', '2026-12-17 23:59:59', 'active'),
(9, 4, 'Daily Pass', 50000.00, 400, 0, 90, 6, '2026-11-20 00:00:00', '2027-01-10 20:00:00', 'active'),
(10, 4, 'All-Access Art + Voucher', 120000.00, 150, 0, 44, 4, '2026-11-20 00:00:00', '2027-01-10 20:00:00', 'active'),
(11, 5, 'Community Member Pass', 35000.00, 120, 0, 78, 2, '2026-11-15 00:00:00', '2026-12-15 17:00:00', 'active'),
(12, 6, 'Participant Listener', 125000.00, 200, 0, 30, 5, '2026-11-25 00:00:00', '2027-01-23 23:59:59', 'active'),
(13, 6, 'Paper Presenter', 350000.00, 60, 0, 15, 2, '2026-11-25 00:00:00', '2027-01-20 23:59:59', 'active');

INSERT INTO `event_officers` (`event_id`, `officer_id`, `assigned_at`) VALUES
(1, 4, '2026-12-01 09:00:00'),
(2, 4, '2026-12-01 09:05:00'),
(3, 4, '2026-12-01 09:10:00'),
(4, 4, '2026-12-01 09:15:00'),
(5, 4, '2026-12-01 09:20:00');

-- Sample Transaksi 1: Paid (Contoh persis PRD 11.1: 2x VIP @250.000 + Admin Fee 5.000 = 505.000)
INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `event_id`, `customer_name`, `customer_email`, `customer_phone`, `booking_date`, `subtotal`, `admin_fee`, `discount`, `total_amount`, `status`, `expired_at`) VALUES
(1, 'TKT-20261204-A91F01', 5, 2, 'Maleka Ghaniya', 'malekaghaniya0809@gmail.com', '085731890809', '2026-12-04 14:20:00', 500000.00, 5000.00, 0.00, 505000.00, 'Paid', '2026-12-04 14:35:00'),
(2, 'TKT-20261204-B72C18', 5, 1, 'Maleka Ghaniya', 'malekaghaniya0809@gmail.com', '085731890809', '2026-12-04 19:10:00', 450000.00, 5000.00, 0.00, 455000.00, 'Paid', '2026-12-04 19:25:00'),
(3, 'TKT-20261205-C38E90', 6, 3, 'Budi Santoso', 'budi.santoso@gmail.com', '081988776655', '2026-12-05 10:00:00', 190000.00, 5000.00, 0.00, 195000.00, 'Paid', '2026-12-05 10:15:00'),
(4, 'TKT-20261205-D54A12', 5, 1, 'Maleka Ghaniya', 'malekaghaniya0809@gmail.com', '085731890809', '2026-12-05 20:50:00', 500000.00, 5000.00, 0.00, 505000.00, 'Pending', '2026-12-31 23:59:00'),
(5, 'TKT-20261203-E11X09', 6, 2, 'Budi Santoso', 'budi.santoso@gmail.com', '081988776655', '2026-12-03 11:00:00', 175000.00, 5000.00, 0.00, 180000.00, 'Expired', '2026-12-03 11:15:00');

INSERT INTO `booking_items` (`id`, `booking_id`, `ticket_category_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 5, 2, 250000.00, 500000.00),
(2, 2, 3, 1, 450000.00, 450000.00),
(3, 3, 7, 2, 95000.00, 190000.00),
(4, 4, 2, 2, 250000.00, 500000.00),
(5, 5, 4, 1, 175000.00, 175000.00);

INSERT INTO `payments` (`id`, `booking_id`, `payment_reference`, `payment_method`, `amount`, `payment_status`, `paid_at`, `created_at`) VALUES
(1, 1, 'PAY-QRIS-20261204-0001', 'QRIS', 505000.00, 'Paid', '2026-12-04 14:22:15', '2026-12-04 14:20:05'),
(2, 2, 'PAY-VA-20261204-0002', 'Virtual Account', 455000.00, 'Paid', '2026-12-04 19:13:42', '2026-12-04 19:10:10'),
(3, 3, 'PAY-EWAL-20261205-0003', 'E-Wallet', 195000.00, 'Paid', '2026-12-05 10:04:19', '2026-12-05 10:00:12'),
(4, 4, 'PAY-QRIS-20261205-0004', 'QRIS', 505000.00, 'Pending', NULL, '2026-12-05 20:50:05'),
(5, 5, 'PAY-VA-20261203-0005', 'Virtual Account', 180000.00, 'Expired', NULL, '2026-12-03 11:00:08');

INSERT INTO `payment_logs` (`id`, `payment_id`, `gateway_event_id`, `payload`, `signature_valid`, `processed_at`) VALUES
(1, 1, 'GW-EVT-900101', '{"payment_reference":"PAY-QRIS-20261204-0001","status":"Paid","amount":505000,"channel":"QRIS"}', 1, '2026-12-04 14:22:15'),
(2, 2, 'GW-EVT-900102', '{"payment_reference":"PAY-VA-20261204-0002","status":"Paid","amount":455000,"channel":"BCA_VA"}', 1, '2026-12-04 19:13:42'),
(3, 3, 'GW-EVT-900103', '{"payment_reference":"PAY-EWAL-20261205-0003","status":"Paid","amount":195000,"channel":"GOPAY"}', 1, '2026-12-05 10:04:19');

INSERT INTO `e_tickets` (`id`, `booking_item_id`, `ticket_code`, `attendee_name`, `attendee_email`, `qr_token`, `status`, `issued_at`) VALUES
(1, 1, 'ETK-SW26-0001A', 'Maleka Ghaniya', 'malekaghaniya0809@gmail.com', 'tkt_qr_9f8a7b6c5d4e3f2a1b0c9d8e7f6a5b4c3d2e1f0a9b8c7d6e5f4a3b2c1d0e9f01', 'Valid', '2026-12-04 14:22:16'),
(2, 1, 'ETK-SW26-0001B', 'Maleka Ghaniya (Guest)', 'malekaghaniya0809@gmail.com', 'tkt_qr_1a2b3c4d5e6f7a8b9c0d1e2f3a4b5c6d7e8f9a0b1c2d3e4f5a6b7c8d9e0f1a02', 'Valid', '2026-12-04 14:22:16'),
(3, 2, 'ETK-AI26-0002A', 'Maleka Ghaniya', 'malekaghaniya0809@gmail.com', 'tkt_qr_7c6d5e4f3a2b1c0d9e8f7a6b5c4d3e2f1a0b9c8d7e6f5a4b3c2d1e0f9a8b7c03', 'Used', '2026-12-04 19:13:43'),
(4, 3, 'ETK-CI26-0003A', 'Budi Santoso', 'budi.santoso@gmail.com', 'tkt_qr_4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e04', 'Used', '2026-12-05 10:04:20'),
(5, 3, 'ETK-CI26-0003B', 'Siti Rahma', 'budi.santoso@gmail.com', 'tkt_qr_5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f05', 'Valid', '2026-12-05 10:04:20');

INSERT INTO `check_ins` (`id`, `e_ticket_id`, `officer_id`, `checkin_time`, `status`, `notes`) VALUES
(1, 3, 4, '2026-12-05 08:15:22', 'success', 'Check-in berhasil pada Gate VIP Ballroom'),
(2, 4, 4, '2026-12-05 08:42:10', 'success', 'Check-in berhasil pada Meja Registrasi Auditorium ITS');

INSERT INTO `activity_logs` (`user_id`, `activity`, `description`, `ip_address`, `created_at`) VALUES
(1, 'SYSTEM_INIT', 'Inisialisasi skema database TIKETIN v1.0 dan konfigurasi RBAC selesai.', '127.0.0.1', '2026-12-04 08:00:00'),
(3, 'CREATE_EVENT', 'Mempublikasikan acara Indonesia AI & Cloud Engineering Summit 2026.', '127.0.0.1', '2026-12-04 09:30:00'),
(2, 'CREATE_EVENT', 'Mempublikasikan acara SoundWave Nusantara Music Fest 2026.', '127.0.0.1', '2026-12-04 10:15:00'),
(5, 'CREATE_BOOKING', 'Membuat booking TKT-20261204-A91F01 (Rp505.000) untuk SoundWave Nusantara.', '127.0.0.1', '2026-12-04 14:20:00'),
(5, 'PAYMENT_VERIFIED', 'Pembayaran PAY-QRIS-20261204-0001 terverifikasi otomatis; 2 E-Ticket diterbitkan.', '127.0.0.1', '2026-12-04 14:22:15'),
(4, 'QR_CHECKIN', 'Ticket Officer memvalidasi QR tiket ETK-AI26-0002A (Status -> Used).', '127.0.0.1', '2026-12-05 08:15:22');
