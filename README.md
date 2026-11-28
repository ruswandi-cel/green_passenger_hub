# Green Passenger Hub

Aplikasi web panduan perjalanan rendah emisi dan direktori fasilitas hijau penumpang Bandara Internasional Soekarno-Hatta (Terminal 1B, Terminal 1C, Terminal 2D, Terminal 2E, Terminal 2F, dan Terminal 3) berbasis **PHP Native (PDO)**, **MySQL/MariaDB**, **Bootstrap 5**, dan **Chart.js**.

## Struktur File
- `database.sql` — Skema database `green_passenger_hub` (`airlines`, `green_facilities`, `transport_guides`, `impact_logs`) beserta data awal (seed data).
- `config.php` — Konfigurasi koneksi PDO ke MySQL/MariaDB lokal dengan penanganan error aman.
- `index.php` — Antarmuka dashboard satu halaman dwibahasa (`ID`/`EN`) dengan filter terminal, QR Code siap cetak per terminal, cek terminal maskapai real-time/GET (+ Google Maps, Salin Info & kirim WhatsApp), panduan langkah demi langkah penumpang, panduan transportasi menuju & pulang dari bandara, direktori fasilitas bandara & fasilitas hijau, kalkulator jam berangkat ideal, simulasi perjalanan & water refill, serta grafik Chart.js.
- `README.md` — Panduan instalasi dan menjalankan aplikasi secara lokal.

## Cara Menjalankan Secara Lokal (Linux Mint: XAMPP / Apache + MariaDB)

### 1. Pastikan File Proyek Berada di Web Root
- **Jika menggunakan XAMPP:** `/opt/lampp/htdocs/green_passenger_hub/`
- **Jika menggunakan Apache bawaan Linux Mint:** `/var/www/html/green_passenger_hub/`

### 2. Import `database.sql` ke MariaDB / MySQL
**Menggunakan MariaDB bawaan Linux Mint:**
```bash
sudo mysql < /opt/lampp/htdocs/green_passenger_hub/database.sql
```

**Atau menggunakan MySQL/MariaDB milik XAMPP:**
```bash
/opt/lampp/bin/mysql -u root < /opt/lampp/htdocs/green_passenger_hub/database.sql
```
*(Tambahkan opsi `-p` jika user `root` menggunakan password, atau import melalui phpMyAdmin pada tab **Import**.)*

### 3. Sesuaikan Kredensial Database (Jika Perlu)
Buka `config.php` dan sesuaikan `$dbConfig` (`host`, `dbname`, `user`, `pass`) dengan konfigurasi MySQL/MariaDB lokal Anda. Secara default menggunakan `host=localhost`, `dbname=green_passenger_hub`, `user=root`, dan `pass=''`.

### 4. Jalankan Server & Buka di Browser
Pastikan service Apache dan MySQL/MariaDB aktif (misalnya `sudo /opt/lampp/lampp start` untuk XAMPP), lalu akses:
```
http://localhost/green_passenger_hub/
```
