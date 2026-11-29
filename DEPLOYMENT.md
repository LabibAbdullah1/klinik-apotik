# Panduan Deployment & Runbook Operasional Produksi
## Sistem Informasi Klinik Pratama & Apotek Nasional (Pekanbaru)

Dokumen ini merupakan panduan resmi deployment (*production runbook*) untuk sistem rekam medis elektronik (RME) dan pelayanan kefarmasian klinik pratama yang memenuhi standar regulasi Kemenkes **PMK No. 24 Tahun 2022**, standar farmasi **PMK No. 73 Tahun 2016**, dan regulasi privasi data **UU No. 27 Tahun 2022 (UU PDP)**.

---

### 1. Spesifikasi Server Minimum (Production Baseline)

| Komponen | Spesifikasi Minimum Rekomendasi |
|---|---|
| **Sistem Operasi** | Ubuntu Server 22.04 LTS / 24.04 LTS atau RHEL 9 |
| **CPU / Prosesor** | 4 Core vCPU (x86_64) |
| **RAM / Memori** | 8 GB ECC RAM |
| **Penyimpanan** | 100 GB NVMe SSD (High IOPS untuk konkurensi database) |
| **Runtime PHP** | PHP 8.4+ (ZTS atau Non-ZTS, FPM) |
| **Database Engine**| MySQL 8.0.32+ atau MariaDB 10.6+ |
| **Web Server** | Nginx 1.24+ (Reverse Proxy + HTTP/2 + TLS 1.3) |
| **Node.js** | Node.js 20+ LTS & npm 10+ (Build frontend Vite) |

---

### 2. Ekstensi PHP 8.4 yang Diperlukan

Pastikan ekstensi PHP berikut telah terpasang dan aktif di lingkungan produksi:
```bash
sudo apt update
sudo apt install -y php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring \
                    php8.4-xml php8.4-curl php8.4-bcmath php8.4-zip \
                    php8.4-intl php8.4-opcache
```

#### Optimasi `php.ini` (`/etc/php/8.4/fpm/php.ini`):
```ini
memory_limit = 512M
upload_max_filesize = 20M
post_max_size = 25M
max_execution_time = 60
date.timezone = Asia/Jakarta

; OPcache High-Performance Configuration
opcache.enable = 1
opcache.memory_consumption = 256
opcache.interned_strings_buffer = 16
opcache.max_accelerated_files = 20000
opcache.validate_timestamps = 0
opcache.save_comments = 1
```

---

### 3. Konfigurasi Multi-Koneksi Basis Data (`.env`)

Aplikasi menggunakan arsitektur **dua akun koneksi database** untuk menjamin isolasi privasi data pasien:
1. `mysql`: Akun transaksional backend (*root/app user*) dengan akses penuh ke tabel transaksional, triggers, dan stored procedures.
2. `mysql_laporan`: Akun pelaporan khusus (*read-only*) untuk modul analitik eksekutif yang dilarang membaca tabel mentah `pasien` (akses terbatas hanya ke views seperti `vw_pasien_laporan`).

Contoh konfigurasi file `.env` produksi:
```env
APP_NAME="Klinik Pratama & Apotek Nasional"
APP_ENV=production
APP_KEY=base64:GENERATE_VIA_ARTISAN_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://klinikpekanbaru.id
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

LOG_CHANNEL=daily
LOG_LEVEL=warning

# Koneksi Utama (Transaksional Klinik & Farmasi)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_klinik_pekanbaru
DB_USERNAME=klinik_app
DB_PASSWORD=SecureAppPass#2026!

# Koneksi Pelaporan Terisolasi (Masked Reporting - UU PDP)
DB_LAPORAN_HOST=127.0.0.1
DB_LAPORAN_PORT=3306
DB_LAPORAN_DATABASE=db_klinik_pekanbaru
DB_LAPORAN_USERNAME=klinik_laporan
DB_LAPORAN_PASSWORD=PkuLaporanView#2026!

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=klinikpekanbaru.id
```

---

### 4. Eksekusi Skema Database & Privasi User Grants

Jalankan perintah SQL berurutan pada server database MySQL:
```bash
# 1. Buat database dan jalankan skema DDL 3NF
mysql -u root -p < database/sql/database_schema_ddl_3nf_constraints_indexes_partitioning.sql

# 2. Pasang Views, Function, Stored Procedures, Triggers, Events, dan Grants Keamanan
mysql -u root -p < database/sql/database_objects_views_sp_functions_triggers_events_security.sql

# 3. Masukkan data inisial ICD-10, Master Poli, Dokter, Obat, dan Akun Pengguna
mysql -u root -p < database/sql/initial_seed_data_50_000_benchmark_generator.sql

# 4. Berikan izin SELECT pelaporan non-sensitif ke user klinik_laporan
mysql -u root -p -e "
    GRANT SELECT ON db_klinik_pekanbaru.poli TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.dokter TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.jadwal_praktik TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.master_icd10 TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.rekam_medis TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.rekam_medis_diagnosa TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.pendaftaran TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.obat TO 'klinik_laporan'@'localhost';
    GRANT SELECT ON db_klinik_pekanbaru.obat_batch TO 'klinik_laporan'@'localhost';
    FLUSH PRIVILEGES;
"
```

> [!IMPORTANT]
> Jangan pernah memberikan izin `SELECT` pada tabel raw `pasien` kepada akun `klinik_laporan`. Akun pelaporan wajib mengakses data pasien melalui view `vw_pasien_laporan` yang menyamarkan NIK (`1471********0001`) demi kepatuhan UU PDP No. 27/2022.

---

### 5. Kompilasi Aset Frontend & Optimasi Cache Laravel

Jalankan rangkaian perintah build dan cache sebelum server melayani pengguna:
```bash
# Instal dependensi composer tanpa dev dependencies
composer install --no-dev --optimize-autoloader

# Kompilasi aset Vite (Tailwind CSS v4 & Alpine.js)
npm ci
npm run build

# Optimasi Cache Framework
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

---

### 6. Konfigurasi Web Server Nginx

Buat virtual host konfigurasi Nginx pada `/etc/nginx/sites-available/klinikpekanbaru.id`:
```nginx
server {
    listen 80;
    server_name klinikpekanbaru.id www.klinikpekanbaru.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name klinikpekanbaru.id www.klinikpekanbaru.id;
    root /var/www/klinik-apotik/public;

    ssl_certificate /etc/letsencrypt/live/klinikpekanbaru.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/klinikpekanbaru.id/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    index index.php;
    charset utf-8;

    # Security Headers Tambahan Level Web Server
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    # Static Assets Caching (Vite build)
    location ~* \.(css|js|woff2|woff|ttf|png|jpg|jpeg|svg|ico)$ {
        expires 1y;
        add_header Cache-Control "public, no-transform, immutable";
        access_log off;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

### 7. Konfigurasi Cron Scheduler & Background Automation

Aplikasi memiliki perintah konsol `klinik:batal-antrean-harian` yang otomatis berjalan setiap malam pukul `23:59` untuk membatalkan antrean pasien yang tidak hadir:

Tambahkan cron job pada user web server (`crontab -e -u www-data`):
```cron
* * * * * cd /var/www/klinik-apotik && php artisan schedule:run >> /dev/null 2>&1
```

---

### 8. Kredensial Akun Default untuk Pengujian & Operasional

| Peran (*Role*) | Alamat Email | Kata Sandi | Halaman Utama |
|---|---|---|---|
| **Administrator** | `admin@klinikpekanbaru.id` | `password123` | `/admin/dashboard` |
| **Loket Pendaftaran**| `loket1@klinikpekanbaru.id` | `password123` | `/loket/dashboard` |
| **Dokter Poli** | `dr.amirul@klinikpekanbaru.id` | `password123` | `/dokter/dashboard` |
| **Apoteker Farmasi** | `apt.melati@klinikpekanbaru.id` | `password123` | `/apotek/dashboard` |
| **Manajemen / Direksi**| `manajemen@klinikpekanbaru.id` | `password123` | `/laporan/dashboard` |
| **TV Display Antrean** | *Akses Terbuka (Public Display)* | *Tanpa Login* | `/antrean/display` |
