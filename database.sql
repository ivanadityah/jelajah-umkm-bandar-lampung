CREATE DATABASE IF NOT EXISTS jelajah_umkm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jelajah_umkm;

CREATE TABLE IF NOT EXISTS categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 slug VARCHAR(120) NOT NULL UNIQUE,
 sort_order INT NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS umkm (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 category_id INT UNSIGNED NULL,
 name VARCHAR(180) NOT NULL,
 slug VARCHAR(200) NOT NULL UNIQUE,
 summary VARCHAR(280) NOT NULL DEFAULT '',
 description TEXT NULL,
 products VARCHAR(500) NULL,
 region VARCHAR(100) NOT NULL DEFAULT '',
 public_address VARCHAR(255) NULL,
 whatsapp VARCHAR(40) NULL,
 hours VARCHAR(180) NULL,
 map_url VARCHAR(500) NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 location_permission ENUM('none','area','exact','service_point') NOT NULL DEFAULT 'none',
 location_verified TINYINT(1) NOT NULL DEFAULT 0,
 status ENUM('draft','pending','published','needs_confirmation','hidden','rejected') NOT NULL DEFAULT 'draft',
 is_demo TINYINT(1) NOT NULL DEFAULT 0,
 is_featured TINYINT(1) NOT NULL DEFAULT 0,
 cover_emoji VARCHAR(12) NOT NULL DEFAULT '✦',
 cover_tone VARCHAR(40) NOT NULL DEFAULT 'coffee',
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_umkm_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 INDEX idx_umkm_public (status,is_demo), INDEX idx_umkm_region (region)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS submissions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 business_name VARCHAR(180) NOT NULL,
 owner_name VARCHAR(140) NOT NULL,
 category_id INT UNSIGNED NULL,
 products VARCHAR(500) NULL,
 region VARCHAR(100) NULL,
 public_address VARCHAR(255) NULL,
 contact VARCHAR(180) NOT NULL,
 description TEXT NULL,
 location_permission ENUM('area','exact','service_point') NOT NULL DEFAULT 'area',
 status ENUM('pending','reviewing','approved','rejected') NOT NULL DEFAULT 'pending',
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_submission_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 INDEX idx_submission_queue (status,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS corrections (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 profile_slug VARCHAR(200) NOT NULL,
 details TEXT NOT NULL,
 contact VARCHAR(180) NULL,
 status ENUM('pending','reviewing','applied','rejected') NOT NULL DEFAULT 'pending',
 created_at DATETIME NOT NULL,
 INDEX idx_correction_queue (status,created_at),
 INDEX idx_correction_profile (profile_slug)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (name,slug,sort_order) VALUES
('Kuliner & camilan','kuliner-camilan',1),('Kopi & minuman','kopi-minuman',2),('Kue & jajanan','kue-jajanan',3),
('Kerajinan','kerajinan',4),('Pertanian segar','pertanian-segar',5),('Jasa','jasa',6),('Kebutuhan rumah','kebutuhan-rumah',7);

-- Profil berikut hanya contoh untuk meninjau tampilan. Semua disimpan sebagai draft demo,
-- tanpa nomor kontak dan tanpa pin peta. Verifikasi serta izin pemilik dibutuhkan sebelum publikasi.
INSERT IGNORE INTO umkm (category_id,name,slug,summary,description,products,region,status,is_demo,cover_emoji,cover_tone,location_permission,location_verified) VALUES
((SELECT id FROM categories WHERE slug='pertanian-segar'),'Kebun Hidroponik Segar Sejahtera','kebun-hidroponik-segar','Sayuran hidroponik segar dari kawasan Rajabasa, Bandar Lampung.','Contoh profil untuk pratinjau katalog. Deskripsi, status usaha, kontak, foto, dan izin publikasi perlu dikonfirmasi pemilik.','Selada, pakcoy, kale, bayam merah','Rajabasa','draft',1,'🥬','greens','area',0),
((SELECT id FROM categories WHERE slug='kuliner-camilan'),'Keripik Pisang Mahkota Lampung','keripik-pisang-mahkota','Keripik pisang dengan aneka pilihan rasa, dibuat oleh usaha lokal Lampung.','Contoh profil untuk pratinjau katalog. Deskripsi, status usaha, kontak, foto, dan izin publikasi perlu dikonfirmasi pemilik.','Keripik pisang aneka rasa','Tanjungkarang Barat','draft',1,'🍌','banana','area',0),
((SELECT id FROM categories WHERE slug='kopi-minuman'),'Kopi Robusta Kemiling Harum','kopi-robusta-kemiling','Kopi robusta Lampung, dari kebun lokal hingga seduhan di rumah.','Contoh profil untuk pratinjau katalog. Deskripsi, status usaha, kontak, foto, dan izin publikasi perlu dikonfirmasi pemilik.','Kopi robusta sangrai dan bubuk','Kemiling','draft',1,'☕','coffee','area',0),
((SELECT id FROM categories WHERE slug='kue-jajanan'),'Kallista Cookies','kallista-cookies','Aneka kue, jajanan pasar, dan snackbox untuk berbagai suasana.','Contoh profil untuk pratinjau katalog. Deskripsi, status usaha, kontak, foto, dan izin publikasi perlu dikonfirmasi pemilik.','Kue, jajanan pasar, snackbox','Tanjung Karang','draft',1,'🍪','cookie','area',0),
((SELECT id FROM categories WHERE slug='kue-jajanan'),'Puspa Home Snack','puspa-home-snack','Jajanan pasar dan kue tradisional yang akrab di meja keluarga.','Contoh profil untuk pratinjau katalog. Deskripsi, status usaha, kontak, foto, dan izin publikasi perlu dikonfirmasi pemilik.','Jajanan pasar dan kue tradisional','Kemiling','draft',1,'🥮','snack','area',0);
