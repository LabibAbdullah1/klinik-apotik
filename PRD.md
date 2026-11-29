# Product Requirements Document (PRD)
## Sistem Informasi Klinik Pratama & Apotek Nasional — "Klinik & Apotek Utama Pekanbaru"

---

### 1. Ringkasan Eksekutif & Kepatuhan Regulasi
Aplikasi ini adalah Sistem Informasi Manajemen Klinik Pratama dan Apotek terintegrasi yang dirancang untuk memenuhi standar pelayanan kesehatan nasional di Indonesia serta standar rekayasa basis data relasional tingkat lanjut.

#### Kepatuhan Regulasi Nasional:
1. **PMK No. 24 Tahun 2022 tentang Rekam Medis Elektronik (RME):**
   - **Immutability (Kekekalan Data):** Rekam medis yang telah disimpan tidak dapat diubah (`UPDATE`) maupun dihapus (`DELETE`) oleh siapa pun, termasuk administrator sistem.
   - **Addendum/Koreksi:** Perbaikan diagnosis atau catatan klinis wajib dicatat sebagai *Addendum* terpisah yang merujuk pada `rekam_medis_id` asal beserta waktu dan identitas dokter yang mengoreksi.
2. **PMK No. 73 Tahun 2016 & Standar BPOM (Pelayanan Kefarmasian):**
   - **Manajemen Batch & FEFO (*First Expired, First Out*):** Setiap penerimaan obat dicatat berdasarkan nomor batch dan tanggal kedaluwarsa. Sistem secara otomatis memprioritaskan pengeluaran obat dari batch dengan tanggal kedaluwarsa terdekat dan memblokir pengeluaran batch yang sudah kedaluwarsa.
   - **Pelaporan Psikotropika/Narkotika & Obat Keras:** Pencatatan kartu stok otomatis di setiap transaksi mutasi obat.
3. **UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP):**
   - **Data Masking:** Nomor Induk Kependudukan (NIK) pasien disamarkan (`1471********0001`) pada lapisan *View* pelaporan sehingga staf analitik/manajemen tidak dapat melihat NIK utuh.

---

### 2. Arsitektur Teknis & Desain UI/UX (Laravel 13 + Blade)

#### Stack Teknologi:
- **Backend Framework:** Laravel 13 (PHP 8.4+), memanfaatkan *Database Transactions* (`DB::transaction`), *Pessimistic Locking* (`lockForUpdate()`), dan pemanggilan *Stored Procedure* untuk operasi kritikal.
- **Frontend:** Laravel Blade + Tailwind CSS v4 + Alpine.js.
- **Database:** MySQL 8.0+ / MariaDB 10.11+ (InnoDB Engine).

#### Identitas Visual (Tema Pink Medical Modern):
- **Palet Warna:**
  - *Primary Rose:* `#E11D48` (Rose-600) — Tombol aksi utama, indikator aktif, header aksen.
  - *Soft Blush Background:* `#FFF1F2` (Rose-50) — Latar belakang area kerja yang nyaman di mata tenaga medis.
  - *Deep Berry Text:* `#4C0519` (Rose-950) — Tipografi utama dengan kontras tinggi (memenuhi standar aksesibilitas WCAG AA).
  - *Accent Mint/Emerald:* `#10B981` — Status klinik buka, stok aman, dan verifikasi resep selesai.
- **Tata Letak:** Sidebar navigasi ramping dengan pemisahan peran yang tegas (Loket Pendaftaran, Poli Dokter, Instalasi Farmasi/Apotek, Manajemen Laporan).

---

### 3. Spesifikasi Aturan Bisnis & Alur Sistem

#### 3.1. Modul Pendaftaran & Antrean (Konkurensi Tinggi)
- Setiap jadwal praktik dokter memiliki `kuota_harian`.
- **Mekanisme Anti-Race Condition:** Saat dua petugas loket mendaftarkan pasien secara bersamaan ke jadwal dengan sisa kuota 1:
  - Transaksi menggunakan `SELECT ... FOR UPDATE` pada baris `jadwal_praktik`.
  - Petugas pertama mengunci baris, memvalidasi jumlah pendaftar aktif pada tanggal tersebut, menghasilkan `nomor_antrean` berikutnya (`MAX(nomor_antrean) + 1`), dan melakukan `COMMIT`.
  - Petugas kedua menunggu (*lock wait*), lalu setelah kunci dilepas, validasi kuota gagal (`Kuota jadwal praktik pada tanggal tersebut sudah penuh`) dan transaksi otomatis melakukan `ROLLBACK`.
- **Otomatisasi Akhir Hari:** *Database Event* berjalan setiap pukul `23:55:00` untuk mengubah status pendaftaran yang masih `'Menunggu'` pada hari tersebut menjadi `'Batal_Otomatis'`.

#### 3.2. Modul Pemeriksaan Medis & Hierarki ICD-10
- Kode ICD-10 disimpan dalam struktur pohon (*self-referencing hierarchy*):
  - Level 1: **Bab** (misal: `BAB-IX` - Penyakit Sistem Sirkulasi)
  - Level 2: **Blok** (misal: `I10-I15` - Penyakit Hipertensi)
  - Level 3: **Kategori/Subkategori** (misal: `I10` - Hipertensi Esensial Primer)
- Setiap rekam medis wajib memiliki **tepat 1 diagnosa utama** (`jenis_diagnosa = 'Utama'`, dijaga oleh *Unique Partial Index* / *Trigger*) dan boleh memiliki beberapa diagnosa sekunder (`jenis_diagnosa = 'Sekunder'`).
- *Trigger* `BEFORE UPDATE` dan `BEFORE DELETE` pada tabel `rekam_medis` akan melempar `SQLSTATE '45000'` untuk mencegah modifikasi data historis.

#### 3.3. Modul Farmasi & Algoritma FEFO Multi-Batch
- Ketika apoteker memproses penyerahan obat dari `resep_detail`:
  - Stored Procedure `sp_serahkan_obat_fefo` membuka transaksi dan mengunci seluruh batch obat terkait (`FOR UPDATE`) yang memiliki `stok_sisa > 0` dan `tanggal_kedaluwarsa > CURDATE()`, diurutkan berdasarkan `tanggal_kedaluwarsa ASC, batch_id ASC`.
  - Sistem mengalokasikan jumlah obat secara bertahap dari batch terlama hingga kebutuhan resep terpenuhi. Jika total stok seluruh batch tidak mencukupi, seluruh transaksi di-`ROLLBACK`.
  - *Trigger* pada tabel `penyerahan_obat_batch` otomatis mengurangi `stok_sisa` di tabel `obat_batch` dan menyinkronkan `stok_total` pada tabel master `obat`.

---

### 4. Kueri Laporan Wajib (Analitik RDBMS)

Berikut adalah 4 kueri laporan inti yang memenuhi kriteria *CTE, Recursive CTE, dan Window Function*:

#### Laporan 1: 10 Diagnosa Terbanyak per Bab ICD-10 (Recursive CTE + Window Function)
```sql
WITH RECURSIVE hierarki_icd AS (
    -- Anchor: Level Bab
    SELECT 
        icd_id,
        kode_icd,
        nama_penyakit,
        tingkat,
        icd_id AS bab_id,
        kode_icd AS kode_bab,
        nama_penyakit AS nama_bab
    FROM master_icd10
    WHERE parent_id IS NULL

    UNION ALL

    -- Recursive: Blok & Kategori
    SELECT 
        c.icd_id,
        c.kode_icd,
        c.nama_penyakit,
        c.tingkat,
        p.bab_id,
        p.kode_bab,
        p.nama_bab
    FROM master_icd10 c
    INNER JOIN hierarki_icd p ON c.parent_id = p.icd_id
),
hitung_diagnosa AS (
    SELECT 
        h.kode_bab,
        h.nama_bab,
        h.kode_icd,
        h.nama_penyakit,
        COUNT(rmd.rm_diagnosa_id) AS total_kasus,
        DENSE_RANK() OVER (
            PARTITION BY h.bab_id 
            ORDER BY COUNT(rmd.rm_diagnosa_id) DESC
        ) AS peringkat_bab
    FROM rekam_medis_diagnosa rmd
    JOIN hierarki_icd h ON rmd.icd_id = h.icd_id
    GROUP BY h.bab_id, h.kode_bab, h.nama_bab, h.kode_icd, h.nama_penyakit
)
SELECT * 
FROM hitung_diagnosa
WHERE peringkat_bab <= 10
ORDER BY kode_bab, peringkat_bab;
```

#### Laporan 2: Kunjungan per Poli per Bulan beserta Pertumbuhannya (CTE + Window Function `LAG`)
```sql
WITH kunjungan_bulanan AS (
    SELECT 
        pl.poli_id,
        pl.nama_poli,
        DATE_FORMAT(pd.tanggal_kunjungan, '%Y-%m') AS periode_bulan,
        COUNT(pd.pendaftaran_id) AS jumlah_kunjungan
    FROM pendaftaran pd
    JOIN jadwal_praktik jp ON pd.jadwal_id = jp.jadwal_id
    JOIN poli pl ON jp.poli_id = pl.poli_id
    WHERE pd.status_pendaftaran = 'Selesai'
    GROUP BY pl.poli_id, pl.nama_poli, DATE_FORMAT(pd.tanggal_kunjungan, '%Y-%m')
)
SELECT 
    nama_poli,
    periode_bulan,
    jumlah_kunjungan,
    LAG(jumlah_kunjungan, 1, 0) OVER (
        PARTITION BY poli_id 
        ORDER BY periode_bulan
    ) AS kunjungan_bulan_lalu,
    ROUND(
        CASE 
            WHEN LAG(jumlah_kunjungan, 1) OVER (PARTITION BY poli_id ORDER BY periode_bulan) IS NULL THEN 0
            WHEN LAG(jumlah_kunjungan, 1) OVER (PARTITION BY poli_id ORDER BY periode_bulan) = 0 THEN 100
            ELSE ((jumlah_kunjungan - LAG(jumlah_kunjungan, 1) OVER (PARTITION BY poli_id ORDER BY periode_bulan)) 
                  / LAG(jumlah_kunjungan, 1) OVER (PARTITION BY poli_id ORDER BY periode_bulan)) * 100
        END, 2
    ) AS persentase_pertumbuhan
FROM kunjungan_bulanan
ORDER BY nama_poli, periode_bulan;
```

#### Laporan 3: Peringkat Dokter per Jumlah Pasien di Setiap Poli (CTE + Window Function `RANK`)
```sql
WITH statistik_dokter AS (
    SELECT 
        pl.poli_id,
        pl.nama_poli,
        d.dokter_id,
        d.nama_dokter,
        d.no_sip,
        COUNT(rm.rekam_medis_id) AS total_pasien_ditangani
    FROM dokter d
    JOIN jadwal_praktik jp ON d.dokter_id = jp.dokter_id
    JOIN poli pl ON jp.poli_id = pl.poli_id
    LEFT JOIN pendaftaran pd ON jp.jadwal_id = pd.jadwal_id
    LEFT JOIN rekam_medis rm ON pd.pendaftaran_id = rm.pendaftaran_id
    GROUP BY pl.poli_id, pl.nama_poli, d.dokter_id, d.nama_dokter, d.no_sip
)
SELECT 
    nama_poli,
    RANK() OVER (PARTITION BY poli_id ORDER BY total_pasien_ditangani DESC) AS peringkat_poli,
    nama_dokter,
    no_sip,
    total_pasien_ditangani
FROM statistik_dokter
ORDER BY nama_poli, peringkat_poli;
```

#### Laporan 4: Obat yang Akan Kedaluwarsa dalam 60 Hari (Subquery/CTE)
```sql
WITH batch_kritis AS (
    SELECT 
        ob.batch_id,
        o.kode_obat,
        o.nama_obat,
        o.satuan,
        ob.nomor_batch,
        ob.tanggal_kedaluwarsa,
        ob.stok_sisa,
        DATEDIFF(ob.tanggal_kedaluwarsa, CURDATE()) AS sisa_hari
    FROM obat_batch ob
    JOIN obat o ON ob.obat_id = o.obat_id
    WHERE ob.stok_sisa > 0
      AND ob.tanggal_kedaluwarsa BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 60 DAY)
)
SELECT 
    kode_obat,
    nama_obat,
    nomor_batch,
    tanggal_kedaluwarsa,
    sisa_hari,
    stok_sisa,
    satuan,
    CASE 
        WHEN sisa_hari <= 14 THEN 'KRITIS (Karantina/Retur Segera)'
        WHEN sisa_hari <= 30 THEN 'WASPADA (Prioritas Utama FEFO)'
        ELSE 'PERHATIAN (< 60 Hari)'
    END AS status_peringatan
FROM batch_kritis
ORDER BY sisa_hari ASC, stok_sisa DESC;
```

---

### 5. Skenario Uji Wajib & Strategi Pembuktian

#### Skenario 1: Race Condition Kuota Pendaftaran (2 Sesi Paralel)
- **Sesi A (Petugas 1):**
  ```sql
  START TRANSACTION;
  CALL sp_daftar_pasien(1, 1, '2026-11-30', 'Demam tinggi', @no_antre, @status);
  -- Tahan sebelum COMMIT untuk simulasi tabrakan
  ```
- **Sesi B (Petugas 2 - dijalankan bersamaan saat kuota tinggal 1):**
  ```sql
  START TRANSACTION;
  CALL sp_daftar_pasien(2, 1, '2026-11-30', 'Batuk pilek', @no_antre, @status);
  -- Sesi B akan tertahan (Lock Wait) hingga Sesi A melakukan COMMIT.
  -- Setelah Sesi A COMMIT, Sesi B otomatis gagal dengan pesan error kuota penuh & ROLLBACK.
  ```

#### Skenario 2: Penyerahan Resep Multi-Batch (FEFO)
- Obat *Amoxicillin 500mg* memiliki Batch A (ED: 2026-12-15, Stok: 6) dan Batch B (ED: 2027-06-20, Stok: 20).
- Resep meminta 10 tablet.
- Pemanggilan `CALL sp_serahkan_obat_fefo(1, 1)` akan otomatis memecah pengeluaran: 6 tablet dari Batch A (stok sisa menjadi 0) dan 4 tablet dari Batch B (stok sisa menjadi 16), serta memperbarui `stok_total` obat menjadi 16.

#### Skenario 3: Percobaan Mengubah/Menghapus Rekam Medis
- Eksekusi `UPDATE rekam_medis SET keluhan_utama = 'Ubah data' WHERE rekam_medis_id = 1;`
- Database menolak dengan pesan: `ERROR 1644 (45000): PELANGGARAN REGULASI PMK 24/2022: Rekam medis bersifat permanen dan tidak boleh diubah atau dihapus. Gunakan tabel rekam_medis_addendum.`

---

### 6. Pengujian Performa Index (`EXPLAIN` Sebelum & Sesudah) & Backup/Restore

#### Bukti Indexing pada Tabel `pendaftaran` ($\ge 50.000$ baris):
1. **Index 1 (`idx_pendaftaran_jadwal_tgl`):** Mempercepat perhitungan kuota harian dan pencarian antrean per jadwal dokter.
2. **Index 2 (`idx_pendaftaran_tgl_status`):** Mempercepat laporan kunjungan bulanan (`WHERE status_pendaftaran = 'Selesai' AND tanggal_kunjungan BETWEEN ...`) dari `type: ALL` (Full Table Scan 50.000+ rows) menjadi `type: range` / `ref`.
3. **Index 3 (`idx_rm_diagnosa_icd`):** Mempercepat agregasi 10 besar diagnosa ICD-10 tanpa *temporary filesort* yang berat.

#### Script Backup & Restore Database (P12):
```bash
# 1. Backup Struktur, Data, Stored Procedure, Trigger, dan Event
mysqldump -u klinik_admin -p \
  --routines \
  --triggers \
  --events \
  --single-transaction \
  --set-gtid-purged=OFF \
  db_klinik_pekanbaru > backup_klinik_pekanbaru_$(date +%Y%m%d).sql

# 2. Membuat Database Baru untuk Uji Restore
mysql -u root -p -e "CREATE DATABASE db_klinik_pekanbaru_restore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Restore ke Database Baru
mysql -u root -p db_klinik_pekanbaru_restore < backup_klinik_pekanbaru_$(date +%Y%m%d).sql

# 4. Verifikasi Objek & Jumlah Data
mysql -u root -p -e "USE db_klinik_pekanbaru_restore; SELECT COUNT(*) AS total_pendaftaran FROM pendaftaran; SHOW TRIGGERS; SHOW EVENTS;"
```