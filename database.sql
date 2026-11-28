-- Database: green_passenger_hub
-- Studi Kasus: Bandara Internasional Soekarno-Hatta (CGK)
-- Pembagian Terminal Terbaru (Update Operasional 2025 - 2026):
-- Terminal 1B, Terminal 1C, Terminal 2D, Terminal 2E, Terminal 2F, dan Terminal 3

CREATE DATABASE IF NOT EXISTS `green_passenger_hub`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `green_passenger_hub`;

DROP TABLE IF EXISTS `impact_logs`;
DROP TABLE IF EXISTS `transport_guides`;
DROP TABLE IF EXISTS `green_facilities`;
DROP TABLE IF EXISTS `airlines`;

-- 1. Tabel direktori maskapai, terminal, titik jemput, dan panduan transit hijau
CREATE TABLE `airlines` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `airline_name` VARCHAR(100) NOT NULL,
    `airline_code` VARCHAR(15) NOT NULL,
    `terminal_code` VARCHAR(20) NOT NULL,
    `flight_type` VARCHAR(50) NOT NULL,
    `pickup_zone` VARCHAR(150) NOT NULL,
    `transit_guide` TEXT NOT NULL,
    INDEX `idx_airline_terminal` (`terminal_code`),
    INDEX `idx_airline_code` (`airline_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel direktori fasilitas bandara (ramah lingkungan & layanan penumpang)
CREATE TABLE `green_facilities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `terminal_code` VARCHAR(20) NOT NULL,
    `facility_type` ENUM('Water Refill', 'Charging Point', 'Waste Sorting', 'Public Transit', 'Layanan Penumpang') NOT NULL,
    `facility_name` VARCHAR(120) NOT NULL,
    `location_detail` VARCHAR(180) NOT NULL,
    `status` ENUM('Aktif', 'Ramai', 'Perawatan') NOT NULL DEFAULT 'Aktif',
    INDEX `idx_facility_terminal` (`terminal_code`),
    INDEX `idx_facility_type` (`facility_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel panduan transportasi menuju & pulang dari Bandara Soekarno-Hatta
CREATE TABLE `transport_guides` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `mode_name` VARCHAR(100) NOT NULL,
    `category` ENUM('Kereta', 'Bus', 'Antar-Terminal', 'Taksi & Daring', 'Pribadi') NOT NULL,
    `direction` ENUM('Menuju Bandara', 'Pulang dari Bandara', 'Keduanya') NOT NULL DEFAULT 'Keduanya',
    `coverage_area` VARCHAR(220) NOT NULL,
    `terminal_access` VARCHAR(180) NOT NULL,
    `departure_guide` TEXT NOT NULL,
    `arrival_guide` TEXT NOT NULL,
    `estimated_time` VARCHAR(80) NOT NULL,
    `estimated_fare` VARCHAR(90) NOT NULL,
    `eco_note` VARCHAR(180) NOT NULL,
    INDEX `idx_transport_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel log simulasi penghematan emisi CO2 dan pengurangan botol plastik
CREATE TABLE `impact_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `log_date` DATE NOT NULL,
    `passenger_name` VARCHAR(100) NOT NULL DEFAULT 'Pengunjung',
    `terminal_code` VARCHAR(20) NOT NULL,
    `transport_mode` VARCHAR(80) NOT NULL,
    `distance_km` DECIMAL(6,2) NOT NULL,
    `refill_bottles` INT NOT NULL DEFAULT 0,
    `co2_saved_kg` DECIMAL(8,2) NOT NULL,
    `plastic_saved_g` DECIMAL(8,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_impact_date` (`log_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Data: Maskapai Soekarno-Hatta (Update Lengkap 2025/2026)
INSERT INTO `airlines` (`airline_name`, `airline_code`, `terminal_code`, `flight_type`, `pickup_zone`, `transit_guide`) VALUES
-- TERMINAL 1B (Domestik)
('Lion Air (Domestik)', 'JT', 'Terminal 1B', 'Domestik', 'Area Penjemputan Kedatangan 1B (Jalur Penjemputan T1B)', 'Pindah dari T1A ke T1B (Nov 2025). Gunakan Skytrain Stasiun Terminal 1 menuju KA Bandara atau Shelter Bus DAMRI T1.'),
('Sriwijaya Air', 'SJ', 'Terminal 1B', 'Domestik', 'Area Kedatangan 1B (Selasar Kedatangan T1B)', 'Beroperasi di T1B (Nov 2025). Akses Skytrain gratis antar-terminal & Shuttle Bus bandara dari pelataran T1.'),
('NAM Air', 'IN', 'Terminal 1B', 'Domestik', 'Area Kedatangan 1B (Selasar Kedatangan T1B)', 'Tersedia akses Skytrain Stasiun Terminal 1 & Shelter Bus DAMRI / Transjabodetabek di area Terminal 1.'),
('Airfast Indonesia', 'FS', 'Terminal 1B', 'Domestik / Charter', 'Area Kedatangan 1B Terminal 1', 'Terhubung ke Stasiun Skytrain Terminal 1 dan halte bus pengumpan bandara.'),

-- TERMINAL 1C (Domestik - Hasil Revitalisasi)
('Citilink (Domestik)', 'QG', 'Terminal 1C', 'Domestik', 'Area Penjemputan Kedatangan 1C (Selasar Baru T1C)', 'Pindah penuh ke T1C (Nov 2025). Tersedia koneksi langsung ke Skytrain Stasiun Terminal 1 & Shelter DAMRI T1C.'),

-- TERMINAL 2D (Domestik)
('Batik Air (Domestik)', 'ID', 'Terminal 2D', 'Domestik', 'Curbside Kedatangan 2D (Gate 2D-1 s/d 2D-3)', 'Terhubung ke Stasiun Skytrain Terminal 2; jalan kaki 5 menit ke Shelter Bus DAMRI T2 & zona jemput daring Gedung Parkir T2.'),
('BBN Airlines Indonesia', '7B', 'Terminal 2D', 'Domestik', 'Curbside Kedatangan 2D', 'Akses langsung ke Stasiun Skytrain Terminal 2 menuju Stasiun KA Bandara atau Terminal 1 & 3.'),

-- TERMINAL 2E (Domestik)
('Super Air Jet', 'IU', 'Terminal 2E', 'Domestik', 'Curbside Kedatangan 2E (Pilar Kedatangan 2E)', 'Beroperasi di T2E. Gunakan Skytrain Stasiun Terminal 2 menuju KA Bandara atau Shelter Bus DAMRI di pelataran T2.'),
('Indonesia AirAsia (Domestik)', 'QZ', 'Terminal 2E', 'Domestik', 'Area Kedatangan 2E & Online Transport Hub T2', 'Rute domestik AirAsia beroperasi di T2E; tersedia titik jemput resmi transportasi daring di Gedung Parkir T2 & Skytrain T2.'),

-- TERMINAL 2F (Internasional LCC & Umrah)
('Indonesia AirAsia / AirAsia (Internasional)', 'QZ / AK', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F & Gedung Parkir T2', 'Rute internasional AirAsia dilayani di T2F. Gunakan Skytrain Stasiun T2 ke KA Bandara atau zona jemput daring Gedung Parkir T2.'),
('Citilink (Internasional)', 'QG', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F', 'Penerbangan internasional Citilink beroperasi di T2F dengan akses ke Stasiun Skytrain T2 & Shelter DAMRI T2.'),
('Lion Air / Thai Lion Air (Internasional)', 'JT / SL', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F', 'Penerbangan internasional Lion Group di T2F terhubung langsung ke Skytrain Stasiun T2 & Bus DAMRI Terminal 2.'),
('Batik Air / Batik Air Malaysia (Internasional)', 'ID / OD', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F', 'Tersedia akses Skytrain Stasiun T2 menuju Stasiun KA Bandara serta titik jemput resmi transportasi daring di Gedung Parkir T2.'),
('Cebu Pacific', '5J', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F', 'Terhubung ke Stasiun Skytrain Terminal 2 menuju Stasiun KA Bandara serta layanan Bus DAMRI T2.'),
('IndiGo', '6E', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F', 'Akses ke Skytrain Terminal 2 dan zona jemput resmi transportasi daring di Gedung Parkir Terminal 2.'),
('Jetstar Asia', '3K', 'Terminal 2F', 'Internasional', 'Area Kedatangan Internasional 2F', 'Akses cepat ke Skytrain Terminal 2 dan titik jemput resmi taksi/ojek daring di Gedung Parkir T2.'),

-- TERMINAL 3 (Domestik Full-Service & Internasional Utama)
('Garuda Indonesia', 'GA', 'Terminal 3', 'Domestik & Internasional', 'Gate 1 - Gate 3 Kedatangan Domestik / Gate 4 Internasional T3', 'Akses langsung ke Stasiun Skytrain Terminal 3 (menuju Stasiun KA Bandara) & Terminal Bus DAMRI di lantai dasar.'),
('Pelita Air', 'IP', 'Terminal 3', 'Domestik & Internasional', 'Gate 1 Kedatangan Domestik / Area Internasional T3', 'Tersedia Shelter Bus DAMRI di lantai dasar kedatangan T3 dan titik jemput resmi transportasi daring di Gedung Parkir T3.'),
('TransNusa', '8B', 'Terminal 3', 'Domestik & Internasional', 'Area Kedatangan Domestik / Internasional T3', 'Terhubung langsung ke Stasiun Skytrain Terminal 3 (menuju KA Bandara) & Shelter Bus DAMRI lantai dasar T3.'),
('Air China', 'CA', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung Stasiun Skytrain Terminal 3 menuju Stasiun KA Bandara & Terminal Bus DAMRI lantai dasar T3.'),
('China Eastern Airlines', 'MU', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 (menuju KA Bandara BNI City/Manggarai) & Shelter Bus DAMRI T3.'),
('China Southern Airlines', 'CZ', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Stasiun Terminal 3 ke Stasiun KA Bandara atau titik jemput taksi listrik/daring di Gedung Parkir T3.'),
('XiamenAir', 'MF', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung ke Skytrain Stasiun Terminal 3 & Shelter Bus DAMRI / Transjabodetabek di lantai dasar kedatangan.'),
('Hainan Airlines', 'HU', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Tersedia koneksi Skytrain ke Stasiun KA Bandara serta area jemput resmi transportasi daring di Gedung Parkir T3.'),
('Juneyao Air', 'HO', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 dan layanan Bus DAMRI rute Jabodetabek di lantai dasar T3.'),
('Loong Air', 'GJ', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Stasiun Terminal 3 untuk menuju Stasiun KA Bandara atau Terminal 1 & Terminal 2.'),
('Lucky Air', '8L', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses jalan kaki menuju Stasiun Skytrain Terminal 3 & Shelter Bus DAMRI di lantai dasar kedatangan.'),
('Shandong Airlines', 'SC', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 (menuju Stasiun KA Bandara) & area parkir transportasi umum T3.'),
('Shenzhen Airlines', 'ZH', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung ke Stasiun Skytrain Terminal 3 & layanan Bus DAMRI di lantai dasar T3.'),
('Spring Airlines', '9C', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Terminal 3 menuju KA Bandara atau Shelter Bus DAMRI di lantai dasar kedatangan.'),
('Air Macau', 'NX', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung langsung ke Stasiun Skytrain Terminal 3 dan titik jemput transportasi daring Gedung Parkir T3.'),
('Cathay Pacific', 'CX', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses jalan kaki menuju Stasiun Skytrain Terminal 3 untuk koneksi ke Kereta Bandara Soekarno-Hatta.'),
('China Airlines', 'CI', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Tersedia koneksi Skytrain Terminal 3 menuju Stasiun KA Bandara & Terminal Bus lantai dasar T3.'),
('EVA Air', 'BR', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung Stasiun Skytrain Terminal 3 & Shelter Bus DAMRI / EV Shuttle di lantai dasar T3.'),
('Starlux Airlines', 'JX', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 (menuju Stasiun KA Bandara) & zona jemput Gedung Parkir T3.'),
('Japan Airlines (JAL)', 'JL', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Stasiun Terminal 3 menuju Stasiun KA Bandara (rute Duri / BNI City / Manggarai).'),
('All Nippon Airways (ANA)', 'NH', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung ke Stasiun Skytrain Terminal 3 (menuju KA Bandara) & Shelter Bus DAMRI lantai dasar.'),
('Korean Air', 'KE', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Tersedia Shelter Bus DAMRI di lantai dasar T3 dan akses Skytrain antar-terminal gratis.'),
('Asiana Airlines', 'OZ', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 & titik jemput transportasi umum di lantai dasar T3.'),
('T\'way Air', 'TW', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung ke Stasiun Skytrain Terminal 3 & Shelter Bus DAMRI rute Jakarta/Jabodetabek.'),
('Singapore Airlines', 'SQ', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Stasiun Terminal 3 menuju Stasiun KA Bandara atau taksi listrik/Bus DAMRI di lantai dasar.'),
('Scoot', 'TR', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3 (Pindah ke T3 Apr 2026)', 'Pindah dari T2F ke T3 sejak 20 Apr 2026. Terhubung ke Skytrain Stasiun T3 (ke KA Bandara) & Bus DAMRI lantai dasar.'),
('Malaysia Airlines', 'MH', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung Skytrain T3 serta halte Bus DAMRI & Transjabodetabek di lantai dasar kedatangan.'),
('Thai Airways International', 'TG', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 menuju Stasiun KA Bandara & Terminal Bus lantai dasar T3.'),
('Vietnam Airlines', 'VN', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses jalan kaki menuju Stasiun Skytrain Terminal 3 & Shelter Bus DAMRI di lantai dasar.'),
('VietJet Air', 'VJ', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3 (Pindah ke T3 Agu 2026)', 'Pindah dari T2F ke T3 sejak 17 Agu 2026. Akses langsung ke Skytrain T3 & Shelter Bus DAMRI lantai dasar.'),
('Philippine Airlines', 'PR', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 dan layanan Bus DAMRI / taksi listrik di lantai dasar.'),
('Royal Brunei Airlines', 'BI', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung Stasiun Skytrain Terminal 3 menuju Stasiun KA Bandara & Gedung Parkir T3.'),
('Emirates', 'EK', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Tersedia koneksi Skytrain ke Stasiun KA Bandara dan jalur EV Shuttle / transportasi umum di lantai dasar T3.'),
('Etihad Airways', 'EY', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung langsung ke Stasiun Skytrain Terminal 3 & layanan Bus DAMRI di lantai dasar kedatangan.'),
('Qatar Airways', 'QR', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 dan layanan Bus DAMRI rute pusat kota tanpa macet.'),
('Saudia (Saudi Arabian Airlines)', 'SV', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses ke Stasiun Skytrain Terminal 3 serta area penjemputan Bus DAMRI & rombongan di lantai dasar T3.'),
('Oman Air', 'WY', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Stasiun Terminal 3 menuju Stasiun KA Bandara atau Terminal Bus lantai dasar T3.'),
('Turkish Airlines', 'TK', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 & titik jemput transportasi daring di Gedung Parkir T3.'),
('EgyptAir', 'MS', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung Stasiun Skytrain Terminal 3 menuju KA Bandara & Shelter Bus DAMRI lantai dasar.'),
('Ethiopian Airlines', 'ET', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 & halte transportasi umum di lantai dasar kedatangan T3.'),
('Uzbekistan Airways', 'HY', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses Skytrain Terminal 3 menuju Stasiun KA Bandara serta layanan Bus DAMRI di lantai dasar.'),
('SriLankan Airlines', 'UL', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Gunakan Skytrain Stasiun Terminal 3 untuk koneksi ke Kereta Bandara atau bus antar-kota.'),
('KLM Royal Dutch Airlines', 'KL', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Terhubung ke Stasiun Skytrain Terminal 3 (menuju Stasiun KA Bandara) & layanan EV/DAMRI lantai dasar.'),
('Qantas', 'QF', 'Terminal 3', 'Internasional', 'Gate Kedatangan Internasional T3', 'Akses langsung Stasiun Skytrain Terminal 3 menuju KA Bandara serta zona jemput Gedung Parkir T3.');

-- Seed Data: Fasilitas Bandara (Ramah Lingkungan & Layanan Penumpang)
INSERT INTO `green_facilities` (`terminal_code`, `facility_type`, `facility_name`, `location_detail`, `status`) VALUES
('Terminal 1B', 'Water Refill', 'Kran Air Siap Minum & Refill T1B', 'Ruang Tunggu Keberangkatan Gate B2 & Dekat Toilet Utama', 'Aktif'),
('Terminal 1B', 'Public Transit', 'Shelter Skytrain & Bus DAMRI T1', 'Selasar Penghubung Utama Terminal 1A - 1B', 'Aktif'),
('Terminal 1B', 'Layanan Penumpang', 'Mushola, Nursery & Pusat Informasi T1B', 'Area Check-in Hall & Koridor Kedatangan 1B', 'Aktif'),
('Terminal 1C', 'Water Refill', 'Water Refill Station Revitalisasi T1C', 'Area Boarding Lounge Terminal 1C', 'Aktif'),
('Terminal 1C', 'Waste Sorting', 'Drop Box Pilah Sampah & Botol T1C', 'Pintu Masuk Check-in Hall Terminal 1C', 'Aktif'),
('Terminal 1C', 'Layanan Penumpang', 'Area Tunggu Nyaman & Free Wi-Fi T1C', 'Boarding Lounge Baru & Area Kedatangan 1C', 'Aktif'),
('Terminal 2D', 'Water Refill', 'Water Refill Station T2D', 'Koridor Keberangkatan Dekat Gate D2', 'Aktif'),
('Terminal 2D', 'Charging Point', 'Solar & Grid Charging Corner T2D', 'Area Tunggu Kedatangan 2D & Ruang Transit', 'Ramai'),
('Terminal 2D', 'Layanan Penumpang', 'Pusat Informasi, Mushola & Klinik T2D', 'Lantai Keberangkatan & Selasar Kedatangan 2D', 'Aktif'),
('Terminal 2E', 'Water Refill', 'Drinking Water Station T2E', 'Ruang Tunggu Gate E2 & Area Transit', 'Aktif'),
('Terminal 2E', 'Waste Sorting', 'Tempat Sampah Terpilah 3 Warna T2E', 'Area Check-in & Ruang Tunggu Gate E1 - E4', 'Perawatan'),
('Terminal 2E', 'Layanan Penumpang', 'Mushola, Ruang Laktasi & Charger Area T2E', 'Dekat Boarding Gate E3 & Kedatangan 2E', 'Aktif'),
('Terminal 2F', 'Public Transit', 'Hub Skytrain & Jemput Daring T2', 'Lantai Dasar Gedung Parkir & Stasiun Skytrain Terminal 2', 'Aktif'),
('Terminal 2F', 'Charging Point', 'Charging Lounge Keberangkatan T2F', 'Boarding Lounge Internasional Gate F2 - F4', 'Aktif'),
('Terminal 2F', 'Layanan Penumpang', 'Meja Informasi Internasional & Money Changer T2F', 'Area Kedatangan Internasional 2F & Imigrasi', 'Aktif'),
('Terminal 3', 'Water Refill', 'Drinking Water Fountain & Refill T3', 'Area Gate 11, Gate 14, dan Kedatangan Domestik', 'Aktif'),
('Terminal 3', 'Charging Point', 'Free Device Charging Lounge T3', 'Boarding Lounge Gate 12 & Gate 17', 'Ramai'),
('Terminal 3', 'Waste Sorting', 'Smart Reverse Vending & Pilah Sampah T3', 'Dekat Food Court Kedatangan Domestik T3', 'Aktif'),
('Terminal 3', 'Public Transit', 'Stasiun Skytrain & Hub KA Bandara T3', 'Lantai 2 Penghubung Gedung Parkir & Terminal 3', 'Aktif'),
('Terminal 3', 'Layanan Penumpang', 'Customer Care, Free Wi-Fi, Mushola & Nursery T3', 'Tersedia di Lantai Keberangkatan & Kedatangan Domestik/Internasional T3', 'Aktif');

-- Seed Data: Panduan Transportasi Menuju & Pulang dari Bandara
INSERT INTO `transport_guides` (`mode_name`, `category`, `direction`, `coverage_area`, `terminal_access`, `departure_guide`, `arrival_guide`, `estimated_time`, `estimated_fare`, `eco_note`) VALUES
(
    'Kereta Bandara Soekarno-Hatta (KAI Bandara)',
    'Kereta',
    'Keduanya',
    'Manggarai, BNI City (Sudirman), Duri, Rawa Buaya, Batu Ceper (termasuk ekstensi rute Bogor & Depok Baru)',
    'Stasiun KA Bandara Soetta (terhubung langsung ke T1, T2, dan T3 via Skytrain gratis)',
    'Naik dari Stasiun Manggarai, BNI City, Duri, Rawa Buaya, atau Batu Ceper (tiket via aplikasi Access by KAI / mesin stasiun). Setibanya di Stasiun Bandara, lanjut naik Skytrain gratis ke Terminal 1, 2, atau 3.',
    'Dari area kedatangan T1, T2, atau T3, ikuti petunjuk arah "Skytrain / Kereta Bandara", naik Skytrain gratis turun di Stasiun KA Bandara, lalu beli tiket atau pindai QR menuju kota tujuan.',
    '45 - 55 menit (bebas macet)',
    'Rp 35.000 - Rp 70.000 (Promo Bogor Rp 85.000)',
    'Transportasi massal rel tercepat & bebas macet; hemat ~0,14 kg CO2/km dibanding mobil pribadi.'
),
(
    'Bus DAMRI Bandara (Pemadu Moda)',
    'Bus',
    'Keduanya',
    'Stasiun Gambir, Blok M, Stasiun KCIC Halim, Kemayoran, Rawamangun, Thamrin City, Lebak Bulus, Pasar Minggu, Pulo Gebang, Ciputat, Bekasi, Bogor, Tangerang',
    'Shelter / Counter DAMRI di Area Kedatangan Terminal 1, Terminal 2F, dan Lantai Dasar Terminal 3',
    'Berangkat dari pool/halte DAMRI terdekat di Jabodetabek (tiket bisa dibeli di tempat atau aplikasi DAMRI). Bus akan menurunkan penumpang langsung di pelataran keberangkatan Terminal 1, 2, dan 3.',
    'Keluar dari pintu kedatangan T1, T2, atau T3 lalu menuju Shelter/Loket Bus DAMRI resmi (Lantai Dasar T3 / pelataran T1 & T2). Pilih tujuan rute Anda dan bayar via QRIS/e-money atau aplikasi.',
    '50 - 90 menit (tergantung lalu lintas)',
    'Rp 60.000 - Rp 95.000',
    'Menggantikan puluhan mobil pribadi ke bandara; cocok untuk penumpang dengan bagasi besar.'
),
(
    'Bus JA Connexion & Transjabodetabek',
    'Bus',
    'Keduanya',
    'Pusat perbelanjaan & kawasan pemukiman: BSD City, Summarecon Serpong, Summarecon Bekasi, Mall Taman Anggrek, Plaza Senayan, Pondok Indah, Kota Wisata',
    'Shelter Bus Terpadu Terminal 1, Terminal 2, dan Lantai Dasar Terminal 3',
    'Naik dari titik keberangkatan JA Connexion di mal atau kawasan residensial mitra di Jabodetabek menuju area keberangkatan Terminal 1, 2, atau 3.',
    'Menuju shelter bus di lantai dasar kedatangan T3 atau pelataran T1/T2, lalu cari papan rute JA Connexion (Perum PPD / Sinar Jaya / Big Bird) sesuai area tujuan pulang.',
    '60 - 100 menit',
    'Rp 35.000 - Rp 80.000',
    'Alternatif bus nyaman langsung ke kawasan hunian & pusat kota tanpa perlu transit berkali-kali.'
),
(
    'Skytrain (Kalayang) & Shuttle Bus Antar-Terminal',
    'Antar-Terminal',
    'Keduanya',
    'Seluruh kawasan internal Bandara Soekarno-Hatta: Terminal 1 (1B/1C) <-> Terminal 2 (2D/2E/2F) <-> Terminal 3 <-> Stasiun KA Bandara',
    'Stasiun Skytrain Lantai 2/Penghubung di Terminal 1, Terminal 2, Terminal 3, dan Stasiun KA Bandara',
    'Jika terlanjur turun di terminal yang salah saat berangkat, langsung menuju Stasiun Skytrain (atau halte Shuttle Bus bandara di lantai dasar) untuk berpindah terminal secara gratis.',
    'Gunakan Skytrain untuk berpindah terminal saat transit penerbangan lanjutan atau menuju Stasiun KA Bandara Soetta sebelum melanjutkan perjalanan pulang.',
    '5 - 12 menit antar terminal',
    'GRATIS (Rp 0)',
    'Bertenaga listrik & gratis; mencegah kendaraan berputar-putar boros BBM saat salah terminal.'
),
(
    'Taksi Resmi, Taksi Listrik & Transportasi Daring (Grab/Gojek)',
    'Taksi & Daring',
    'Keduanya',
    'Seluruh wilayah Jabodetabek dan luar kota (fleksibel door-to-door 24 jam)',
    'Zona Antrean Taksi Resmi & Titik Jemput Online Transport Hub (Gedung Parkir T1, T2, dan T3)',
    'Pesan ke titik drop-off keberangkatan sesuai sub-terminal maskapai (misal: T1B, T1C, T2D, T2E, T2F, atau Gate Keberangkatan T3) agar tidak salah turun.',
    'Untuk taksi resmi (termasuk taksi listrik), langsung menuju antrean taksi di selasar kedatangan. Untuk ojek/taksi daring, berjalan menuju titik jemput resmi Online Transport Hub / Gedung Parkir.',
    '40 - 80 menit (tergantung tujuan)',
    'Sesuai argo / tarif aplikasi + biaya tol & bandara',
    'Pilih opsi taksi/kendaraan listrik (EV) bila tersedia untuk perjalanan door-to-door yang lebih rendah emisi.'
),
(
    'Kendaraan Pribadi (Antar / Jemput Keluarga)',
    'Pribadi',
    'Keduanya',
    'Akses Tol Prof. Dr. Ir. Sedyatmo & Jalan Perimeter Utara/Selatan Bandara',
    'Curbside Drop-Off Keberangkatan & Gedung Parkir / Jalur Penjemputan Kedatangan T1, T2, dan T3',
    'Pastikan terminal maskapai di modul Cek Terminal sebelum memasuki gerbang tol bandara agar langsung masuk jalur Terminal 1, 2, atau 3 tanpa berputar-putar.',
    'Penjemput disarankan menunggu di Gedung Parkir / area tunggu hingga penumpang siap di curbside kedatangan agar tidak menimbulkan kemacetan dan pemborosan BBM di jalur jemput.',
    '35 - 75 menit',
    'Biaya BBM + Tol Bandara + Tarif Parkir',
    'Mengecek terminal sebelum berangkat mengurangi jarak berputar kendaraan pribadi di dalam kawasan bandara.'
);

-- Seed Data: 7 Hari Terakhir untuk Grafik Progres Dampak Lingkungan
INSERT INTO `impact_logs` (`log_date`, `passenger_name`, `terminal_code`, `transport_mode`, `distance_km`, `refill_bottles`, `co2_saved_kg`, `plastic_saved_g`) VALUES
(DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Andi Pratama', 'Terminal 3', 'Kereta Bandara (KAI)', 35.00, 2, 4.90, 40.00),
(DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'Siti Rahma', 'Terminal 2D', 'Bus DAMRI / Transjabodetabek', 30.00, 1, 3.30, 20.00),
(DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Budi Santoso', 'Terminal 1B', 'Kereta Bandara (KAI)', 40.00, 3, 5.60, 60.00),
(DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Dewi Lestari', 'Terminal 1C', 'Skytrain + Kereta Bandara', 28.00, 2, 4.06, 40.00),
(DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Rizky Hidayat', 'Terminal 2E', 'Bus DAMRI / Transjabodetabek', 25.00, 2, 2.75, 40.00),
(DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Nadia Putri', 'Terminal 2F', 'Kereta Bandara (KAI)', 32.00, 3, 4.48, 60.00),
(CURDATE(), 'Ruswandi (Simulasi)', 'Terminal 3', 'Kendaraan Listrik / EV Shuttle', 30.00, 2, 4.50, 40.00);
