-- ============================================================================
-- DDL SISTEM INFORMASI KLINIK PRATAMA & APOTEK NASIONAL (PEKANBARU)
-- RDBMS: MySQL 8.0+ / MariaDB 10.11+
-- Normalisasi: 3NF (14 Tabel Utama + Partisi Audit Log)
-- ============================================================================

DROP DATABASE IF EXISTS db_klinik_pekanbaru;
CREATE DATABASE db_klinik_pekanbaru 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;
USE db_klinik_pekanbaru;

-- ----------------------------------------------------------------------------
-- 1. TABEL PENGGUNA SISTEM (Autentikasi Laravel 13 & RBAC)
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    user_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password VARCHAR(255) NOT NULL,
    peran ENUM('admin', 'loket', 'dokter', 'apoteker', 'manajemen') NOT NULL DEFAULT 'loket',
    is_aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 2. TABEL POLI KLINIK
-- ----------------------------------------------------------------------------
CREATE TABLE poli (
    poli_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_poli VARCHAR(10) NOT NULL,
    nama_poli VARCHAR(80) NOT NULL,
    lokasi_ruangan VARCHAR(50) NOT NULL DEFAULT 'Lantai 1',
    status_aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_poli_kode UNIQUE (kode_poli)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 3. TABEL DOKTER
-- ----------------------------------------------------------------------------
CREATE TABLE dokter (
    dokter_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    no_str VARCHAR(40) NOT NULL,
    no_sip VARCHAR(40) NOT NULL,
    nama_dokter VARCHAR(120) NOT NULL,
    spesialisasi VARCHAR(80) NOT NULL DEFAULT 'Dokter Umum',
    no_telepon VARCHAR(20) NOT NULL,
    status_aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_dokter_str UNIQUE (no_str),
    CONSTRAINT uq_dokter_sip UNIQUE (no_sip),
    CONSTRAINT fk_dokter_user FOREIGN KEY (user_id) 
        REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 4. TABEL APOTEKER (Penanggung Jawab & Pelaksana Farmasi)
-- ----------------------------------------------------------------------------
CREATE TABLE apoteker (
    apoteker_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    no_stra VARCHAR(40) NOT NULL,
    no_sipa VARCHAR(40) NOT NULL,
    nama_apoteker VARCHAR(120) NOT NULL,
    status_aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_apoteker_stra UNIQUE (no_stra),
    CONSTRAINT uq_apoteker_sipa UNIQUE (no_sipa),
    CONSTRAINT fk_apoteker_user FOREIGN KEY (user_id) 
        REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 5. TABEL PASIEN
-- ----------------------------------------------------------------------------
CREATE TABLE pasien (
    pasien_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_rm VARCHAR(20) NOT NULL,
    nik CHAR(16) NOT NULL,
    nama_pasien VARCHAR(120) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    golongan_darah ENUM('A', 'B', 'AB', 'O', 'Tidak Diketahui') NOT NULL DEFAULT 'Tidak Diketahui',
    alamat TEXT NOT NULL,
    kelurahan VARCHAR(60) NOT NULL DEFAULT 'Simpang Baru',
    kecamatan VARCHAR(60) NOT NULL DEFAULT 'Binawidya',
    kota VARCHAR(60) NOT NULL DEFAULT 'Pekanbaru',
    no_hp VARCHAR(20) NOT NULL,
    riwayat_alergi TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_pasien_norm UNIQUE (no_rm),
    CONSTRAINT uq_pasien_nik UNIQUE (nik),
    CONSTRAINT chk_pasien_nik_length CHECK (CHAR_LENGTH(nik) = 16)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 6. TABEL JADWAL PRAKTIK DOKTER
-- ----------------------------------------------------------------------------
CREATE TABLE jadwal_praktik (
    jadwal_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    poli_id INT UNSIGNED NOT NULL,
    dokter_id INT UNSIGNED NOT NULL,
    hari_praktik ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    kuota_harian INT UNSIGNED NOT NULL DEFAULT 20,
    status_jadwal ENUM('Aktif', 'Libur', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
    CONSTRAINT chk_jadwal_jam CHECK (jam_selesai > jam_mulai),
    CONSTRAINT chk_jadwal_kuota CHECK (kuota_harian BETWEEN 1 AND 100),
    CONSTRAINT fk_jadwal_poli FOREIGN KEY (poli_id) 
        REFERENCES poli(poli_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_jadwal_dokter FOREIGN KEY (dokter_id) 
        REFERENCES dokter(dokter_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 7. TABEL PENDAFTARAN & ANTREAN PASIEN
-- ----------------------------------------------------------------------------
CREATE TABLE pendaftaran (
    pendaftaran_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pasien_id BIGINT UNSIGNED NOT NULL,
    jadwal_id INT UNSIGNED NOT NULL,
    petugas_user_id BIGINT UNSIGNED NULL,
    tanggal_kunjungan DATE NOT NULL,
    nomor_antrean INT UNSIGNED NOT NULL,
    keluhan_awal VARCHAR(255) NOT NULL,
    status_pendaftaran ENUM('Menunggu', 'Diperiksa', 'Selesai', 'Batal', 'Batal_Otomatis') NOT NULL DEFAULT 'Menunggu',
    waktu_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- Aturan Bisnis 1: Nomor antrean berurutan per jadwal per tanggal & tidak boleh ganda
    CONSTRAINT uq_antrean_jadwal_tanggal UNIQUE (jadwal_id, tanggal_kunjungan, nomor_antrean),
    CONSTRAINT chk_nomor_antrean CHECK (nomor_antrean >= 1),
    CONSTRAINT fk_pendaftaran_pasien FOREIGN KEY (pasien_id) 
        REFERENCES pasien(pasien_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_pendaftaran_jadwal FOREIGN KEY (jadwal_id) 
        REFERENCES jadwal_praktik(jadwal_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_pendaftaran_petugas FOREIGN KEY (petugas_user_id) 
        REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 8. TABEL REKAM MEDIS (Immutable / Permanen sesuai PMK 24/2022)
-- ----------------------------------------------------------------------------
CREATE TABLE rekam_medis (
    rekam_medis_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pendaftaran_id BIGINT UNSIGNED NOT NULL,
    dokter_id INT UNSIGNED NOT NULL,
    waktu_periksa TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tekanan_darah VARCHAR(15) NOT NULL DEFAULT '120/80',
    suhu_tubuh DECIMAL(4,1) NOT NULL DEFAULT 36.5,
    nadi INT UNSIGNED NOT NULL DEFAULT 80,
    berat_badan DECIMAL(5,2) NOT NULL,
    tinggi_badan DECIMAL(5,2) NOT NULL,
    anamnesis TEXT NOT NULL,
    pemeriksaan_fisik TEXT NOT NULL,
    tindakan_medis TEXT NULL,
    catatan_edukasi TEXT NULL,
    CONSTRAINT uq_rm_pendaftaran UNIQUE (pendaftaran_id),
    CONSTRAINT chk_rm_suhu CHECK (suhu_tubuh BETWEEN 30.0 AND 45.0),
    CONSTRAINT chk_rm_berat CHECK (berat_badan > 0),
    CONSTRAINT fk_rm_pendaftaran FOREIGN KEY (pendaftaran_id) 
        REFERENCES pendaftaran(pendaftaran_id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_rm_dokter FOREIGN KEY (dokter_id) 
        REFERENCES dokter(dokter_id) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 9. TABEL REKAM MEDIS ADDENDUM (Koreksi Sah Rekam Medis)
-- ----------------------------------------------------------------------------
CREATE TABLE rekam_medis_addendum (
    addendum_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rekam_medis_id BIGINT UNSIGNED NOT NULL,
    dokter_id INT UNSIGNED NOT NULL,
    waktu_addendum TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    alasan_koreksi VARCHAR(255) NOT NULL,
    catatan_koreksi TEXT NOT NULL,
    CONSTRAINT fk_addendum_rm FOREIGN KEY (rekam_medis_id) 
        REFERENCES rekam_medis(rekam_medis_id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_addendum_dokter FOREIGN KEY (dokter_id) 
        REFERENCES dokter(dokter_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 10. TABEL MASTER ICD-10 (Hierarki Bab -> Blok -> Kategori)
-- ----------------------------------------------------------------------------
CREATE TABLE master_icd10 (
    icd_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id INT UNSIGNED NULL,
    kode_icd VARCHAR(15) NOT NULL,
    nama_penyakit VARCHAR(255) NOT NULL,
    tingkat ENUM('Bab', 'Blok', 'Kategori') NOT NULL,
    CONSTRAINT uq_icd_kode UNIQUE (kode_icd),
    CONSTRAINT fk_icd_parent FOREIGN KEY (parent_id) 
        REFERENCES master_icd10(icd_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 11. TABEL DIAGNOSA REKAM MEDIS (1 Utama, Banyak Sekunder)
-- ----------------------------------------------------------------------------
CREATE TABLE rekam_medis_diagnosa (
    rm_diagnosa_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rekam_medis_id BIGINT UNSIGNED NOT NULL,
    icd_id INT UNSIGNED NOT NULL,
    jenis_diagnosa ENUM('Utama', 'Sekunder') NOT NULL,
    keterangan VARCHAR(255) NULL,
    -- Trik Integritas 3NF: Kolom pembangkit menjamin maksimal 1 diagnosa 'Utama' per rekam_medis_id
    utama_guard BIGINT UNSIGNED AS (CASE WHEN jenis_diagnosa = 'Utama' THEN rekam_medis_id ELSE NULL END) STORED,
    CONSTRAINT uq_satu_diagnosa_utama UNIQUE (utama_guard),
    CONSTRAINT uq_rm_icd_unik UNIQUE (rekam_medis_id, icd_id),
    CONSTRAINT fk_rmd_rm FOREIGN KEY (rekam_medis_id) 
        REFERENCES rekam_medis(rekam_medis_id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_rmd_icd FOREIGN KEY (icd_id) 
        REFERENCES master_icd10(icd_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 12. TABEL MASTER OBAT (Standar Pelayanan Apotek Nasional)
-- ----------------------------------------------------------------------------
CREATE TABLE obat (
    obat_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_obat VARCHAR(20) NOT NULL,
    nama_obat VARCHAR(150) NOT NULL,
    zat_aktif VARCHAR(150) NOT NULL,
    golongan_obat ENUM('Bebas', 'Bebas Terbatas', 'Keras', 'Psikotropika', 'Narkotika') NOT NULL DEFAULT 'Bebas',
    bentuk_sediaan VARCHAR(50) NOT NULL DEFAULT 'Tablet',
    satuan VARCHAR(30) NOT NULL DEFAULT 'Strip',
    stok_total INT UNSIGNED NOT NULL DEFAULT 0,
    stok_minimum INT UNSIGNED NOT NULL DEFAULT 10,
    harga_jual DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT uq_obat_kode UNIQUE (kode_obat),
    CONSTRAINT chk_obat_harga CHECK (harga_jual >= 0)
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 13. TABEL BATCH OBAT (Penyimpanan per Batch & Tanggal Kedaluwarsa)
-- ----------------------------------------------------------------------------
CREATE TABLE obat_batch (
    batch_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    obat_id INT UNSIGNED NOT NULL,
    nomor_batch VARCHAR(40) NOT NULL,
    tanggal_produksi DATE NOT NULL,
    tanggal_kedaluwarsa DATE NOT NULL,
    stok_awal INT UNSIGNED NOT NULL,
    stok_sisa INT UNSIGNED NOT NULL,
    harga_beli DECIMAL(12,2) NOT NULL,
    lokasi_rak VARCHAR(30) NOT NULL DEFAULT 'RAK-A1',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_obat_nomor_batch UNIQUE (obat_id, nomor_batch),
    CONSTRAINT chk_batch_ed CHECK (tanggal_kedaluwarsa > tanggal_produksi),
    CONSTRAINT chk_batch_stok CHECK (stok_sisa <= stok_awal),
    CONSTRAINT fk_batch_obat FOREIGN KEY (obat_id) 
        REFERENCES obat(obat_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 14. TABEL RESEP OBAT (Header)
-- ----------------------------------------------------------------------------
CREATE TABLE resep (
    resep_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rekam_medis_id BIGINT UNSIGNED NOT NULL,
    no_resep VARCHAR(30) NOT NULL,
    tanggal_resep TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status_resep ENUM('Menunggu_Obat', 'Diserahkan', 'Batal') NOT NULL DEFAULT 'Menunggu_Obat',
    apoteker_id INT UNSIGNED NULL,
    waktu_serah TIMESTAMP NULL,
    CONSTRAINT uq_resep_nomor UNIQUE (no_resep),
    CONSTRAINT fk_resep_rm FOREIGN KEY (rekam_medis_id) 
        REFERENCES rekam_medis(rekam_medis_id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_resep_apoteker FOREIGN KEY (apoteker_id) 
        REFERENCES apoteker(apoteker_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 15. TABEL DETAIL RESEP OBAT
-- ----------------------------------------------------------------------------
CREATE TABLE resep_detail (
    resep_detail_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    resep_id BIGINT UNSIGNED NOT NULL,
    obat_id INT UNSIGNED NOT NULL,
    jumlah_diminta INT UNSIGNED NOT NULL,
    aturan_pakai VARCHAR(100) NOT NULL,
    catatan_racikan VARCHAR(255) NULL,
    CONSTRAINT chk_resep_jumlah CHECK (jumlah_diminta >= 1),
    CONSTRAINT fk_rd_resep FOREIGN KEY (resep_id) 
        REFERENCES resep(resep_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_rd_obat FOREIGN KEY (obat_id) 
        REFERENCES obat(obat_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 16. TABEL PENYERAHAN OBAT PER BATCH (Realisasi Multi-Batch FEFO)
-- ----------------------------------------------------------------------------
CREATE TABLE penyerahan_obat_batch (
    penyerahan_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    resep_detail_id BIGINT UNSIGNED NOT NULL,
    batch_id BIGINT UNSIGNED NOT NULL,
    jumlah_diambil INT UNSIGNED NOT NULL,
    waktu_keluar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_jumlah_diambil CHECK (jumlah_diambil >= 1),
    CONSTRAINT fk_pob_resep_detail FOREIGN KEY (resep_detail_id) 
        REFERENCES resep_detail(resep_detail_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_pob_batch FOREIGN KEY (batch_id) 
        REFERENCES obat_batch(batch_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 17. DESAIN FISIK: TABEL AUDIT LOG DENGAN PARTITION BY RANGE (P11)
-- Catatan: MySQL mensyaratkan kolom partisi menjadi bagian dari Primary Key.
-- ----------------------------------------------------------------------------
CREATE TABLE audit_log_aktivitas (
    log_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    waktu_log DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    nama_tabel VARCHAR(60) NOT NULL,
    aksi ENUM('INSERT', 'UPDATE', 'DELETE', 'BLOCKED_ATTEMPT') NOT NULL,
    record_id VARCHAR(60) NOT NULL,
    user_db VARCHAR(80) NOT NULL,
    keterangan TEXT NOT NULL,
    PRIMARY KEY (log_id, waktu_log)
) ENGINE=InnoDB
PARTITION BY RANGE (YEAR(waktu_log)) (
    PARTITION p_2024 VALUES LESS THAN (2025),
    PARTITION p_2025 VALUES LESS THAN (2026),
    PARTITION p_2026 VALUES LESS THAN (2027),
    PARTITION p_2027 VALUES LESS THAN (2028),
    PARTITION p_future VALUES LESS THAN MAXVALUE
);

-- ============================================================================
-- INDEXING STRATEGIS UNTUK PERFORMA KUERI & LAPORAN (P9, P10)
-- ============================================================================
CREATE INDEX idx_pendaftaran_tgl_status ON pendaftaran (tanggal_kunjungan, status_pendaftaran);
CREATE INDEX idx_rm_diagnosa_icd ON rekam_medis_diagnosa (icd_id, jenis_diagnosa);
CREATE INDEX idx_obat_batch_fefo ON obat_batch (obat_id, tanggal_kedaluwarsa, stok_sisa);