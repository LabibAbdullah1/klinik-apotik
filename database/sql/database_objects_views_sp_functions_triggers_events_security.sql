-- ============================================================================
-- OBJEK DATABASE RDBMS: VIEW, FUNCTION, STORED PROCEDURE, TRIGGER, EVENT, USER
-- Database: db_klinik_pekanbaru
-- ============================================================================

USE db_klinik_pekanbaru;

-- ============================================================================
-- BAGIAN A: 4 VIEWS (Termasuk Data Masking NIK Pasien - Aturan Bisnis 7)
-- ============================================================================

-- 1. VIEW Pasien Tersamar (Melindungi NIK sesuai UU PDP & Aturan Bisnis 7)
CREATE OR REPLACE VIEW vw_pasien_laporan AS
SELECT 
    pasien_id,
    no_rm,
    CONCAT(LEFT(nik, 4), '********', RIGHT(nik, 4)) AS nik_tersamar,
    nama_pasien,
    TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) AS usia_tahun,
    jenis_kelamin,
    golongan_darah,
    kecamatan,
    kota,
    CONCAT(LEFT(no_hp, 4), '****', RIGHT(no_hp, 3)) AS no_hp_tersamar
FROM pasien;

-- 2. VIEW Antrean Harian Klinik (Untuk Display Ruang Tunggu & Loket)
CREATE OR REPLACE VIEW vw_antrean_harian AS
SELECT 
    pd.pendaftaran_id,
    pd.tanggal_kunjungan,
    pl.kode_poli,
    pl.nama_poli,
    d.nama_dokter,
    pd.nomor_antrean,
    ps.no_rm,
    ps.nama_pasien,
    pd.status_pendaftaran,
    pd.waktu_daftar
FROM pendaftaran pd
JOIN pasien ps ON pd.pasien_id = ps.pasien_id
JOIN jadwal_praktik jp ON pd.jadwal_id = jp.jadwal_id
JOIN poli pl ON jp.poli_id = pl.poli_id
JOIN dokter d ON jp.dokter_id = d.dokter_id;

-- 3. VIEW Monitoring Batch Obat & Peringatan Kedaluwarsa (Standar Farmasi)
CREATE OR REPLACE VIEW vw_stok_batch_fefo AS
SELECT 
    ob.batch_id,
    o.kode_obat,
    o.nama_obat,
    o.golongan_obat,
    o.satuan,
    ob.nomor_batch,
    ob.tanggal_kedaluwarsa,
    DATEDIFF(ob.tanggal_kedaluwarsa, CURDATE()) AS hari_menuju_ed,
    ob.stok_sisa,
    ob.lokasi_rak,
    CASE 
        WHEN ob.tanggal_kedaluwarsa <= CURDATE() THEN 'KEDALUWARSA'
        WHEN DATEDIFF(ob.tanggal_kedaluwarsa, CURDATE()) <= 60 THEN 'AKAN_KEDALUWARSA_60_HARI'
        ELSE 'AMAN'
    END AS status_batch
FROM obat_batch ob
JOIN obat o ON ob.obat_id = o.obat_id;

-- 4. VIEW Ringkasan Rekam Medis & Diagnosa Utama (Tanpa NIK Utuh)
CREATE OR REPLACE VIEW vw_laporan_kunjungan_klinis AS
SELECT 
    rm.rekam_medis_id,
    pd.tanggal_kunjungan,
    pl.nama_poli,
    d.nama_dokter,
    vpl.no_rm,
    vpl.nik_tersamar,
    vpl.nama_pasien,
    vpl.usia_tahun,
    icd.kode_icd AS kode_diagnosa_utama,
    icd.nama_penyakit AS diagnosa_utama,
    (SELECT COUNT(*) FROM rekam_medis_addendum rma WHERE rma.rekam_medis_id = rm.rekam_medis_id) AS jumlah_addendum
FROM rekam_medis rm
JOIN pendaftaran pd ON rm.pendaftaran_id = pd.pendaftaran_id
JOIN vw_pasien_laporan vpl ON pd.pasien_id = vpl.pasien_id
JOIN jadwal_praktik jp ON pd.jadwal_id = jp.jadwal_id
JOIN poli pl ON jp.poli_id = pl.poli_id
JOIN dokter d ON rm.dokter_id = d.dokter_id
LEFT JOIN rekam_medis_diagnosa rmd ON rm.rekam_medis_id = rmd.rekam_medis_id AND rmd.jenis_diagnosa = 'Utama'
LEFT JOIN master_icd10 icd ON rmd.icd_id = icd.icd_id;


-- ============================================================================
-- BAGIAN B: 1 FUNCTION & 3 STORED PROCEDURES
-- ============================================================================

DELIMITER $$

-- 1. FUNCTION: Menghitung Sisa Kuota Jadwal Praktik pada Tanggal Tertentu
CREATE FUNCTION fn_sisa_kuota_jadwal(p_jadwal_id INT UNSIGNED, p_tanggal DATE)
RETURNS INT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_kuota_maks INT DEFAULT 0;
    DECLARE v_terpakai INT DEFAULT 0;

    SELECT kuota_harian INTO v_kuota_maks
    FROM jadwal_praktik
    WHERE jadwal_id = p_jadwal_id AND status_jadwal = 'Aktif';

    IF v_kuota_maks IS NULL THEN
        RETURN 0;
    END IF;

    SELECT COUNT(*) INTO v_terpakai
    FROM pendaftaran
    WHERE jadwal_id = p_jadwal_id 
      AND tanggal_kunjungan = p_tanggal
      AND status_pendaftaran NOT IN ('Batal', 'Batal_Otomatis');

    RETURN GREATEST(0, v_kuota_maks - v_terpakai);
END$$

-- 2. STORED PROCEDURE: Pendaftaran Pasien (Aman Konkurensi / Anti-Race Condition)
CREATE PROCEDURE sp_daftar_pasien(
    IN p_pasien_id BIGINT UNSIGNED,
    IN p_jadwal_id INT UNSIGNED,
    IN p_petugas_id BIGINT UNSIGNED,
    IN p_tanggal DATE,
    IN p_keluhan VARCHAR(255),
    OUT p_nomor_antrean INT UNSIGNED,
    OUT p_pendaftaran_id BIGINT UNSIGNED
)
BEGIN
    DECLARE v_kuota_maks INT UNSIGNED;
    DECLARE v_jumlah_aktif INT UNSIGNED;
    DECLARE v_status_jadwal VARCHAR(20);
    DECLARE v_next_antrean INT UNSIGNED;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- Pessimistic Lock (FOR UPDATE) pada jadwal_praktik untuk mencegah 2 petugas berebut kuota terakhir
    SELECT kuota_harian, status_jadwal 
    INTO v_kuota_maks, v_status_jadwal
    FROM jadwal_praktik
    WHERE jadwal_id = p_jadwal_id
    FOR UPDATE;

    IF v_kuota_maks IS NULL OR v_status_jadwal <> 'Aktif' THEN
        SIGNAL SQLSTATE '45000' 
            SET MESSAGE_TEXT = 'Jadwal praktik tidak ditemukan atau sedang libur/nonaktif.';
    END IF;

    -- Hitung pendaftar aktif saat ini
    SELECT COUNT(*) INTO v_jumlah_aktif
    FROM pendaftaran
    WHERE jadwal_id = p_jadwal_id
      AND tanggal_kunjungan = p_tanggal
      AND status_pendaftaran NOT IN ('Batal', 'Batal_Otomatis');

    IF v_jumlah_aktif >= v_kuota_maks THEN
        SIGNAL SQLSTATE '45000' 
            SET MESSAGE_TEXT = 'KUOTA PENUH: Kuota harian dokter pada tanggal tersebut telah habis.';
    END IF;

    -- Generate nomor antrean berurutan per jadwal per tanggal
    SELECT COALESCE(MAX(nomor_antrean), 0) + 1 INTO v_next_antrean
    FROM pendaftaran
    WHERE jadwal_id = p_jadwal_id
      AND tanggal_kunjungan = p_tanggal;

    INSERT INTO pendaftaran (
        pasien_id, jadwal_id, petugas_user_id, tanggal_kunjungan, 
        nomor_antrean, keluhan_awal, status_pendaftaran
    ) VALUES (
        p_pasien_id, p_jadwal_id, p_petugas_id, p_tanggal, 
        v_next_antrean, p_keluhan, 'Menunggu'
    );

    SET p_pendaftaran_id = LAST_INSERT_ID();
    SET p_nomor_antrean = v_next_antrean;

    COMMIT;
END$$

-- 3. STORED PROCEDURE: Penyerahan Obat Apotek dengan Algoritma FEFO Multi-Batch
CREATE PROCEDURE sp_serahkan_resep_fefo(
    IN p_resep_id BIGINT UNSIGNED,
    IN p_apoteker_id INT UNSIGNED
)
BEGIN
    DECLARE v_done INT DEFAULT 0;
    DECLARE v_resep_detail_id BIGINT UNSIGNED;
    DECLARE v_obat_id INT UNSIGNED;
    DECLARE v_jumlah_diminta INT UNSIGNED;
    DECLARE v_sisa_kebutuhan INT UNSIGNED;
    DECLARE v_status_resep VARCHAR(30);

    -- Variabel cursor batch
    DECLARE v_batch_id BIGINT UNSIGNED;
    DECLARE v_batch_stok INT UNSIGNED;
    DECLARE v_ambil INT UNSIGNED;

    -- Cursor untuk setiap item obat dalam resep
    DECLARE cur_resep_item CURSOR FOR
        SELECT resep_detail_id, obat_id, jumlah_diminta
        FROM resep_detail
        WHERE resep_id = p_resep_id;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = 1;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- Kunci header resep
    SELECT status_resep INTO v_status_resep
    FROM resep
    WHERE resep_id = p_resep_id
    FOR UPDATE;

    IF v_status_resep IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data resep tidak ditemukan.';
    END IF;

    IF v_status_resep <> 'Menunggu_Obat' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Resep sudah diserahkan atau dibatalkan.';
    END IF;

    OPEN cur_resep_item;

    loop_item: LOOP
        FETCH cur_resep_item INTO v_resep_detail_id, v_obat_id, v_jumlah_diminta;
        IF v_done = 1 THEN
            LEAVE loop_item;
        END IF;

        SET v_sisa_kebutuhan = v_jumlah_diminta;

        -- Loop pengambilan dari batch paling cepat kedaluwarsa (FEFO) yang belum kedaluwarsa
        while_batch: WHILE v_sisa_kebutuhan > 0 DO
            SET v_batch_id = NULL;
            SET v_batch_stok = 0;

            SELECT batch_id, stok_sisa
            INTO v_batch_id, v_batch_stok
            FROM obat_batch
            WHERE obat_id = v_obat_id
              AND stok_sisa > 0
              AND tanggal_kedaluwarsa > CURDATE()
            ORDER BY tanggal_kedaluwarsa ASC, batch_id ASC
            LIMIT 1
            FOR UPDATE;

            IF v_batch_id IS NULL THEN
                SIGNAL SQLSTATE '45000' 
                    SET MESSAGE_TEXT = 'STOK TIDAK MENCUKUPI: Stok obat layak pakai (belum kedaluwarsa) tidak mencukupi untuk resep ini.';
            END IF;

            IF v_batch_stok >= v_sisa_kebutuhan THEN
                SET v_ambil = v_sisa_kebutuhan;
            ELSE
                SET v_ambil = v_batch_stok;
            END IF;

            -- Catat alokasi batch (Trigger akan otomatis memotong stok_sisa batch & stok_total obat)
            INSERT INTO penyerahan_obat_batch (resep_detail_id, batch_id, jumlah_diambil)
            VALUES (v_resep_detail_id, v_batch_id, v_ambil);

            SET v_sisa_kebutuhan = v_sisa_kebutuhan - v_ambil;
        END WHILE while_batch;

    END LOOP loop_item;

    CLOSE cur_resep_item;

    -- Tandai resep selesai diserahkan
    UPDATE resep
    SET status_resep = 'Diserahkan',
        apoteker_id = p_apoteker_id,
        waktu_serah = NOW()
    WHERE resep_id = p_resep_id;

    COMMIT;
END$$

-- 4. STORED PROCEDURE: Pembangkit Data Uji >= 50.000 Baris untuk Uji Performa Index (P9/P10)
CREATE PROCEDURE sp_generate_data_uji_pendaftaran(IN p_jumlah_baris INT)
BEGIN
    DECLARE i INT DEFAULT 1;
    DECLARE v_max_pasien BIGINT UNSIGNED;
    DECLARE v_max_jadwal INT UNSIGNED;
    DECLARE v_rand_pasien BIGINT UNSIGNED;
    DECLARE v_rand_jadwal INT UNSIGNED;
    DECLARE v_rand_tgl DATE;
    DECLARE v_antrean INT UNSIGNED;

    SELECT MAX(pasien_id) INTO v_max_pasien FROM pasien;
    SELECT MAX(jadwal_id) INTO v_max_jadwal FROM jadwal_praktik;

    -- Optimasi bulk insert agar cepat
    SET autocommit = 0;

    WHILE i <= p_jumlah_baris DO
        SET v_rand_pasien = FLOOR(1 + RAND() * v_max_pasien);
        SET v_rand_jadwal = FLOOR(1 + RAND() * v_max_jadwal);
        -- Rentang tanggal mundur hingga 730 hari (2 tahun)
        SET v_rand_tgl = DATE_SUB(CURDATE(), INTERVAL FLOOR(RAND() * 730) DAY);
        -- Nomor antrean unik berbasis urutan loop agar tidak melanggar uq_antrean_jadwal_tanggal
        SET v_antrean = 100 + i;

        INSERT IGNORE INTO pendaftaran (
            pasien_id, jadwal_id, petugas_user_id, tanggal_kunjungan,
            nomor_antrean, keluhan_awal, status_pendaftaran
        ) VALUES (
            v_rand_pasien,
            v_rand_jadwal,
            1,
            v_rand_tgl,
            v_antrean,
            'Kontrol kesehatan rutin & keluhan umum',
            ELT(FLOOR(1 + RAND() * 4), 'Selesai', 'Selesai', 'Selesai', 'Batal_Otomatis')
        );

        IF i % 5000 = 0 THEN
            COMMIT;
        END IF;

        SET i = i + 1;
    END WHILE;

    COMMIT;
    SET autocommit = 1;
END$$

DELIMITER ;


-- ============================================================================
-- BAGIAN C: 4 TRIGGERS (Immutability, Validasi Batch, Sinkronisasi Stok, Audit Log)
-- ============================================================================

DELIMITER $$

-- 1. TRIGGER MENOLAK UBAH REKAM MEDIS (Aturan Bisnis 2 & PMK 24/2022)
CREATE TRIGGER trg_rm_before_update
BEFORE UPDATE ON rekam_medis
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'PELANGGARAN REGULASI PMK 24/2022: Rekam medis bersifat permanen dan tidak boleh diubah. Gunakan tabel rekam_medis_addendum.';
END$$

-- 2. TRIGGER MENOLAK HAPUS REKAM MEDIS (Aturan Bisnis 2 & PMK 24/2022)
CREATE TRIGGER trg_rm_before_delete
BEFORE DELETE ON rekam_medis
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'PELANGGARAN REGULASI PMK 24/2022: Rekam medis tidak boleh dihapus dari sistem.';
END$$

-- 3. TRIGGER VALIDASI FEFO & POTONG STOK BATCH (Aturan Bisnis 4)
CREATE TRIGGER trg_penyerahan_batch_before_insert
BEFORE INSERT ON penyerahan_obat_batch
FOR EACH ROW
BEGIN
    DECLARE v_ed DATE;
    DECLARE v_stok INT UNSIGNED;

    SELECT tanggal_kedaluwarsa, stok_sisa 
    INTO v_ed, v_stok
    FROM obat_batch
    WHERE batch_id = NEW.batch_id;

    IF v_ed <= CURDATE() THEN
        SIGNAL SQLSTATE '45000' 
            SET MESSAGE_TEXT = 'PENOLAKAN FARMASI: Batch obat sudah kedaluwarsa dan dilarang keras diserahkan kepada pasien!';
    END IF;

    IF v_stok < NEW.jumlah_diambil THEN
        SIGNAL SQLSTATE '45000' 
            SET MESSAGE_TEXT = 'PENOLAKAN FARMASI: Jumlah pengambilan melebihi stok sisa pada batch tersebut.';
    END IF;

    -- Kurangi stok sisa batch
    UPDATE obat_batch
    SET stok_sisa = stok_sisa - NEW.jumlah_diambil
    WHERE batch_id = NEW.batch_id;
END$$

-- 4. TRIGGER MENJAGA SINKRONISASI STOK TOTAL OBAT & MENCATAT AUDIT LOG (Aturan Bisnis 5)
CREATE TRIGGER trg_obat_batch_after_update
AFTER UPDATE ON obat_batch
FOR EACH ROW
BEGIN
    -- Sinkronkan stok_total di tabel master obat agar selalu sama dengan SUM(stok_sisa) seluruh batch
    UPDATE obat
    SET stok_total = (
        SELECT COALESCE(SUM(stok_sisa), 0)
        FROM obat_batch
        WHERE obat_id = NEW.obat_id
    )
    WHERE obat_id = NEW.obat_id;

    -- Catat mutasi stok ke tabel audit log berpartisi
    INSERT INTO audit_log_aktivitas (waktu_log, nama_tabel, aksi, record_id, user_db, keterangan)
    VALUES (
        NOW(),
        'obat_batch',
        'UPDATE',
        CAST(NEW.batch_id AS CHAR),
        CURRENT_USER(),
        CONCAT('Mutasi stok batch ', NEW.nomor_batch, ' (Obat ID: ', NEW.obat_id, ') dari ', OLD.stok_sisa, ' menjadi ', NEW.stok_sisa)
    );
END$$

-- Trigger Tambahan: Sinkronisasi stok_total saat penerimaan batch baru (INSERT)
CREATE TRIGGER trg_obat_batch_after_insert
AFTER INSERT ON obat_batch
FOR EACH ROW
BEGIN
    UPDATE obat
    SET stok_total = (
        SELECT COALESCE(SUM(stok_sisa), 0)
        FROM obat_batch
        WHERE obat_id = NEW.obat_id
    )
    WHERE obat_id = NEW.obat_id;

    INSERT INTO audit_log_aktivitas (waktu_log, nama_tabel, aksi, record_id, user_db, keterangan)
    VALUES (
        NOW(),
        'obat_batch',
        'INSERT',
        CAST(NEW.batch_id AS CHAR),
        CURRENT_USER(),
        CONCAT('Penerimaan batch baru ', NEW.nomor_batch, ' sebanyak ', NEW.stok_awal, ' unit.')
    );
END$$

DELIMITER ;


-- ============================================================================
-- BAGIAN D: 1 SCHEDULED EVENT (Pembatalan Otomatis Antrean Tidak Hadir - Aturan 6)
-- ============================================================================
SET GLOBAL event_scheduler = ON;

DELIMITER $$

CREATE EVENT evt_auto_batal_antrean_harian
ON SCHEDULE EVERY 1 DAY
STARTS CONCAT(CURDATE(), ' 23:55:00')
DO
BEGIN
    DECLARE v_jumlah_batal INT DEFAULT 0;

    UPDATE pendaftaran
    SET status_pendaftaran = 'Batal_Otomatis'
    WHERE tanggal_kunjungan <= CURDATE()
      AND status_pendaftaran = 'Menunggu';

    SET v_jumlah_batal = ROW_COUNT();

    IF v_jumlah_batal > 0 THEN
        INSERT INTO audit_log_aktivitas (waktu_log, nama_tabel, aksi, record_id, user_db, keterangan)
        VALUES (
            NOW(),
            'pendaftaran',
            'UPDATE',
            'BATCH_EVENT',
            'EVENT_SCHEDULER',
            CONCAT('Event akhir hari membatalkan ', v_jumlah_batal, ' antrean pasien yang tidak hadir.')
        );
    END IF;
END$$

DELIMITER ;


-- ============================================================================
-- BAGIAN E: KEAMANAN DATABASE - 3 USER (Aplikasi, Laporan, Admin - P7)
-- ============================================================================

DROP USER IF EXISTS 'klinik_app'@'localhost';
DROP USER IF EXISTS 'klinik_laporan'@'localhost';
DROP USER IF EXISTS 'klinik_admin'@'localhost';

-- 1. User Aplikasi (Laravel 13 Backend): CRUD operasional & eksekusi SP, TANPA hak DROP/ALTER/DELETE rekam medis
CREATE USER 'klinik_app'@'localhost' IDENTIFIED BY 'PkuKlinikApp#2026!';
GRANT SELECT, INSERT, UPDATE ON db_klinik_pekanbaru.* TO 'klinik_app'@'localhost';
GRANT DELETE ON db_klinik_pekanbaru.resep_detail TO 'klinik_app'@'localhost';
GRANT EXECUTE ON PROCEDURE db_klinik_pekanbaru.sp_daftar_pasien TO 'klinik_app'@'localhost';
GRANT EXECUTE ON PROCEDURE db_klinik_pekanbaru.sp_serahkan_resep_fefo TO 'klinik_app'@'localhost';
GRANT EXECUTE ON FUNCTION db_klinik_pekanbaru.fn_sisa_kuota_jadwal TO 'klinik_app'@'localhost';

-- 2. User Laporan (Analis / Manajemen): HANYA BISA MEMBACA VIEW (NIK Pasien otomatis tersamar!)
CREATE USER 'klinik_laporan'@'localhost' IDENTIFIED BY 'PkuLaporanView#2026!';
GRANT SELECT ON db_klinik_pekanbaru.vw_pasien_laporan TO 'klinik_laporan'@'localhost';
GRANT SELECT ON db_klinik_pekanbaru.vw_antrean_harian TO 'klinik_laporan'@'localhost';
GRANT SELECT ON db_klinik_pekanbaru.vw_stok_batch_fefo TO 'klinik_laporan'@'localhost';
GRANT SELECT ON db_klinik_pekanbaru.vw_laporan_kunjungan_klinis TO 'klinik_laporan'@'localhost';

-- 3. User Admin Database (DBA): Akses penuh pemeliharaan & backup
CREATE USER 'klinik_admin'@'localhost' IDENTIFIED BY 'PkuDbaAdmin#2026!';
GRANT ALL PRIVILEGES ON db_klinik_pekanbaru.* TO 'klinik_admin'@'localhost' WITH GRANT OPTION;

FLUSH PRIVILEGES;