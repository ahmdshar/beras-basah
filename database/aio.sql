-- Database untuk website Pulau Beras Basah
-- Cara pakai: phpMyAdmin > tab Import > pilih file ini.
-- Aman dijalankan ulang (tidak menghapus data yang sudah ada).

CREATE DATABASE IF NOT EXISTS aio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aio;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel utama (CRUD): informasi wisata yang dikelola admin
CREATE TABLE IF NOT EXISTS informasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  ringkasan VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL,
  gambar VARCHAR(255) DEFAULT NULL,
  kredit_foto VARCHAR(150) DEFAULT NULL,
  status ENUM('publish','draft') NOT NULL DEFAULT 'publish',
  created_by INT DEFAULT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  KEY idx_status_kategori (status, kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun admin awal. Username: admin | Password: Admin@123 (disimpan sebagai hash bcrypt)
-- Jika username/email sudah ada, baris ini dilewati.
INSERT IGNORE INTO users (username, email, password, nama_lengkap) VALUES
('admin', 'admin@gmail.com', '$2y$10$nHYQzly2H2KWyg.B08n3gODFpHWe.CTKysHBnQrDQOJT5FUpW0Q8S', 'Administrator Website');

-- Data contoh (hanya diisi bila tabel informasi masih kosong)
INSERT INTO informasi (judul, kategori, ringkasan, isi, status, created_at, updated_at)
SELECT * FROM (
  SELECT 'Pantai dan Laut' AS judul, 'Destinasi' AS kategori,
    'Pantai berpasir cerah dan pemandangan laut terbuka yang menjadi daya tarik utama pulau.' AS ringkasan,
    'Pulau Beras Basah dikenal dengan pantai berpasir cerah dan pemandangan laut terbuka. Suasana pesisir menjadi daya tarik bagi pengunjung yang ingin bersantai, menikmati pemandangan, atau mengabadikan momen.' AS isi,
    'publish' AS status, NOW() AS created_at, NOW() AS updated_at
  UNION ALL
  SELECT 'Mercusuar dan Area Pulau', 'Destinasi',
    'Mercusuar di area pantai dan pepohonan kelapa membentuk lanskap khas pulau kecil.',
    'Salah satu bagian yang mudah dikenali dari pulau ini adalah mercusuar di area pantai. Di sekitar pulau juga terdapat pepohonan kelapa dan area pesisir yang membentuk lanskap khas pulau kecil.',
    'publish', NOW(), NOW()
  UNION ALL
  SELECT 'Lokasi Pulau Beras Basah', 'Destinasi',
    'Berada di perairan Selat Makassar, wilayah Kota Bontang, Kalimantan Timur.',
    'Pulau Beras Basah berada di perairan Selat Makassar dan secara administratif termasuk wilayah Kota Bontang, Provinsi Kalimantan Timur.',
    'publish', NOW(), NOW()
  UNION ALL
  SELECT 'Asal-usul Nama Beras Basah', 'Sejarah',
    'Cerita rakyat tentang kapal pengangkut beras yang karam dan hamparan pasir putih.',
    'Salah satu cerita rakyat yang dikenal masyarakat menyebutkan bahwa dahulu terdapat kapal pengangkut bahan makanan, termasuk beras, yang karam di sekitar perairan Bontang. Muatan beras tersebut kemudian dikaitkan dengan hamparan pasir putih yang terlihat seperti beras. Karena berada di tengah laut dan selalu dikelilingi air, tempat itu disebut Beras Basah.',
    'publish', NOW(), NOW()
  UNION ALL
  SELECT 'Cerita Rakyat dan Penjelasan Alam', 'Sejarah',
    'Legenda kapal beras bukan catatan sejarah pasti; pulau juga dijelaskan lewat proses alam.',
    'Cerita kapal pembawa beras merupakan legenda atau cerita rakyat, bukan catatan sejarah yang dapat dipastikan sebagai peristiwa nyata. Dalam pemberitaan Bontang Post pada 12 Oktober 2018, seorang staf Dinas Ketahanan Pangan, Perikanan, dan Pertanian Bontang menjelaskan bahwa kemunculan pulau diperkirakan berkaitan dengan pergerakan dan pengendapan pasir akibat gelombang laut.\n\nDengan demikian, asal-usul nama pulau dapat diceritakan sebagai bagian dari cerita rakyat setempat, sementara proses terbentuknya pulau juga dapat dijelaskan melalui fenomena alam.',
    'publish', NOW(), NOW()
  UNION ALL
  SELECT 'Menjadi Destinasi Wisata Bontang', 'Sejarah',
    'Dari pulau pasir menjadi salah satu ikon wisata bahari Kota Bontang.',
    'Seiring waktu, Pulau Beras Basah dikenal sebagai salah satu ikon wisata bahari Kota Bontang. Keindahan pantai, pemandangan laut, dan keberadaan mercusuar menjadikan pulau ini dikenal oleh masyarakat serta wisatawan yang berkunjung ke Bontang.',
    'publish', NOW(), NOW()
) AS data_awal
WHERE NOT EXISTS (SELECT 1 FROM informasi);
