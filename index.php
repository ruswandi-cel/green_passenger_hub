<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Escape HTML output safely using htmlspecialchars.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$lang = (($_GET['lang'] ?? 'id') === 'en') ? 'en' : 'id';

$allowedTerminals = ['Terminal 1B', 'Terminal 1C', 'Terminal 2D', 'Terminal 2E', 'Terminal 2F', 'Terminal 3'];
$headerTerminals  = ['Terminal 1B', 'Terminal 1C', 'Terminal 2D', 'Terminal 2E', 'Terminal 2F', 'Terminal 3'];

$terminalMapsUrls = [
    'Terminal 1B' => 'https://www.google.com/maps/search/?api=1&query=Terminal+1B+Bandara+Internasional+Soekarno-Hatta',
    'Terminal 1C' => 'https://www.google.com/maps/search/?api=1&query=Terminal+1C+Bandara+Internasional+Soekarno-Hatta',
    'Terminal 2D' => 'https://www.google.com/maps/search/?api=1&query=Terminal+2D+Bandara+Internasional+Soekarno-Hatta',
    'Terminal 2E' => 'https://www.google.com/maps/search/?api=1&query=Terminal+2E+Bandara+Internasional+Soekarno-Hatta',
    'Terminal 2F' => 'https://www.google.com/maps/search/?api=1&query=Terminal+2F+Bandara+Internasional+Soekarno-Hatta',
    'Terminal 3'  => 'https://www.google.com/maps/search/?api=1&query=Terminal+3+Bandara+Internasional+Soekarno-Hatta',
];

$transportFactors = [
    'Kereta Bandara (KAI)'               => 0.140,
    'Skytrain + Kereta Bandara'          => 0.145,
    'Bus DAMRI / Transjabodetabek'       => 0.110,
    'Kendaraan Listrik / EV Shuttle'     => 0.150,
    'Kendaraan Pribadi (Tepat Terminal)' => 0.040,
    'Kendaraan Pribadi (Mobil BBM)'      => 0.000,
];

// Filter GET (validasi terminal terhadap whitelist)
$searchAirline  = trim((string)($_GET['airline'] ?? ''));
$rawTerminal    = trim((string)($_GET['terminal'] ?? ''));
$filterTerminal = in_array($rawTerminal, $allowedTerminals, true) ? $rawTerminal : '';

/**
 * Helper pembuat query URL dengan mempertahankan parameter aktif.
 */
function buildPageUrl(array $overrides = []): string
{
    global $lang, $filterTerminal, $searchAirline;
    $params = [
        'lang'     => $lang,
        'terminal' => $filterTerminal,
        'airline'  => $searchAirline,
    ];
    foreach ($overrides as $k => $v) {
        $params[$k] = $v;
    }
    $clean = [];
    foreach ($params as $k => $v) {
        if ($k === 'lang' && $v === 'id') {
            continue;
        }
        if ($v !== '' && $v !== null) {
            $clean[$k] = $v;
        }
    }
    return '?' . http_build_query($clean);
}

$i18n = [
    'id' => [
        'page_title'          => 'Green Passenger Hub — Panduan Perjalanan & Fasilitas Hijau Bandara',
        'badge_pilot'         => 'Panduan Publik Bandara Internasional Soekarno-Hatta (CGK)',
        'subtitle'            => 'Informasi Terminal Maskapai, Transportasi Pergi/Pulang Bandara, Jam Berangkat & Fasilitas Penumpang',
        'all_terminals'       => 'Semua Terminal',
        'qr_btn'              => 'QR Terminal',
        'quick_info_badge'    => 'Info Cepat',
        'quick_info_title'    => 'Salah terminal atau mau ke Stasiun KA Bandara?',
        'quick_info_desc'     => 'Gunakan Skytrain (Kalayang) atau Shuttle Bus GRATIS yang menghubungkan Terminal 1, Terminal 2, Terminal 3 & Stasiun KA Bandara.',
        'nav_airline'         => '1. Maskapai',
        'nav_flow'            => '2. Alur Penumpang',
        'nav_transport'       => '3. Transportasi',
        'nav_facilities'      => '4. Fasilitas',
        'nav_time'            => '5. Jam Berangkat',
        'nav_sim'             => '6. Simulasi',
        'kpi_co2'             => 'Total Emisi CO₂ Dihemat',
        'kpi_trips'           => 'perjalanan tercatat',
        'kpi_bottles'         => 'Botol Plastik Dikurangi',
        'kpi_plastic_eq'      => 'Setara %s gram sampah plastik',
        'kpi_airlines'        => 'Maskapai Terdaftar',
        'kpi_facilities'      => 'Titik Fasilitas Bandara',
        'filter_label'        => 'Filter',
        'm1_title'            => '1. Cek Terminal Maskapai, Titik Jemput & Bagikan',
        'm1_desc'             => 'Data penataan ulang terminal CGK terbaru (selalu cek ulang e-ticket Anda agar tidak salah terminal)',
        'm1_placeholder'      => 'Ketik maskapai atau kode (misal: Citilink, Lion, Air Asia, China, QG, GA)...',
        'btn_search'          => 'Cari',
        'btn_reset'           => 'Reset',
        'col_airline'         => 'Maskapai',
        'col_terminal'        => 'Terminal',
        'col_guide'           => 'Titik Jemput, Panduan Transit & Aksi Cepat',
        'empty_airline'       => 'Maskapai tidak ditemukan untuk pencarian saat ini. Coba kata kunci atau pilih "Semua Terminal".',
        'btn_maps'            => 'Google Maps',
        'btn_copy'            => 'Salin Info',
        'btn_copied'          => 'Tersalin!',
        'btn_wa'              => 'Kirim WA',
        'm_flow_title'        => '2. Panduan Langkah demi Langkah Penumpang',
        'm_flow_desc'         => 'Ringkasan alur praktis untuk penumpang baru berangkat, baru mendarat/penjemput, maupun transit',
        'tab_depart'          => 'Mau Berangkat',
        'tab_arrive'          => 'Baru Mendarat & Jemput',
        'tab_transit'         => 'Transit / Salah Terminal',
        'm_trans_title'       => '3. Panduan Transportasi Menuju & Pulang dari Bandara',
        'm_trans_desc'        => 'Cek pilihan kereta, bus DAMRI, shuttle antar-terminal, taksi/daring, dan rute akses saat berangkat maupun pulang',
        'dir_all'             => 'Semua Arah',
        'dir_dep'             => 'Mau ke Bandara',
        'dir_arr'             => 'Pulang dari Bandara',
        'trans_placeholder'   => 'Cari rute (Gambir, Bogor, BSD, Halim, DAMRI...)',
        'cat_all'             => 'Semua Moda',
        'cat_train'           => 'Kereta Bandara',
        'cat_bus'             => 'Bus DAMRI / JA',
        'cat_shuttle'         => 'Antar-Terminal',
        'cat_taxi'            => 'Taksi & Daring',
        'cat_private'         => 'Kendaraan Pribadi',
        'lbl_coverage'        => 'Cakupan / Rute:',
        'lbl_access'          => 'Akses di Bandara:',
        'lbl_go_airport'      => 'Saat Mau ke Bandara',
        'lbl_from_airport'    => 'Saat Pulang dari Bandara',
        'empty_transport'     => 'Tidak ada moda transportasi yang cocok dengan pencarian Anda.',
        'm_fac_title'         => '4. Direktori Fasilitas Bandara & Fasilitas Hijau',
        'm_fac_desc'          => 'Fasilitas yang bisa digunakan di terminal: air minum isi ulang, charging point, pilah sampah, transit, dan layanan penumpang',
        'fac_all'             => 'Semua',
        'empty_facility'      => 'Belum ada data fasilitas untuk terminal ini.',
        'm_time_title'        => '5. Kalkulator Jam Berangkat Ideal (Anti-Telat)',
        'm_time_desc'         => 'Hitung jam keluar rumah agar tiba tepat waktu tanpa terburu-buru & boros BBM',
        'lbl_flight_time'     => 'Jam Terbang (Di Tiket)',
        'lbl_flight_type'     => 'Jenis Penerbangan',
        'opt_dom'             => 'Domestik (Tiba 2 jam sblm terbang)',
        'opt_intl'            => 'Internasional (Tiba 3 jam sblm terbang)',
        'lbl_travel_mode'     => 'Moda ke Bandara',
        'lbl_travel_time'     => 'Estimasi Perjalanan (Jam & Menit)',
        'unit_hour'           => 'jam',
        'unit_minute'         => 'menit',
        'res_travel_dur'      => 'Durasi Perjalanan',
        'res_leave_home'      => 'Saran Berangkat dari Rumah',
        'res_arrive_term'     => 'Target Tiba di Terminal',
        'res_checkin_close'   => 'Perkiraan Tutup Check-in',
        'res_bottle_tip'      => 'Tips Hijau: Bawa botol minum kosong saat melewati X-Ray, lalu isi ulang gratis di Water Refill ruang tunggu!',
        'm_sim_title'         => '6. Simulasi Perjalanan & Water Refill',
        'm_sim_desc'          => 'Hitung penghematan emisi CO₂ dibanding mobil pribadi & pengurangan sampah botol plastik (20 g/botol)',
        'lbl_name'            => 'Nama Penumpang / Penjemput',
        'ph_name'             => 'Contoh: Nadia / Pengunjung',
        'lbl_dest_term'       => 'Terminal Tujuan',
        'lbl_dist'            => 'Jarak Tempuh (km)',
        'lbl_mode_sim'        => 'Moda Transportasi ke / di Bandara',
        'lbl_bottles'         => 'Jumlah Isi Ulang Botol Minum (Water Refill)',
        'lbl_est'             => 'Estimasi dampak:',
        'btn_save_sim'        => 'Hitung & Simpan Dampak Hijau',
        'm_chart_title'       => '7. Grafik Progres Dampak Hijau',
        'm_chart_desc'        => 'Perbandingan harian penghematan emisi CO₂ (kg) & botol plastik (7 hari terakhir)',
        'm_recent_title'      => 'Riwayat Simulasi Terbaru',
        'empty_recent'        => 'Belum ada riwayat simulasi tercatat.',
        'qr_modal_title'      => 'QR Code Panduan Terminal (Siap Cetak)',
        'qr_modal_desc'       => 'Pilih terminal lalu cetak atau simpan QR Code untuk ditempel di area kedatangan, shelter bus, atau papan informasi.',
        'qr_choose_term'      => 'Pilih Terminal Tujuan QR',
        'qr_btn_download'     => 'Unduh PNG',
        'qr_btn_print'        => 'Cetak Poster QR',
        'qr_btn_copy_link'    => 'Salin Tautan',
        'contact_title'       => 'Kontak Resmi Bandara & Transportasi (Layanan Cepat)',
        'contact_desc'        => 'Hubungi saluran resmi berikut bila membutuhkan bantuan darurat, informasi jadwal, atau pengaduan layanan',
        'footer_text'         => 'Green Passenger Hub • Panduan Perjalanan, Transportasi & Fasilitas Hijau Bandara Internasional Soekarno-Hatta (CGK)',
        'theme_light'         => 'Terang',
        'theme_dark'          => 'Gelap',
        'theme_switch_aria'   => 'Pilihan Tema Tampilan',
    ],
    'en' => [
        'page_title'          => 'Green Passenger Hub — Airport Travel Guide & Eco Facilities',
        'badge_pilot'         => 'Public Guide • Soekarno-Hatta International Airport (CGK)',
        'subtitle'            => 'Airline Terminal Lookup, Airport Ground Transport, Departure Time Planner & Passenger Facilities',
        'all_terminals'       => 'All Terminals',
        'qr_btn'              => 'Terminal QR',
        'quick_info_badge'    => 'Quick Tip',
        'quick_info_title'    => 'At the wrong terminal or heading to the Airport Train?',
        'quick_info_desc'     => 'Take the FREE Skytrain (Kalayang) or Shuttle Bus connecting Terminal 1, Terminal 2, Terminal 3 & the Airport Train Station.',
        'nav_airline'         => '1. Airlines',
        'nav_flow'            => '2. Step Guide',
        'nav_transport'       => '3. Transport',
        'nav_facilities'      => '4. Facilities',
        'nav_time'            => '5. Departure Calc',
        'nav_sim'             => '6. Eco Sim',
        'kpi_co2'             => 'Total CO₂ Saved',
        'kpi_trips'           => 'logged trips',
        'kpi_bottles'         => 'Plastic Bottles Avoided',
        'kpi_plastic_eq'      => 'Equals %s g of plastic waste',
        'kpi_airlines'        => 'Listed Airlines',
        'kpi_facilities'      => 'Airport Facility Points',
        'filter_label'        => 'Filter',
        'm1_title'            => '1. Airline Terminal Lookup, Pickup Zone & Share',
        'm1_desc'             => 'Latest CGK terminal allocation (always verify with your e-ticket before heading to the airport)',
        'm1_placeholder'      => 'Type airline name or code (e.g., Citilink, Lion, Air Asia, China, QG, GA)...',
        'btn_search'          => 'Search',
        'btn_reset'           => 'Reset',
        'col_airline'         => 'Airline',
        'col_terminal'        => 'Terminal',
        'col_guide'           => 'Pickup Zone, Transit Guide & Quick Actions',
        'empty_airline'       => 'No matching airline found. Try another keyword or select "All Terminals".',
        'btn_maps'            => 'Google Maps',
        'btn_copy'            => 'Copy Info',
        'btn_copied'          => 'Copied!',
        'btn_wa'              => 'WhatsApp',
        'm_flow_title'        => '2. Step-by-Step Passenger Flow Guide',
        'm_flow_desc'         => 'Simple checklist for departing passengers, arriving/pickup guests, and terminal transfers',
        'tab_depart'          => 'Departing',
        'tab_arrive'          => 'Arriving & Pickup',
        'tab_transit'         => 'Transit / Wrong Terminal',
        'm_trans_title'       => '3. Ground Transport To & From the Airport',
        'm_trans_desc'        => 'Compare Airport Train, DAMRI buses, inter-terminal shuttle, taxi/ride-hailing, and private car access',
        'dir_all'             => 'Both Ways',
        'dir_dep'             => 'Going to Airport',
        'dir_arr'             => 'Leaving Airport',
        'trans_placeholder'   => 'Search route (Gambir, Bogor, BSD, Halim, DAMRI...)',
        'cat_all'             => 'All Modes',
        'cat_train'           => 'Airport Train',
        'cat_bus'             => 'DAMRI / Bus',
        'cat_shuttle'         => 'Inter-Terminal',
        'cat_taxi'            => 'Taxi & Ride-Hailing',
        'cat_private'         => 'Private Car',
        'lbl_coverage'        => 'Coverage / Routes:',
        'lbl_access'          => 'Airport Access:',
        'lbl_go_airport'      => 'Going to the Airport',
        'lbl_from_airport'    => 'Leaving the Airport',
        'empty_transport'     => 'No transport option matches your filter.',
        'm_fac_title'         => '4. Airport & Eco-Friendly Facilities Directory',
        'm_fac_desc'          => 'Available terminal facilities: water refill stations, charging points, waste sorting, transit hubs, and passenger care',
        'fac_all'             => 'All',
        'empty_facility'      => 'No facility data listed for this terminal yet.',
        'm_time_title'        => '5. Ideal Departure Time Planner',
        'm_time_desc'         => 'Calculate when to leave home so you arrive comfortably on time without rushing',
        'lbl_flight_time'     => 'Scheduled Flight Time',
        'lbl_flight_type'     => 'Flight Type',
        'opt_dom'             => 'Domestic (Arrive 2 hrs prior)',
        'opt_intl'            => 'International (Arrive 3 hrs prior)',
        'lbl_travel_mode'     => 'Transport Mode',
        'lbl_travel_time'     => 'Est. Travel Time (Hours & Minutes)',
        'unit_hour'           => 'hr',
        'unit_minute'         => 'min',
        'res_travel_dur'      => 'Travel Duration',
        'res_leave_home'      => 'Recommended Leave Time',
        'res_arrive_term'     => 'Target Terminal Arrival',
        'res_checkin_close'   => 'Check-in Counter Closes',
        'res_bottle_tip'      => 'Eco Tip: Bring an empty reusable bottle through X-Ray security, then refill for free at boarding gate Water Refill stations!',
        'm_sim_title'         => '6. Eco Trip & Water Refill Simulator',
        'm_sim_desc'          => 'Calculate CO₂ emission savings vs private car & single-use plastic reduction (20 g/bottle)',
        'lbl_name'            => 'Passenger / Meeter Name',
        'ph_name'             => 'e.g., Nadia / Visitor',
        'lbl_dest_term'       => 'Destination Terminal',
        'lbl_dist'            => 'Trip Distance (km)',
        'lbl_mode_sim'        => 'Transport Mode',
        'lbl_bottles'         => 'Water Refill Bottles Used',
        'lbl_est'             => 'Estimated impact:',
        'btn_save_sim'        => 'Calculate & Save Eco Impact',
        'm_chart_title'       => '7. Daily Eco Impact Progress Chart',
        'm_chart_desc'        => 'Daily comparison of CO₂ saved (kg) & plastic bottles avoided (last 7 days)',
        'm_recent_title'      => 'Recent Simulation Logs',
        'empty_recent'        => 'No simulation logs recorded yet.',
        'qr_modal_title'      => 'Printable Terminal QR Code',
        'qr_modal_desc'       => 'Choose a terminal to print or download a QR Code poster for arrival gates, bus shelters, or info boards.',
        'qr_choose_term'      => 'Select Terminal for QR',
        'qr_btn_download'     => 'Download PNG',
        'qr_btn_print'        => 'Print QR Poster',
        'qr_btn_copy_link'    => 'Copy URL',
        'contact_title'       => 'Official Airport & Transport Contacts (Quick Assistance)',
        'contact_desc'        => 'Use these official channels if you need urgent assistance, schedule updates, or service support',
        'footer_text'         => 'Green Passenger Hub • Travel Guide, Ground Transport & Eco Facilities at Soekarno-Hatta International Airport (CGK)',
        'theme_light'         => 'Light',
        'theme_dark'          => 'Dark',
        'theme_switch_aria'   => 'Theme Mode Switch',
    ],
];
$txt = $i18n[$lang];

$errorMsg = '';

// Handle POST: Simulasi Perjalanan & Water Refill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_impact') {
    $rawName       = trim((string)($_POST['passenger_name'] ?? ''));
    $passengerName = $rawName !== '' ? mb_substr($rawName, 0, 100, 'UTF-8') : 'Pengunjung Bandara';

    $postTerminal = trim((string)($_POST['terminal_code'] ?? 'Terminal 3'));
    $terminalCode = in_array($postTerminal, $allowedTerminals, true) ? $postTerminal : 'Terminal 3';

    $postMode      = trim((string)($_POST['transport_mode'] ?? 'Kereta Bandara (KAI)'));
    $transportMode = array_key_exists($postMode, $transportFactors) ? $postMode : 'Kereta Bandara (KAI)';

    $distanceKm    = min(500.0, max(1.0, (float)($_POST['distance_km'] ?? 25)));
    $refillBottles = min(50, max(0, (int)($_POST['refill_bottles'] ?? 1)));

    $savingFactor  = $transportFactors[$transportMode];
    $co2SavedKg    = round($distanceKm * $savingFactor, 2);
    $plasticSavedG = round($refillBottles * 20, 2);

    try {
        $stmtInsert = $pdo->prepare(
            'INSERT INTO impact_logs
            (log_date, passenger_name, terminal_code, transport_mode, distance_km, refill_bottles, co2_saved_kg, plastic_saved_g)
            VALUES (CURDATE(), ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmtInsert->execute([
            $passengerName,
            $terminalCode,
            $transportMode,
            $distanceKm,
            $refillBottles,
            $co2SavedKg,
            $plasticSavedG,
        ]);

        $loggedId = (int)$pdo->lastInsertId();
        header('Location: ' . buildPageUrl(['logged' => $loggedId]));
        exit;
    } catch (PDOException $ex) {
        error_log('[green_passenger_hub] Insert impact_logs error: ' . $ex->getMessage());
        $errorMsg = $lang === 'en'
            ? 'An error occurred while saving your simulation to the database.'
            : 'Terjadi kesalahan saat menyimpan simulasi ke database.';
    }
}

// Query Modul 1: Direktori Maskapai (dukungan pencarian fleksibel tanpa terpengaruh spasi)
$airlineSql    = 'SELECT id, airline_name, airline_code, terminal_code, flight_type, pickup_zone, transit_guide FROM airlines WHERE 1=1';
$airlineParams = [];

if ($searchAirline !== '') {
    $airlineSql     .= " AND (airline_name LIKE ? OR airline_code LIKE ? OR REPLACE(airline_name, ' ', '') LIKE ? OR REPLACE(airline_code, ' ', '') LIKE ?)";
    $likeTerm        = '%' . $searchAirline . '%';
    $compactTerm     = '%' . preg_replace('/\s+/', '', $searchAirline) . '%';
    $airlineParams[] = $likeTerm;
    $airlineParams[] = $likeTerm;
    $airlineParams[] = $compactTerm;
    $airlineParams[] = $compactTerm;
}
if ($filterTerminal !== '') {
    $airlineSql     .= ' AND terminal_code = ?';
    $airlineParams[] = $filterTerminal;
}
$airlineSql .= ' ORDER BY terminal_code ASC, airline_name ASC';

$stmtAirlines = $pdo->prepare($airlineSql);
$stmtAirlines->execute($airlineParams);
$airlines = $stmtAirlines->fetchAll();

// Endpoint JSON untuk pencarian real-time maskapai
if (isset($_GET['ajax']) && $_GET['ajax'] === 'airlines') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['airlines' => $airlines], JSON_UNESCAPED_UNICODE);
    exit;
}

// Cek notifikasi sukses setelah PRG redirect
$successMsg = '';
if (isset($_GET['logged'])) {
    $loggedId = (int)$_GET['logged'];
    if ($loggedId > 0) {
        $stmtLogged = $pdo->prepare(
            'SELECT passenger_name, terminal_code, co2_saved_kg, refill_bottles, plastic_saved_g
             FROM impact_logs WHERE id = ?'
        );
        $stmtLogged->execute([$loggedId]);
        $loggedRow = $stmtLogged->fetch();
        if ($loggedRow) {
            if ($lang === 'en') {
                $successMsg = sprintf(
                    'Simulation for %s (%s) saved! You saved %s kg CO2 and avoided %d plastic bottle(s) (%s g).',
                    $loggedRow['passenger_name'],
                    $loggedRow['terminal_code'],
                    number_format((float)$loggedRow['co2_saved_kg'], 2),
                    (int)$loggedRow['refill_bottles'],
                    number_format((float)$loggedRow['plastic_saved_g'], 0)
                );
            } else {
                $successMsg = sprintf(
                    'Simulasi atas nama %s (%s) berhasil disimpan! Anda menghemat %s kg CO2 dan mengurangi %d botol plastik (%s gram).',
                    $loggedRow['passenger_name'],
                    $loggedRow['terminal_code'],
                    number_format((float)$loggedRow['co2_saved_kg'], 2),
                    (int)$loggedRow['refill_bottles'],
                    number_format((float)$loggedRow['plastic_saved_g'], 0)
                );
            }
        }
    }
}

// Query Modul Fasilitas Bandara
$facSql    = 'SELECT id, terminal_code, facility_type, facility_name, location_detail, status FROM green_facilities WHERE 1=1';
$facParams = [];
if ($filterTerminal !== '') {
    $facSql     .= ' AND terminal_code = ?';
    $facParams[] = $filterTerminal;
}
$facSql .= ' ORDER BY terminal_code ASC, facility_type ASC, facility_name ASC';

$stmtFacilities = $pdo->prepare($facSql);
$stmtFacilities->execute($facParams);
$facilities = $stmtFacilities->fetchAll();

// Query Panduan Transportasi Menuju & Pulang dari Bandara
$stmtTransport = $pdo->prepare(
    'SELECT id, mode_name, category, direction, coverage_area, terminal_access,
            departure_guide, arrival_guide, estimated_time, estimated_fare, eco_note
     FROM transport_guides
     ORDER BY id ASC'
);
$stmtTransport->execute();
$transportGuides = $stmtTransport->fetchAll();

// Query KPI: Total Dampak Lingkungan
$stmtKpi = $pdo->prepare(
    'SELECT
        COUNT(*) AS total_trips,
        COALESCE(SUM(co2_saved_kg), 0) AS total_co2,
        COALESCE(SUM(refill_bottles), 0) AS total_bottles,
        COALESCE(SUM(plastic_saved_g), 0) AS total_plastic_g
     FROM impact_logs'
);
$stmtKpi->execute();
$kpi = $stmtKpi->fetch() ?: [
    'total_trips'     => 0,
    'total_co2'       => 0,
    'total_bottles'   => 0,
    'total_plastic_g' => 0,
];

// Query Grafik 7 Hari Terakhir (ambil 7 hari terbaru lalu urutkan kronologis ASC)
$stmtChart = $pdo->prepare(
    "SELECT
        DATE_FORMAT(log_date, '%d %b') AS label_date,
        daily_co2,
        daily_bottles
     FROM (
        SELECT
            log_date,
            SUM(co2_saved_kg) AS daily_co2,
            SUM(refill_bottles) AS daily_bottles
        FROM impact_logs
        GROUP BY log_date
        ORDER BY log_date DESC
        LIMIT 7
     ) AS latest_days
     ORDER BY log_date ASC"
);
$stmtChart->execute();
$chartRows = $stmtChart->fetchAll();

$chartLabels  = json_encode(array_column($chartRows, 'label_date'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$chartCo2     = json_encode(array_map('floatval', array_column($chartRows, 'daily_co2')), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$chartBottles = json_encode(array_map('intval', array_column($chartRows, 'daily_bottles')), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

// Query Riwayat Simulasi Terbaru
$stmtRecent = $pdo->prepare(
    'SELECT id, log_date, passenger_name, terminal_code, transport_mode, distance_km, refill_bottles, co2_saved_kg, plastic_saved_g
     FROM impact_logs
     ORDER BY id DESC
     LIMIT 6'
);
$stmtRecent->execute();
$recentLogs = $stmtRecent->fetchAll();

function facilityTypeMeta(string $type): array
{
    return match ($type) {
        'Water Refill'      => ['icon' => 'bi-droplet-fill', 'badge' => 'bg-info-subtle text-info-emphasis'],
        'Charging Point'    => ['icon' => 'bi-lightning-charge-fill', 'badge' => 'bg-warning-subtle text-warning-emphasis'],
        'Waste Sorting'     => ['icon' => 'bi-recycle', 'badge' => 'bg-success-subtle text-success-emphasis'],
        'Public Transit'    => ['icon' => 'bi-train-front-fill', 'badge' => 'bg-primary-subtle text-primary-emphasis'],
        'Layanan Penumpang' => ['icon' => 'bi-info-circle-fill', 'badge' => 'bg-secondary-subtle text-secondary-emphasis'],
        default             => ['icon' => 'bi-leaf-fill', 'badge' => 'bg-secondary-subtle text-secondary-emphasis'],
    };
}

function facilityStatusClass(string $status): string
{
    return match ($status) {
        'Aktif'     => 'bg-success-subtle text-success-emphasis border border-success-subtle',
        'Ramai'     => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        'Perawatan' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
        default     => 'bg-secondary-subtle text-secondary-emphasis',
    };
}

function transportCategoryMeta(string $category): array
{
    return match ($category) {
        'Kereta'         => ['icon' => 'bi-train-front-fill', 'badge' => 'bg-success-subtle text-success-emphasis'],
        'Bus'            => ['icon' => 'bi-bus-front-fill', 'badge' => 'bg-primary-subtle text-primary-emphasis'],
        'Antar-Terminal' => ['icon' => 'bi-arrow-left-right', 'badge' => 'bg-info-subtle text-info-emphasis'],
        'Taksi & Daring' => ['icon' => 'bi-taxi-front-fill', 'badge' => 'bg-warning-subtle text-warning-emphasis'],
        'Pribadi'        => ['icon' => 'bi-car-front-fill', 'badge' => 'bg-secondary-subtle text-secondary-emphasis'],
        default          => ['icon' => 'bi-signpost-fill', 'badge' => 'bg-body-tertiary text-body'],
    };
}

function shareMessageForAirline(array $row, string $lang): string
{
    if ($lang === 'en') {
        return sprintf(
            "%s (%s - %s) uses %s at Soekarno-Hatta Airport.\nPickup Zone: %s\nTransit Guide: %s",
            $row['airline_name'],
            $row['airline_code'],
            $row['flight_type'],
            $row['terminal_code'],
            $row['pickup_zone'],
            $row['transit_guide']
        );
    }
    return sprintf(
        "Info Terminal %s (%s - %s) di Bandara Soekarno-Hatta: %s.\nTitik Jemput: %s\nPanduan Transit: %s",
        $row['airline_name'],
        $row['airline_code'],
        $row['flight_type'],
        $row['terminal_code'],
        $row['pickup_zone'],
        $row['transit_guide']
    );
}

$activeScopeLabel    = $filterTerminal !== '' ? $filterTerminal : $txt['all_terminals'];
$defaultFormTerminal = $filterTerminal !== '' ? $filterTerminal : 'Terminal 3';
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($txt['page_title']) ?></title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('gph_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = (saved === 'dark' || saved === 'light') ? saved : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (_) {}
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        :root,
        [data-bs-theme="light"] {
            --gph-body-bg: #f3f7f5;
            --gph-body-color: #1e293b;
            --gph-surface: #ffffff;
            --gph-surface-alt: #f8fafc;
            --gph-border: rgba(15, 23, 42, 0.06);
            --gph-card-border: #e2e8f0;
            --gph-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            --gph-section-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            --gph-estimate-bg: #ecfdf5;
            --gph-estimate-border: #34d399;
            --gph-hero-bg: linear-gradient(135deg, #064e3b 0%, #047857 55%, #0d9488 100%);
            --gph-teal-accent: #0d9488;
        }
        [data-bs-theme="dark"] {
            --gph-body-bg: #0b1310;
            --gph-body-color: #e2e8f0;
            --gph-surface: #111c18;
            --gph-surface-alt: #172620;
            --gph-border: rgba(148, 163, 184, 0.16);
            --gph-card-border: #243830;
            --gph-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
            --gph-section-shadow: 0 6px 20px rgba(0, 0, 0, 0.40);
            --gph-estimate-bg: rgba(16, 185, 129, 0.12);
            --gph-estimate-border: #10b981;
            --gph-hero-bg: linear-gradient(135deg, #022c22 0%, #064e3b 55%, #0f766e 100%);
            --gph-teal-accent: #2dd4bf;
        }
        body {
            background-color: var(--gph-body-bg);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--gph-body-color);
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .hero-banner {
            background: var(--gph-hero-bg);
            color: #ffffff;
            border-radius: 18px;
        }
        .kpi-card {
            background-color: var(--gph-surface);
            border: 1px solid var(--gph-border);
            border-radius: 14px;
            box-shadow: var(--gph-shadow);
            transition: transform 0.15s ease, background-color 0.2s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
        }
        .kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .section-card {
            background-color: var(--gph-surface);
            border: 1px solid var(--gph-border);
            border-radius: 16px;
            box-shadow: var(--gph-section-shadow);
            transition: background-color 0.2s ease;
        }
        .badge-terminal {
            font-size: 0.8rem;
            padding: 6px 11px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .facility-card {
            background-color: var(--gph-surface);
            border: 1px solid var(--gph-card-border);
            border-radius: 12px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.2s ease;
        }
        .facility-card:hover {
            border-color: #10b981;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.14);
        }
        .estimate-box {
            background-color: var(--gph-estimate-bg);
            border: 1px dashed var(--gph-estimate-border);
            border-radius: 10px;
        }
        .step-badge {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }
        .table thead.sticky-top th {
            background-color: var(--gph-surface-alt);
            color: var(--gph-body-color);
        }
        [data-bs-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(16, 185, 129, 0.08);
        }
        [data-bs-theme="dark"] .list-group-item {
            background-color: transparent;
        }
        [data-bs-theme="dark"] .text-success {
            color: #34d399 !important;
        }
        [data-bs-theme="dark"] .text-primary {
            color: #60a5fa !important;
        }
        [data-bs-theme="dark"] .hero-banner .text-success {
            color: #047857 !important;
        }
        [data-bs-theme="dark"] .btn-outline-secondary {
            --bs-btn-color: #cbd5e1;
            --bs-btn-border-color: #475569;
            --bs-btn-hover-bg: #334155;
            --bs-btn-hover-border-color: #475569;
            --bs-btn-hover-color: #f8fafc;
        }
        @media print {
            body * {
                visibility: hidden !important;
            }
            #qrPrintArea, #qrPrintArea * {
                visibility: visible !important;
            }
            #qrPrintArea {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                background: #ffffff !important;
                color: #000000 !important;
                border: 2px solid #047857 !important;
                padding: 32px !important;
            }
        }
    </style>
</head>
<body>
<div class="container py-4">
    <!-- Header, Switch Bahasa, QR Code & Filter Cepat Terminal -->
    <header class="hero-banner p-4 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-light text-success fw-semibold">
                        <i class="bi bi-airplane-engines me-1"></i><?= e($txt['badge_pilot']) ?>
                    </span>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Language Switch">
                        <a href="<?= e(buildPageUrl(['lang' => 'id'])) ?>"
                           class="btn <?= $lang === 'id' ? 'btn-light text-success fw-bold' : 'btn-outline-light' ?>">ID</a>
                        <a href="<?= e(buildPageUrl(['lang' => 'en'])) ?>"
                           class="btn <?= $lang === 'en' ? 'btn-light text-success fw-bold' : 'btn-outline-light' ?>">EN</a>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" aria-label="<?= e($txt['theme_switch_aria']) ?>">
                        <button type="button"
                                class="btn btn-light text-success fw-bold theme-option-btn"
                                data-theme-value="light"
                                aria-pressed="true">
                            <i class="bi bi-sun-fill me-1"></i><?= e($txt['theme_light']) ?>
                        </button>
                        <button type="button"
                                class="btn btn-outline-light theme-option-btn"
                                data-theme-value="dark"
                                aria-pressed="false">
                            <i class="bi bi-moon-stars-fill me-1"></i><?= e($txt['theme_dark']) ?>
                        </button>
                    </div>
                    <button type="button"
                            class="btn btn-sm btn-warning fw-semibold text-dark"
                            data-bs-toggle="modal"
                            data-bs-target="#qrModal">
                        <i class="bi bi-qr-code me-1"></i><?= e($txt['qr_btn']) ?>
                    </button>
                </div>
                <h1 class="h3 fw-bold mb-1">Green Passenger Hub</h1>
                <p class="mb-0 text-white-50"><?= e($txt['subtitle']) ?></p>
            </div>
            <nav aria-label="Filter Terminal Cepat" class="d-flex flex-wrap gap-2">
                <a href="<?= e(buildPageUrl(['terminal' => ''])) ?>"
                   class="btn btn-sm <?= $filterTerminal === '' ? 'btn-light text-success fw-bold' : 'btn-outline-light' ?>">
                    <?= e($txt['all_terminals']) ?>
                </a>
                <?php foreach ($headerTerminals as $term): ?>
                    <a href="<?= e(buildPageUrl(['terminal' => $term])) ?>"
                       class="btn btn-sm <?= $filterTerminal === $term ? 'btn-light text-success fw-bold' : 'btn-outline-light' ?>">
                        <?= e($term) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <?php if ($successMsg !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= e($successMsg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($errorMsg !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($errorMsg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 4 Kartu Ringkasan KPI -->
    <section aria-label="Ringkasan Dampak Hijau" class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card kpi-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <small class="text-muted fw-medium"><?= e($txt['kpi_co2']) ?></small>
                    <span class="kpi-icon bg-success-subtle text-success"><i class="bi bi-cloud-check-fill"></i></span>
                </div>
                <div class="h3 fw-bold text-success mt-2 mb-0">
                    <?= e(number_format((float)$kpi['total_co2'], 2)) ?> <span class="fs-6 fw-normal">kg</span>
                </div>
                <small class="text-secondary mt-1"><?= (int)$kpi['total_trips'] ?> <?= e($txt['kpi_trips']) ?></small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card kpi-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <small class="text-muted fw-medium"><?= e($txt['kpi_bottles']) ?></small>
                    <span class="kpi-icon bg-primary-subtle text-primary"><i class="bi bi-cup-straw"></i></span>
                </div>
                <div class="h3 fw-bold text-primary mt-2 mb-0">
                    <?= (int)$kpi['total_bottles'] ?> <span class="fs-6 fw-normal"><?= $lang === 'en' ? 'bottles' : 'botol' ?></span>
                </div>
                <small class="text-secondary mt-1">
                    <?= e(sprintf($txt['kpi_plastic_eq'], number_format((float)$kpi['total_plastic_g'], 0))) ?>
                </small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card kpi-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <small class="text-muted fw-medium"><?= e($txt['kpi_airlines']) ?></small>
                    <span class="kpi-icon bg-secondary-subtle text-body"><i class="bi bi-airplane-fill"></i></span>
                </div>
                <div class="h3 fw-bold text-body mt-2 mb-0">
                    <span id="kpiAirlineCount"><?= count($airlines) ?></span>
                </div>
                <small class="text-secondary mt-1"><?= e($txt['filter_label']) ?>: <?= e($activeScopeLabel) ?></small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card kpi-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <small class="text-muted fw-medium"><?= e($txt['kpi_facilities']) ?></small>
                    <span class="kpi-icon bg-info-subtle text-info-emphasis"><i class="bi bi-geo-alt-fill"></i></span>
                </div>
                <div class="h3 fw-bold mt-2 mb-0" style="color:var(--gph-teal-accent);">
                    <?= count($facilities) ?> <span class="fs-6 fw-normal"><?= $lang === 'en' ? 'spots' : 'lokasi' ?></span>
                </div>
                <small class="text-secondary mt-1"><?= e($txt['filter_label']) ?>: <?= e($activeScopeLabel) ?></small>
            </div>
        </div>
    </section>

    <!-- Info Cepat Antar-Terminal & Navigasi Bagian -->
    <div class="alert bg-body-tertiary text-body border border-success-subtle rounded-3 shadow-sm d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-4 py-2 px-3">
        <div class="small">
            <span class="badge bg-success me-1"><?= e($txt['quick_info_badge']) ?></span>
            <strong><?= e($txt['quick_info_title']) ?></strong>
            <?= e($txt['quick_info_desc']) ?>
        </div>
        <div class="d-flex flex-wrap gap-1 flex-shrink-0">
            <a href="#modul-maskapai" class="btn btn-sm btn-outline-success"><?= e($txt['nav_airline']) ?></a>
            <a href="#modul-alur" class="btn btn-sm btn-outline-success"><?= e($txt['nav_flow']) ?></a>
            <a href="#modul-transportasi" class="btn btn-sm btn-outline-success"><?= e($txt['nav_transport']) ?></a>
            <a href="#modul-fasilitas" class="btn btn-sm btn-outline-success"><?= e($txt['nav_facilities']) ?></a>
            <a href="#modul-waktu" class="btn btn-sm btn-outline-success"><?= e($txt['nav_time']) ?></a>
            <a href="#modul-simulasi" class="btn btn-sm btn-outline-success"><?= e($txt['nav_sim']) ?></a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Panduan Informasi Publik -->
        <div class="col-lg-7">
            <!-- Modul 1: Cek Terminal Maskapai, Titik Jemput & Bagikan -->
            <section id="modul-maskapai" class="card section-card p-4 mb-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">
                            <i class="bi bi-signpost-split-fill text-success me-2"></i><?= e($txt['m1_title']) ?>
                        </h2>
                        <small class="text-muted"><?= e($txt['m1_desc']) ?></small>
                    </div>
                </div>

                <form method="GET" id="airlineSearchForm" class="row g-2 mb-3">
                    <?php if ($lang !== 'id'): ?>
                        <input type="hidden" name="lang" value="<?= e($lang) ?>">
                    <?php endif; ?>
                    <input type="hidden"
                           <?= $filterTerminal !== '' ? 'name="terminal"' : '' ?>
                           id="activeTerminalInput"
                           value="<?= e($filterTerminal) ?>">
                    <div class="col-sm-8">
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary"><i class="bi bi-search text-muted"></i></span>
                            <input type="text"
                                   name="airline"
                                   id="airlineSearchInput"
                                   class="form-control"
                                   placeholder="<?= e($txt['m1_placeholder']) ?>"
                                   value="<?= e($searchAirline) ?>"
                                   autocomplete="off">
                        </div>
                    </div>
                    <div class="col-sm-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100"><?= e($txt['btn_search']) ?></button>
                        <a href="<?= e(buildPageUrl(['airline' => ''])) ?>"
                           id="airlineResetBtn"
                           class="btn btn-outline-secondary <?= $searchAirline === '' ? 'd-none' : '' ?>">
                            <?= e($txt['btn_reset']) ?>
                        </a>
                    </div>
                </form>

                <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="sticky-top">
                            <tr>
                                <th><?= e($txt['col_airline']) ?></th>
                                <th><?= e($txt['col_terminal']) ?></th>
                                <th><?= e($txt['col_guide']) ?></th>
                            </tr>
                        </thead>
                        <tbody id="airlinesTableBody">
                        <?php if (empty($airlines)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4"><?= e($txt['empty_airline']) ?></td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($airlines as $row): ?>
                                <?php
                                $mapsUrl  = $terminalMapsUrls[$row['terminal_code']] ?? 'https://www.google.com/maps/search/?api=1&query=Bandara+Internasional+Soekarno-Hatta';
                                $shareMsg = shareMessageForAirline($row, $lang);
                                $waUrl    = 'https://wa.me/?text=' . rawurlencode($shareMsg);
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-body"><?= e($row['airline_name']) ?></div>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                            <?= e($row['airline_code']) ?> &bull; <?= e($row['flight_type']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success badge-terminal"><?= e($row['terminal_code']) ?></span>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-body mb-1">
                                            <i class="bi bi-pin-map-fill text-success me-1"></i><?= e($row['pickup_zone']) ?>
                                        </div>
                                        <div class="small text-muted mb-2"><?= e($row['transit_guide']) ?></div>
                                        <div class="d-flex flex-wrap gap-1">
                                            <a href="<?= e($mapsUrl) ?>"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-outline-primary btn-sm py-0 px-2"
                                               style="font-size:0.75rem;">
                                                <i class="bi bi-map me-1"></i><?= e($txt['btn_maps']) ?>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-outline-secondary btn-sm py-0 px-2 copy-info-btn"
                                                    style="font-size:0.75rem;"
                                                    data-copy="<?= e($shareMsg) ?>">
                                                <i class="bi bi-clipboard me-1"></i><span><?= e($txt['btn_copy']) ?></span>
                                            </button>
                                            <a href="<?= e($waUrl) ?>"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-outline-success btn-sm py-0 px-2"
                                               style="font-size:0.75rem;">
                                                <i class="bi bi-whatsapp me-1"></i><?= e($txt['btn_wa']) ?>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Modul 2: Panduan Langkah demi Langkah Penumpang -->
            <section id="modul-alur" class="card section-card p-4 mb-4">
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-list-check text-success me-2"></i><?= e($txt['m_flow_title']) ?>
                </h2>
                <small class="text-muted d-block mb-3"><?= e($txt['m_flow_desc']) ?></small>

                <ul class="nav nav-pills nav-fill gap-2 mb-3" id="flowTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active py-1 px-2 small fw-semibold" id="tab-depart-btn" data-bs-toggle="pill" data-bs-target="#tab-depart" type="button" role="tab">
                            <i class="bi bi-airplane-fill me-1"></i><?= e($txt['tab_depart']) ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-1 px-2 small fw-semibold" id="tab-arrive-btn" data-bs-toggle="pill" data-bs-target="#tab-arrive" type="button" role="tab">
                            <i class="bi bi-luggage-fill me-1"></i><?= e($txt['tab_arrive']) ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-1 px-2 small fw-semibold" id="tab-transit-btn" data-bs-toggle="pill" data-bs-target="#tab-transit" type="button" role="tab">
                            <i class="bi bi-arrow-left-right me-1"></i><?= e($txt['tab_transit']) ?>
                        </button>
                    </li>
                </ul>

                <div class="tab-content small">
                    <!-- Tab Berangkat -->
                    <div class="tab-pane fade show active" id="tab-depart" role="tabpanel">
                        <div class="d-flex flex-column gap-2">
                            <?php
                            $departSteps = $lang === 'en' ? [
                                ['Check Your Terminal First', 'Look up your airline above and confirm with your e-ticket so you head straight to the right terminal (1B, 1C, 2D, 2E, 2F, or 3).'],
                                ['Bring an Empty Reusable Bottle', 'Liquids over 100 ml are restricted at security screening, so bring an empty tumbler/bottle through X-Ray and refill for free inside the boarding area.'],
                                ['Check-in & Baggage Drop', 'Arrive 2 hours before domestic or 3 hours before international flights. Use self check-in kiosks if traveling without checked luggage.'],
                                ['Security, Immigration & Water Refill', 'After security/immigration (for 2F & 3), locate the nearest Water Refill Station & Charging Point before boarding.'],
                            ] : [
                                ['Cek Terminal Sebelum Berangkat', 'Pastikan terminal maskapai Anda di Modul 1 dan cocokkan dengan e-ticket (Terminal 1B, 1C, 2D, 2E, 2F, atau 3) agar tidak nyasar.'],
                                ['Bawa Botol Minum Kosong', 'Jangan bawa cairan >100 ml saat melewati pemeriksaan X-Ray; bawa botol kosong lalu isi ulang gratis di Water Refill Station area ruang tunggu.'],
                                ['Check-in & Drop Bagasi Tepat Waktu', 'Tiba 2 jam sebelum penerbangan domestik atau 3 jam sebelum internasional. Manfaatkan mesin self check-in bila tidak membawa bagasi tercatat.'],
                                ['Manfaatkan Fasilitas Sebelum Boarding', 'Setelah melewati pemeriksaan keamanan/imigrasi (T2F & T3), isi ulang air minum dan baterai gawai di fasilitas hijau dekat gate Anda.'],
                            ];
                            foreach ($departSteps as $idx => $step):
                            ?>
                                <div class="d-flex gap-2 align-items-start p-2 rounded-2 bg-body-tertiary border">
                                    <span class="step-badge bg-success text-white"><?= $idx + 1 ?></span>
                                    <div>
                                        <div class="fw-semibold text-body"><?= e($step[0]) ?></div>
                                        <div class="text-muted"><?= e($step[1]) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Tab Mendarat & Penjemput -->
                    <div class="tab-pane fade" id="tab-arrive" role="tabpanel">
                        <div class="d-flex flex-column gap-2">
                            <?php
                            $arriveSteps = $lang === 'en' ? [
                                ['Claim Baggage & Exit Arrival Gate', 'Follow "Baggage Claim" signs (and Immigration/Customs for international arrivals at T2F & T3), then exit to the arrival hall.'],
                                ['Taking Public Transit (Train / Bus)', 'For Airport Train, follow "Skytrain / Kereta Bandara" signs (free ride). For DAMRI / JA Connexion buses, go to the terminal bus shelter on the ground floor.'],
                                ['Ride-Hailing & Official Taxis', 'Follow signs to Official Taxi queues at arrival curbside, or walk to the Online Transport Hub in the Parking Building for Grab/Gojek.'],
                                ['For Family Pickup Drivers', 'Wait in the Parking Building until the passenger is ready at the designated Arrival Gate/Pillar to avoid traffic congestion and wasted fuel.'],
                            ] : [
                                ['Ambil Bagasi & Keluar Pintu Kedatangan', 'Ikuti papan petunjuk "Baggage Claim" (serta Imigrasi & Bea Cukai untuk kedatangan internasional di T2F & T3) menuju selasar kedatangan.'],
                                ['Naik Transportasi Umum (KA Bandara / Bus)', 'Untuk KA Bandara, ikuti tanda "Skytrain / Kereta Bandara" (gratis). Untuk Bus DAMRI / JA Connexion, menuju shelter bus di lantai dasar/pelataran terminal.'],
                                ['Taksi Resmi & Transportasi Daring', 'Untuk taksi resmi/taksi listrik, menuju antrean taksi di curbside kedatangan. Untuk ojek/taksi online, berjalan ke Online Transport Hub di Gedung Parkir.'],
                                ['Panduan Penjemput Kendaraan Pribadi', 'Disarankan menunggu di Gedung Parkir hingga penumpang siap di Gate/Pilar Kedatangan agar jalur penjemputan tidak macet dan boros BBM.'],
                            ];
                            foreach ($arriveSteps as $idx => $step):
                            ?>
                                <div class="d-flex gap-2 align-items-start p-2 rounded-2 bg-body-tertiary border">
                                    <span class="step-badge bg-primary text-white"><?= $idx + 1 ?></span>
                                    <div>
                                        <div class="fw-semibold text-body"><?= e($step[0]) ?></div>
                                        <div class="text-muted"><?= e($step[1]) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Tab Transit / Salah Terminal -->
                    <div class="tab-pane fade" id="tab-transit" role="tabpanel">
                        <div class="d-flex flex-column gap-2">
                            <?php
                            $transitSteps = $lang === 'en' ? [
                                ['Do Not Panic or Take Paid Taxis Between Terminals', 'All passenger terminals (Terminal 1, 2, 3) and the Airport Train Station are connected internally for free.'],
                                ['Use the Free Skytrain (Kalayang)', 'Head to the Skytrain station inside your terminal (Level 2/connecting walkway). Check the platform direction board (T1 <-> T2 <-> T3 <-> Train Station).'],
                                ['Alternative: Free Inter-Terminal Shuttle Bus', 'If Skytrain is outside operating hours or under maintenance, take the free Airport Shuttle Bus at the ground-floor arrival curbside.'],
                            ] : [
                                ['Jangan Panik & Jangan Naik Taksi Berbayar Antar-Terminal', 'Seluruh terminal penumpang (Terminal 1, 2, 3) dan Stasiun Kereta Bandara sudah terhubung secara gratis di dalam kawasan bandara.'],
                                ['Gunakan Skytrain (Kalayang) Gratis', 'Menuju Stasiun Skytrain di lantai penghubung terminal. Perhatikan papan arah peron (Terminal 1 <-> Terminal 2 <-> Terminal 3 <-> Stasiun KA Bandara).'],
                                ['Alternatif: Shuttle Bus Gratis Antar-Terminal', 'Jika di luar jam operasi Skytrain, gunakan Shuttle Bus gratis pengelola bandara di halte kedatangan lantai dasar tiap terminal.'],
                            ];
                            foreach ($transitSteps as $idx => $step):
                            ?>
                                <div class="d-flex gap-2 align-items-start p-2 rounded-2 bg-body-tertiary border">
                                    <span class="step-badge bg-info text-dark"><?= $idx + 1 ?></span>
                                    <div>
                                        <div class="fw-semibold text-body"><?= e($step[0]) ?></div>
                                        <div class="text-muted"><?= e($step[1]) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Modul 3: Panduan Transportasi Menuju & Pulang dari Bandara -->
            <section id="modul-transportasi" class="card section-card p-4 mb-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">
                            <i class="bi bi-bus-front-fill text-success me-2"></i><?= e($txt['m_trans_title']) ?>
                        </h2>
                        <small class="text-muted"><?= e($txt['m_trans_desc']) ?></small>
                    </div>
                </div>

                <!-- Filter Arah Perjalanan + Pencarian Wilayah/Rute -->
                <div class="row g-2 mb-3 align-items-center">
                    <div class="col-md-7">
                        <div class="btn-group btn-group-sm w-100" role="group" aria-label="Filter Arah Perjalanan" id="transportDirectionTabs">
                            <button type="button" class="btn btn-success active" data-direction="all"><?= e($txt['dir_all']) ?></button>
                            <button type="button" class="btn btn-outline-success" data-direction="departure"><?= e($txt['dir_dep']) ?></button>
                            <button type="button" class="btn btn-outline-success" data-direction="arrival"><?= e($txt['dir_arr']) ?></button>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-body-tertiary"><i class="bi bi-geo-alt text-muted"></i></span>
                            <input type="text"
                                   id="transportSearchInput"
                                   class="form-control"
                                   placeholder="<?= e($txt['trans_placeholder']) ?>"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <!-- Filter Kategori Moda -->
                <div class="d-flex flex-wrap gap-1 mb-3" id="transportCategoryFilters">
                    <button type="button" class="btn btn-sm btn-success active" data-category="all"><?= e($txt['cat_all']) ?></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-category="Kereta"><?= e($txt['cat_train']) ?></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-category="Bus"><?= e($txt['cat_bus']) ?></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-category="Antar-Terminal"><?= e($txt['cat_shuttle']) ?></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-category="Taksi & Daring"><?= e($txt['cat_taxi']) ?></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-category="Pribadi"><?= e($txt['cat_private']) ?></button>
                </div>

                <div class="d-flex flex-column gap-3" id="transportGuideList">
                    <?php foreach ($transportGuides as $tg): ?>
                        <?php
                        $tMeta = transportCategoryMeta($tg['category']);
                        $hubMapUrl = $tg['category'] === 'Kereta'
                            ? 'https://www.google.com/maps/search/?api=1&query=Stasiun+Kereta+Bandara+Soekarno-Hatta'
                            : 'https://www.google.com/maps/search/?api=1&query=Bandara+Internasional+Soekarno-Hatta';
                        ?>
                        <article class="facility-card p-3 transport-item"
                                 data-category="<?= e($tg['category']) ?>"
                                 data-search="<?= e(mb_strtolower($tg['mode_name'] . ' ' . $tg['coverage_area'] . ' ' . $tg['terminal_access'] . ' ' . $tg['departure_guide'] . ' ' . $tg['arrival_guide'], 'UTF-8')) ?>">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2 mb-2">
                                <div>
                                    <span class="badge <?= e($tMeta['badge']) ?> mb-1">
                                        <i class="bi <?= e($tMeta['icon']) ?> me-1"></i><?= e($tg['category']) ?>
                                    </span>
                                    <h3 class="h6 fw-bold text-body mb-0"><?= e($tg['mode_name']) ?></h3>
                                </div>
                                <div class="d-flex flex-wrap gap-1 flex-shrink-0">
                                    <span class="badge bg-body-tertiary text-body border">
                                        <i class="bi bi-clock me-1"></i><?= e($tg['estimated_time']) ?>
                                    </span>
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                        <i class="bi bi-cash-coin me-1"></i><?= e($tg['estimated_fare']) ?>
                                    </span>
                                </div>
                            </div>

                            <div class="small mb-2">
                                <span class="fw-semibold text-body"><?= e($txt['lbl_coverage']) ?></span>
                                <span class="text-muted"><?= e($tg['coverage_area']) ?></span>
                            </div>
                            <div class="small mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="fw-semibold text-body"><?= e($txt['lbl_access']) ?></span>
                                    <span class="text-success fw-medium"><?= e($tg['terminal_access']) ?></span>
                                </div>
                                <a href="<?= e($hubMapUrl) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-primary btn-sm py-0 px-2"
                                   style="font-size:0.75rem;">
                                    <i class="bi bi-map me-1"></i><?= e($txt['btn_maps']) ?>
                                </a>
                            </div>

                            <div class="row g-2 small">
                                <div class="col-md-6 guide-departure">
                                    <div class="p-2 rounded-2 bg-body-tertiary border h-100">
                                        <div class="fw-semibold text-success mb-1">
                                            <i class="bi bi-box-arrow-in-right me-1"></i><?= e($txt['lbl_go_airport']) ?>
                                        </div>
                                        <div class="text-muted"><?= e($tg['departure_guide']) ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6 guide-arrival">
                                    <div class="p-2 rounded-2 bg-body-tertiary border h-100">
                                        <div class="fw-semibold text-primary mb-1">
                                            <i class="bi bi-box-arrow-right me-1"></i><?= e($txt['lbl_from_airport']) ?>
                                        </div>
                                        <div class="text-muted"><?= e($tg['arrival_guide']) ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="small text-success-emphasis mt-2">
                                <i class="bi bi-leaf me-1"></i><?= e($tg['eco_note']) ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div id="transportEmptyState" class="text-center text-muted py-4 border rounded-3 d-none mt-2">
                    <?= e($txt['empty_transport']) ?>
                </div>
            </section>

            <!-- Modul 4: Direktori Fasilitas Bandara & Fasilitas Hijau -->
            <section id="modul-fasilitas" class="card section-card p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">
                            <i class="bi bi-droplet-half text-success me-2"></i><?= e($txt['m_fac_title']) ?>
                        </h2>
                        <small class="text-muted"><?= e($txt['m_fac_desc']) ?></small>
                    </div>
                </div>

                <!-- Filter kategori fasilitas -->
                <div class="d-flex flex-wrap gap-1 mb-3" id="facilityTypeFilters">
                    <button type="button" class="btn btn-sm btn-success active" data-type="all"><?= e($txt['fac_all']) ?></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-type="Water Refill">Water Refill</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-type="Public Transit">Public Transit</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-type="Charging Point">Charging Point</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-type="Waste Sorting">Waste Sorting</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-type="Layanan Penumpang">Layanan Penumpang</button>
                </div>

                <?php if (empty($facilities)): ?>
                    <div class="text-center text-muted py-4 border rounded-3">
                        <?= e($txt['empty_facility']) ?>
                    </div>
                <?php else: ?>
                    <div class="row g-3" id="facilityList">
                        <?php foreach ($facilities as $fac): ?>
                            <?php $meta = facilityTypeMeta($fac['facility_type']); ?>
                            <div class="col-md-6 facility-item" data-facility-type="<?= e($fac['facility_type']) ?>">
                                <div class="facility-card p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge <?= e($meta['badge']) ?>">
                                            <i class="bi <?= e($meta['icon']) ?> me-1"></i><?= e($fac['facility_type']) ?>
                                        </span>
                                        <span class="badge <?= e(facilityStatusClass($fac['status'])) ?>">
                                            <?= e($fac['status']) ?>
                                        </span>
                                    </div>
                                    <div class="fw-semibold text-body"><?= e($fac['facility_name']) ?></div>
                                    <div class="small text-muted mt-1">
                                        <span class="fw-semibold text-success"><?= e($fac['terminal_code']) ?></span>
                                        &mdash; <?= e($fac['location_detail']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <!-- Kolom Kanan: Kalkulator Jam Berangkat, Simulasi & Grafik Dampak -->
        <div class="col-lg-5">
            <!-- Modul 5: Kalkulator Jam Berangkat Ideal (Anti-Telat) -->
            <section id="modul-waktu" class="card section-card p-4 mb-4">
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-alarm-fill text-success me-2"></i><?= e($txt['m_time_title']) ?>
                </h2>
                <small class="text-muted d-block mb-3"><?= e($txt['m_time_desc']) ?></small>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label for="calcFlightTime" class="form-label small fw-semibold"><?= e($txt['lbl_flight_time']) ?></label>
                        <input type="time" id="calcFlightTime" class="form-control form-control-sm" value="10:30">
                    </div>
                    <div class="col-6">
                        <label for="calcFlightType" class="form-label small fw-semibold"><?= e($txt['lbl_flight_type']) ?></label>
                        <select id="calcFlightType" class="form-select form-select-sm">
                            <option value="dom"><?= e($txt['opt_dom']) ?></option>
                            <option value="intl"><?= e($txt['opt_intl']) ?></option>
                        </select>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="calcTravelMode" class="form-label small fw-semibold"><?= e($txt['lbl_travel_mode']) ?></label>
                    <select id="calcTravelMode" class="form-select form-select-sm">
                        <?php if ($lang === 'en'): ?>
                            <option value="55">Airport Train + Skytrain (~55 min)</option>
                            <option value="75" selected>DAMRI / JA Connexion Bus (~1 hr 15 min)</option>
                            <option value="70">Taxi / Ride-Hailing (~1 hr 10 min)</option>
                            <option value="75">Private Car (~1 hr 15 min)</option>
                        <?php else: ?>
                            <option value="55">Kereta Bandara + Skytrain (~55 mnt)</option>
                            <option value="75" selected>Bus DAMRI / JA Connexion (~1 jam 15 mnt)</option>
                            <option value="70">Taksi / Transportasi Daring (~1 jam 10 mnt)</option>
                            <option value="75">Kendaraan Pribadi (~1 jam 15 mnt)</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="calcTravelHours" class="form-label small fw-semibold"><?= e($txt['lbl_travel_time']) ?></label>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="input-group input-group-sm">
                                <input type="number" id="calcTravelHours" class="form-control" value="1" min="0" max="23" aria-label="<?= e($txt['unit_hour']) ?>">
                                <span class="input-group-text"><?= e($txt['unit_hour']) ?></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group input-group-sm">
                                <input type="number" id="calcTravelMinutes" class="form-control" value="15" min="0" max="59" aria-label="<?= e($txt['unit_minute']) ?>">
                                <span class="input-group-text"><?= e($txt['unit_minute']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-3 rounded-3 bg-body-tertiary border mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small text-muted"><?= e($txt['res_leave_home']) ?>:</span>
                        <span class="h5 fw-bold text-success mb-0" id="resLeaveTime">07:15</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small mb-1">
                        <span class="text-muted"><?= e($txt['res_travel_dur']) ?>:</span>
                        <span class="fw-semibold text-body" id="resTravelDuration">1 jam 15 menit (75 mnt)</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small mb-1">
                        <span class="text-muted"><?= e($txt['res_arrive_term']) ?>:</span>
                        <span class="fw-semibold text-body" id="resArriveTime">08:30</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small">
                        <span class="text-muted"><?= e($txt['res_checkin_close']) ?>:</span>
                        <span class="fw-semibold text-danger" id="resCheckinClose">09:45</span>
                    </div>
                </div>
                <div class="small text-success-emphasis">
                    <i class="bi bi-droplet-fill me-1"></i><?= e($txt['res_bottle_tip']) ?>
                </div>
            </section>

            <!-- Modul 6: Simulasi Perjalanan & Water Refill -->
            <section id="modul-simulasi" class="card section-card p-4 mb-4">
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-calculator-fill text-success me-2"></i><?= e($txt['m_sim_title']) ?>
                </h2>
                <small class="text-muted d-block mb-3"><?= e($txt['m_sim_desc']) ?></small>

                <form method="POST" id="impactForm">
                    <input type="hidden" name="action" value="add_impact">

                    <div class="mb-2">
                        <label for="passengerNameInput" class="form-label small fw-semibold"><?= e($txt['lbl_name']) ?></label>
                        <input type="text"
                               id="passengerNameInput"
                               name="passenger_name"
                               class="form-control form-control-sm"
                               maxlength="100"
                               placeholder="<?= e($txt['ph_name']) ?>">
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="terminalSelect" class="form-label small fw-semibold"><?= e($txt['lbl_dest_term']) ?></label>
                            <select id="terminalSelect" name="terminal_code" class="form-select form-select-sm">
                                <?php foreach ($allowedTerminals as $term): ?>
                                    <option value="<?= e($term) ?>" <?= $defaultFormTerminal === $term ? 'selected' : '' ?>>
                                        <?= e($term) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="distanceInput" class="form-label small fw-semibold"><?= e($txt['lbl_dist']) ?></label>
                            <input type="number"
                                   id="distanceInput"
                                   name="distance_km"
                                   class="form-control form-control-sm"
                                   value="30"
                                   min="1"
                                   max="500"
                                   step="0.5"
                                   required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="transportSelect" class="form-label small fw-semibold"><?= e($txt['lbl_mode_sim']) ?></label>
                        <select id="transportSelect" name="transport_mode" class="form-select form-select-sm">
                            <?php foreach (array_keys($transportFactors) as $mode): ?>
                                <option value="<?= e($mode) ?>"><?= e($mode) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="bottlesInput" class="form-label small fw-semibold"><?= e($txt['lbl_bottles']) ?></label>
                        <input type="number"
                               id="bottlesInput"
                               name="refill_bottles"
                               class="form-control form-control-sm"
                               value="2"
                               min="0"
                               max="50"
                               required>
                    </div>

                    <div class="estimate-box p-2 px-3 mb-3 small d-flex justify-content-between align-items-center">
                        <span class="text-success-emphasis fw-medium"><?= e($txt['lbl_est']) ?></span>
                        <span class="fw-bold text-success">
                            <span id="previewCo2">4.20</span> kg CO₂ &bull; <span id="previewPlastic">40</span> g <?= $lang === 'en' ? 'plastic' : 'plastik' ?>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="bi bi-save2 me-1"></i><?= e($txt['btn_save_sim']) ?>
                    </button>
                </form>
            </section>

            <!-- Modul 7: Grafik Progres Dampak Lingkungan -->
            <section class="card section-card p-4 mb-4">
                <h2 class="h5 fw-bold mb-1">
                    <i class="bi bi-bar-chart-line-fill text-success me-2"></i><?= e($txt['m_chart_title']) ?>
                </h2>
                <small class="text-muted d-block mb-3"><?= e($txt['m_chart_desc']) ?></small>
                <canvas id="impactChart" height="200"></canvas>
            </section>

            <!-- Daftar Riwayat Simulasi Terbaru -->
            <section class="card section-card p-4">
                <h3 class="h6 fw-bold mb-2">
                    <i class="bi bi-clock-history text-success me-2"></i><?= e($txt['m_recent_title']) ?>
                </h3>
                <?php if (empty($recentLogs)): ?>
                    <p class="text-muted small mb-0"><?= e($txt['empty_recent']) ?></p>
                <?php else: ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($recentLogs as $log): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold text-body">
                                        <?= e($log['passenger_name']) ?>
                                        <span class="text-muted fw-normal">(<?= e($log['terminal_code']) ?>)</span>
                                    </div>
                                    <div class="text-muted">
                                        <?= e($log['transport_mode']) ?> &bull;
                                        <?= e(number_format((float)$log['distance_km'], 0)) ?> km &bull;
                                        <?= (int)$log['refill_bottles'] ?> <?= $lang === 'en' ? 'bottles' : 'botol' ?> (<?= e(number_format((float)$log['plastic_saved_g'], 0)) ?> g)
                                    </div>
                                    <div class="text-secondary" style="font-size:0.75rem;">
                                        <?= e($log['log_date']) ?>
                                    </div>
                                </div>
                                <span class="badge bg-success-subtle text-success-emphasis flex-shrink-0">
                                    -<?= e(number_format((float)$log['co2_saved_kg'], 2)) ?> kg CO₂
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <!-- Kotak Ringkas Kontak Resmi Bandara & Transportasi -->
    <section class="card section-card p-4 mt-4" aria-label="Kontak Resmi">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1">
                    <i class="bi bi-headset text-success me-2"></i><?= e($txt['contact_title']) ?>
                </h2>
                <small class="text-muted"><?= e($txt['contact_desc']) ?></small>
            </div>
        </div>
        <div class="row g-3 small">
            <div class="col-md-4">
                <div class="facility-card p-3 h-100 bg-body-tertiary">
                    <div class="fw-bold text-body mb-1">
                        <i class="bi bi-airplane-engines text-success me-1"></i>InJourney Airports (CGK)
                    </div>
                    <div class="text-muted mb-1">
                        Call Center 24 Jam: <a href="tel:172" class="fw-semibold text-decoration-none text-success">172</a>
                    </div>
                    <div class="text-muted mb-1">
                        WhatsApp: <a href="https://wa.me/62816770172" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">0816-770-172</a>
                    </div>
                    <div class="text-secondary" style="font-size:0.78rem;">contact@injourneyairports.id</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="facility-card p-3 h-100 bg-body-tertiary">
                    <div class="fw-bold text-body mb-1">
                        <i class="bi bi-train-front-fill text-primary me-1"></i>KAI Commuter / KA Bandara
                    </div>
                    <div class="text-muted mb-1">
                        Contact Center: <a href="tel:021121" class="fw-semibold text-decoration-none text-success">121 / (021) 121</a>
                    </div>
                    <div class="text-muted mb-1">
                        WhatsApp: <a href="https://wa.me/62811122233121" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">0811-1222-33121</a>
                    </div>
                    <div class="text-secondary" style="font-size:0.78rem;">airport-train.kci.id</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="facility-card p-3 h-100 bg-body-tertiary">
                    <div class="fw-bold text-body mb-1">
                        <i class="bi bi-bus-front-fill text-warning me-1"></i>Perum DAMRI (Bus Bandara)
                    </div>
                    <div class="text-muted mb-1">
                        Hotline: <a href="tel:0211500825" class="fw-semibold text-decoration-none text-success">(021) 1500 825</a>
                    </div>
                    <div class="text-muted mb-1">
                        WhatsApp: <a href="https://wa.me/6281121100825" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">+62 811-2110-0825</a>
                    </div>
                    <div class="text-secondary" style="font-size:0.78rem;">damri.co.id &bull; cs@damri.co.id</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center text-muted small mt-4 pt-3 border-top">
        <?= e($txt['footer_text']) ?>
    </footer>
</div>

<!-- Modal QR Code Siap Cetak per Terminal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="qrModalLabel">
                    <i class="bi bi-qr-code-scan text-success me-2"></i><?= e($txt['qr_modal_title']) ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3"><?= e($txt['qr_modal_desc']) ?></p>

                <div class="mb-3">
                    <label for="qrTerminalSelect" class="form-label small fw-semibold"><?= e($txt['qr_choose_term']) ?></label>
                    <select id="qrTerminalSelect" class="form-select form-select-sm">
                        <option value=""><?= e($txt['all_terminals']) ?></option>
                        <?php foreach ($headerTerminals as $term): ?>
                            <option value="<?= e($term) ?>" <?= $filterTerminal === $term ? 'selected' : '' ?>>
                                <?= e($term) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="qrPrintArea" class="text-center p-4 rounded-3 border bg-body-tertiary">
                    <div class="badge bg-success mb-2">Green Passenger Hub &bull; CGK</div>
                    <h6 class="fw-bold mb-1" id="qrTerminalHeading"><?= e($activeScopeLabel) ?></h6>
                    <p class="small text-muted mb-3">
                        <?= $lang === 'en' ? 'Scan for Airline Terminal, Transit & Green Facilities' : 'Pindai untuk Panduan Terminal, Transportasi & Fasilitas Hijau' ?>
                    </p>
                    <div id="qrCodeContainer" class="d-inline-block p-3 bg-white rounded-3 border"></div>
                    <div class="small text-muted mt-2 text-break" id="qrUrlLabel" style="font-size:0.75rem;"></div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="qrCopyLinkBtn">
                    <i class="bi bi-clipboard me-1"></i><span><?= e($txt['qr_btn_copy_link']) ?></span>
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success" id="qrDownloadBtn">
                        <i class="bi bi-download me-1"></i><?= e($txt['qr_btn_download']) ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-success" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i><?= e($txt['qr_btn_print']) ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const LANG = <?= json_encode($lang, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const TERMINAL_MAPS_URLS = <?= json_encode($terminalMapsUrls, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const LABELS = {
    emptyAirline: <?= json_encode($txt['empty_airline'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    btnMaps: <?= json_encode($txt['btn_maps'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    btnCopy: <?= json_encode($txt['btn_copy'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    btnCopied: <?= json_encode($txt['btn_copied'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    btnWa: <?= json_encode($txt['btn_wa'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    allTerminals: <?= json_encode($txt['all_terminals'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
};

// 1. Grafik Progres Dampak Lingkungan (Chart.js)
const chartCtx = document.getElementById('impactChart').getContext('2d');
const impactChart = new Chart(chartCtx, {
    type: 'bar',
    data: {
        labels: <?= $chartLabels ?>,
        datasets: [
            {
                label: LANG === 'en' ? 'CO₂ Saved (kg)' : 'CO₂ Dihemat (kg)',
                data: <?= $chartCo2 ?>,
                backgroundColor: 'rgba(5, 150, 105, 0.80)',
                borderRadius: 6
            },
            {
                label: LANG === 'en' ? 'Bottles Avoided' : 'Botol Plastik Dikurangi',
                data: <?= $chartBottles ?>,
                backgroundColor: 'rgba(14, 165, 233, 0.80)',
                borderRadius: 6
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true } }
    }
});

// 1b. Pengelola Tema Terang & Gelap
const themeOptionBtns = document.querySelectorAll('.theme-option-btn');

function applyChartTheme(theme) {
    const isDark = theme === 'dark';
    const textColor = isDark ? '#cbd5e1' : '#334155';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.16)' : 'rgba(15, 23, 42, 0.08)';
    impactChart.options.plugins.legend.labels.color = textColor;
    impactChart.options.scales.x.ticks.color = textColor;
    impactChart.options.scales.x.grid.color = gridColor;
    impactChart.options.scales.y.ticks.color = textColor;
    impactChart.options.scales.y.grid.color = gridColor;
    impactChart.update('none');
}

function applyTheme(theme, persist = false) {
    const normalized = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-bs-theme', normalized);
    themeOptionBtns.forEach((btn) => {
        const isActive = btn.getAttribute('data-theme-value') === normalized;
        btn.classList.toggle('btn-light', isActive);
        btn.classList.toggle('text-success', isActive);
        btn.classList.toggle('fw-bold', isActive);
        btn.classList.toggle('btn-outline-light', !isActive);
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
    applyChartTheme(normalized);
    if (persist) {
        try {
            localStorage.setItem('gph_theme', normalized);
        } catch (_) {}
    }
}

themeOptionBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
        applyTheme(btn.getAttribute('data-theme-value'), true);
    });
});
applyTheme(document.documentElement.getAttribute('data-bs-theme') || 'light', false);

// 2. Pratinjau Real-time Estimasi Simulasi
const transportFactors = <?= json_encode($transportFactors, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const distanceInput = document.getElementById('distanceInput');
const transportSelect = document.getElementById('transportSelect');
const bottlesInput = document.getElementById('bottlesInput');
const previewCo2 = document.getElementById('previewCo2');
const previewPlastic = document.getElementById('previewPlastic');

function updateEstimatePreview() {
    const dist = Math.max(0, parseFloat(distanceInput.value) || 0);
    const bottles = Math.max(0, parseInt(bottlesInput.value, 10) || 0);
    const factor = transportFactors[transportSelect.value] ?? 0.04;
    previewCo2.textContent = (dist * factor).toFixed(2);
    previewPlastic.textContent = String(bottles * 20);
}
[distanceInput, transportSelect, bottlesInput].forEach((el) => {
    el.addEventListener('input', updateEstimatePreview);
    el.addEventListener('change', updateEstimatePreview);
});
updateEstimatePreview();

// 3. Helper Copy to Clipboard
async function copyTextWithFeedback(btn, text) {
    const span = btn.querySelector('span');
    const prev = span ? span.textContent : '';
    try {
        await navigator.clipboard.writeText(text);
    } catch (_) {
        const ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
    }
    if (span) {
        span.textContent = LABELS.btnCopied;
        setTimeout(() => { span.textContent = prev; }, 1600);
    }
}

document.addEventListener('click', (ev) => {
    const copyBtn = ev.target.closest('.copy-info-btn');
    if (copyBtn) {
        copyTextWithFeedback(copyBtn, copyBtn.getAttribute('data-copy') || '');
    }
});

// 4. Pencarian Real-time Maskapai via AJAX + Fallback GET
const searchInput = document.getElementById('airlineSearchInput');
const activeTerminalInput = document.getElementById('activeTerminalInput');
const airlinesTableBody = document.getElementById('airlinesTableBody');
const airlineResetBtn = document.getElementById('airlineResetBtn');
const kpiAirlineCount = document.getElementById('kpiAirlineCount');
let searchTimer = null;

function buildShareText(row) {
    if (LANG === 'en') {
        return `${row.airline_name} (${row.airline_code} - ${row.flight_type}) uses ${row.terminal_code} at Soekarno-Hatta Airport.\nPickup Zone: ${row.pickup_zone}\nTransit Guide: ${row.transit_guide}`;
    }
    return `Info Terminal ${row.airline_name} (${row.airline_code} - ${row.flight_type}) di Bandara Soekarno-Hatta: ${row.terminal_code}.\nTitik Jemput: ${row.pickup_zone}\nPanduan Transit: ${row.transit_guide}`;
}

function renderAirlineRows(rows) {
    airlinesTableBody.textContent = '';
    kpiAirlineCount.textContent = String(rows.length);

    if (rows.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 3;
        td.className = 'text-center text-muted py-4';
        td.textContent = LABELS.emptyAirline;
        tr.appendChild(td);
        airlinesTableBody.appendChild(tr);
        return;
    }

    rows.forEach((row) => {
        const tr = document.createElement('tr');

        const tdAirline = document.createElement('td');
        const nameDiv = document.createElement('div');
        nameDiv.className = 'fw-semibold text-body';
        nameDiv.textContent = row.airline_name;
        const metaSpan = document.createElement('span');
        metaSpan.className = 'badge bg-secondary-subtle text-secondary-emphasis';
        metaSpan.textContent = `${row.airline_code} • ${row.flight_type}`;
        tdAirline.append(nameDiv, metaSpan);

        const tdTerminal = document.createElement('td');
        const termBadge = document.createElement('span');
        termBadge.className = 'badge bg-success badge-terminal';
        termBadge.textContent = row.terminal_code;
        tdTerminal.appendChild(termBadge);

        const tdGuide = document.createElement('td');
        const zoneDiv = document.createElement('div');
        zoneDiv.className = 'small fw-semibold text-body mb-1';
        const pinIcon = document.createElement('i');
        pinIcon.className = 'bi bi-pin-map-fill text-success me-1';
        zoneDiv.appendChild(pinIcon);
        zoneDiv.appendChild(document.createTextNode(row.pickup_zone));

        const guideDiv = document.createElement('div');
        guideDiv.className = 'small text-muted mb-2';
        guideDiv.textContent = row.transit_guide;

        const actionsDiv = document.createElement('div');
        actionsDiv.className = 'd-flex flex-wrap gap-1';

        const shareText = buildShareText(row);
        const mapsLink = document.createElement('a');
        mapsLink.href = TERMINAL_MAPS_URLS[row.terminal_code] || 'https://www.google.com/maps/search/?api=1&query=Bandara+Internasional+Soekarno-Hatta';
        mapsLink.target = '_blank';
        mapsLink.rel = 'noopener noreferrer';
        mapsLink.className = 'btn btn-outline-primary btn-sm py-0 px-2';
        mapsLink.style.fontSize = '0.75rem';
        const mapsIcon = document.createElement('i');
        mapsIcon.className = 'bi bi-map me-1';
        mapsLink.append(mapsIcon, document.createTextNode(LABELS.btnMaps));

        const copyBtn = document.createElement('button');
        copyBtn.type = 'button';
        copyBtn.className = 'btn btn-outline-secondary btn-sm py-0 px-2 copy-info-btn';
        copyBtn.style.fontSize = '0.75rem';
        copyBtn.setAttribute('data-copy', shareText);
        const copyIcon = document.createElement('i');
        copyIcon.className = 'bi bi-clipboard me-1';
        const copySpan = document.createElement('span');
        copySpan.textContent = LABELS.btnCopy;
        copyBtn.append(copyIcon, copySpan);

        const waLink = document.createElement('a');
        waLink.href = 'https://wa.me/?text=' + encodeURIComponent(shareText);
        waLink.target = '_blank';
        waLink.rel = 'noopener noreferrer';
        waLink.className = 'btn btn-outline-success btn-sm py-0 px-2';
        waLink.style.fontSize = '0.75rem';
        const waIcon = document.createElement('i');
        waIcon.className = 'bi bi-whatsapp me-1';
        waLink.append(waIcon, document.createTextNode(LABELS.btnWa));

        actionsDiv.append(mapsLink, copyBtn, waLink);
        tdGuide.append(zoneDiv, guideDiv, actionsDiv);
        tr.append(tdAirline, tdTerminal, tdGuide);
        airlinesTableBody.appendChild(tr);
    });
}

searchInput.addEventListener('input', () => {
    const query = searchInput.value.trim();
    const terminal = activeTerminalInput.value.trim();

    airlineResetBtn.classList.toggle('d-none', query === '');

    clearTimeout(searchTimer);
    searchTimer = setTimeout(async () => {
        const params = new URLSearchParams();
        params.set('ajax', 'airlines');
        if (LANG !== 'id') params.set('lang', LANG);
        if (query !== '') params.set('airline', query);
        if (terminal !== '') params.set('terminal', terminal);

        try {
            const response = await fetch('?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            if (!response.ok) return;
            const payload = await response.json();
            if (Array.isArray(payload.airlines)) {
                renderAirlineRows(payload.airlines);
            }
        } catch (_) {
            // Form GET tetap tersedia sebagai fallback
        }
    }, 180);
});

// 5. Filter Tipe Fasilitas Bandara
const filterButtons = document.querySelectorAll('#facilityTypeFilters button');
const facilityItems = document.querySelectorAll('.facility-item');

filterButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const selectedType = btn.getAttribute('data-type');
        filterButtons.forEach((b) => {
            b.classList.remove('btn-success', 'active');
            b.classList.add('btn-outline-secondary');
        });
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-success', 'active');

        facilityItems.forEach((item) => {
            const itemType = item.getAttribute('data-facility-type');
            item.classList.toggle('d-none', !(selectedType === 'all' || itemType === selectedType));
        });
    });
});

// 6. Filter Panduan Transportasi Menuju & Pulang dari Bandara
const transportDirectionBtns = document.querySelectorAll('#transportDirectionTabs button');
const transportCategoryBtns = document.querySelectorAll('#transportCategoryFilters button');
const transportSearchInput = document.getElementById('transportSearchInput');
const transportItems = document.querySelectorAll('.transport-item');
const transportEmptyState = document.getElementById('transportEmptyState');

let activeTransportDirection = 'all';
let activeTransportCategory = 'all';

function applyTransportFilters() {
    const keyword = transportSearchInput.value.trim().toLowerCase();
    let visibleCount = 0;

    transportItems.forEach((item) => {
        const itemCategory = item.getAttribute('data-category');
        const itemText = item.getAttribute('data-search') || '';
        const matchCategory = activeTransportCategory === 'all' || itemCategory === activeTransportCategory;
        const matchKeyword = keyword === '' || itemText.includes(keyword);

        if (matchCategory && matchKeyword) {
            item.classList.remove('d-none');
            visibleCount++;
        } else {
            item.classList.add('d-none');
        }

        const depBox = item.querySelector('.guide-departure');
        const arrBox = item.querySelector('.guide-arrival');
        if (activeTransportDirection === 'departure') {
            depBox.classList.remove('d-none', 'col-md-6');
            depBox.classList.add('col-12');
            arrBox.classList.add('d-none');
        } else if (activeTransportDirection === 'arrival') {
            arrBox.classList.remove('d-none', 'col-md-6');
            arrBox.classList.add('col-12');
            depBox.classList.add('d-none');
        } else {
            depBox.classList.remove('d-none', 'col-12');
            depBox.classList.add('col-md-6');
            arrBox.classList.remove('d-none', 'col-12');
            arrBox.classList.add('col-md-6');
        }
    });

    transportEmptyState.classList.toggle('d-none', visibleCount > 0);
}

transportDirectionBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
        activeTransportDirection = btn.getAttribute('data-direction');
        transportDirectionBtns.forEach((b) => {
            b.classList.remove('btn-success', 'active');
            b.classList.add('btn-outline-success');
        });
        btn.classList.remove('btn-outline-success');
        btn.classList.add('btn-success', 'active');
        applyTransportFilters();
    });
});

transportCategoryBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
        activeTransportCategory = btn.getAttribute('data-category');
        transportCategoryBtns.forEach((b) => {
            b.classList.remove('btn-success', 'active');
            b.classList.add('btn-outline-secondary');
        });
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-success', 'active');
        applyTransportFilters();
    });
});

transportSearchInput.addEventListener('input', applyTransportFilters);

// 7. Kalkulator Jam Berangkat Ideal (Anti-Telat)
const calcFlightTime = document.getElementById('calcFlightTime');
const calcFlightType = document.getElementById('calcFlightType');
const calcTravelMode = document.getElementById('calcTravelMode');
const calcTravelHours = document.getElementById('calcTravelHours');
const calcTravelMinutes = document.getElementById('calcTravelMinutes');
const resLeaveTime = document.getElementById('resLeaveTime');
const resTravelDuration = document.getElementById('resTravelDuration');
const resArriveTime = document.getElementById('resArriveTime');
const resCheckinClose = document.getElementById('resCheckinClose');

function formatMinutesToClock(totalMin) {
    const normalized = ((totalMin % 1440) + 1440) % 1440;
    const hh = String(Math.floor(normalized / 60)).padStart(2, '0');
    const mm = String(normalized % 60).padStart(2, '0');
    return `${hh}:${mm}`;
}

function formatTravelDuration(totalMin) {
    const h = Math.floor(totalMin / 60);
    const m = totalMin % 60;
    const isEn = LANG === 'en';
    const parts = [];
    if (h > 0) parts.push(`${h} ${isEn ? (h === 1 ? 'hr' : 'hrs') : 'jam'}`);
    if (m > 0 || h === 0) parts.push(`${m} ${isEn ? 'min' : 'menit'}`);
    const label = parts.join(' ');
    return h > 0 ? `${label} (${totalMin} ${isEn ? 'min' : 'mnt'})` : label;
}

function updateDepartureCalc() {
    const timeVal = calcFlightTime.value || '10:30';
    const [hh, mm] = timeVal.split(':').map((v) => parseInt(v, 10) || 0);
    const flightMinutes = hh * 60 + mm;

    const isIntl = calcFlightType.value === 'intl';
    const bufferMinutes = isIntl ? 180 : 120;
    const checkinCloseBefore = isIntl ? 60 : 45;
    const hours = Math.max(0, Math.min(23, parseInt(calcTravelHours.value, 10) || 0));
    const minutes = Math.max(0, parseInt(calcTravelMinutes.value, 10) || 0);
    const travelMin = Math.min(1440, hours * 60 + minutes);

    const arriveMin = flightMinutes - bufferMinutes;
    const leaveMin = arriveMin - travelMin;
    const checkinCloseMin = flightMinutes - checkinCloseBefore;

    resLeaveTime.textContent = formatMinutesToClock(leaveMin);
    if (resTravelDuration) {
        resTravelDuration.textContent = formatTravelDuration(travelMin);
    }
    resArriveTime.textContent = formatMinutesToClock(arriveMin);
    resCheckinClose.textContent = formatMinutesToClock(checkinCloseMin);
}

calcTravelMode.addEventListener('change', () => {
    const totalMin = parseInt(calcTravelMode.value, 10) || 0;
    calcTravelHours.value = Math.floor(totalMin / 60);
    calcTravelMinutes.value = totalMin % 60;
    updateDepartureCalc();
});
calcTravelHours.addEventListener('change', () => {
    const rawHrs = parseInt(calcTravelHours.value, 10);
    calcTravelHours.value = Number.isNaN(rawHrs) ? 0 : Math.max(0, Math.min(23, rawHrs));
    updateDepartureCalc();
});
calcTravelMinutes.addEventListener('change', () => {
    const rawMin = parseInt(calcTravelMinutes.value, 10);
    if (Number.isNaN(rawMin) || rawMin < 0) {
        calcTravelMinutes.value = 0;
    } else if (rawMin >= 60) {
        const curHrs = Math.max(0, parseInt(calcTravelHours.value, 10) || 0);
        const totalMin = Math.min(1439, curHrs * 60 + rawMin);
        calcTravelHours.value = Math.floor(totalMin / 60);
        calcTravelMinutes.value = totalMin % 60;
    }
    updateDepartureCalc();
});
[calcFlightTime, calcFlightType, calcTravelHours, calcTravelMinutes].forEach((el) => {
    el.addEventListener('input', updateDepartureCalc);
    el.addEventListener('change', updateDepartureCalc);
});
updateDepartureCalc();

// 8. Generator QR Code Siap Cetak per Terminal
const qrModalEl = document.getElementById('qrModal');
const qrTerminalSelect = document.getElementById('qrTerminalSelect');
const qrTerminalHeading = document.getElementById('qrTerminalHeading');
const qrCodeContainer = document.getElementById('qrCodeContainer');
const qrUrlLabel = document.getElementById('qrUrlLabel');
const qrCopyLinkBtn = document.getElementById('qrCopyLinkBtn');
const qrDownloadBtn = document.getElementById('qrDownloadBtn');

function getQrTargetUrl() {
    const base = window.location.origin + window.location.pathname;
    const params = new URLSearchParams();
    if (LANG !== 'id') params.set('lang', LANG);
    if (qrTerminalSelect.value !== '') params.set('terminal', qrTerminalSelect.value);
    const qs = params.toString();
    return qs ? `${base}?${qs}` : base;
}

function renderTerminalQr() {
    const targetUrl = getQrTargetUrl();
    qrTerminalHeading.textContent = qrTerminalSelect.value || LABELS.allTerminals;
    qrUrlLabel.textContent = targetUrl;
    qrCodeContainer.textContent = '';

    if (typeof QRCode === 'function') {
        new QRCode(qrCodeContainer, {
            text: targetUrl,
            width: 190,
            height: 190,
            colorDark: '#064e3b',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    } else {
        qrCodeContainer.textContent = targetUrl;
    }
}

qrTerminalSelect.addEventListener('change', renderTerminalQr);
qrModalEl.addEventListener('shown.bs.modal', renderTerminalQr);

qrCopyLinkBtn.addEventListener('click', () => {
    copyTextWithFeedback(qrCopyLinkBtn, getQrTargetUrl());
});

qrDownloadBtn.addEventListener('click', () => {
    const canvas = qrCodeContainer.querySelector('canvas');
    const img = qrCodeContainer.querySelector('img');
    const dataUrl = canvas ? canvas.toDataURL('image/png') : (img ? img.src : '');
    if (!dataUrl) return;
    const link = document.createElement('a');
    const slug = (qrTerminalSelect.value || 'semua-terminal').toLowerCase().replace(/\s+/g, '-');
    link.href = dataUrl;
    link.download = `qr-green-passenger-${slug}.png`;
    link.click();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
