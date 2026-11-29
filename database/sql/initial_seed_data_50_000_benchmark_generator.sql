-- ============================================================================
-- DATA AWAL (SEED) & PEMBANGKIT DATA UJI 50.000+ BARIS
-- Database: db_klinik_pekanbaru
-- ============================================================================

USE db_klinik_pekanbaru;

-- 1. SEED USERS (Password hash bcrypt standar Laravel untuk 'password123')
INSERT INTO users (nama_lengkap, email, password, peran) VALUES
('Rizky Pratama, S.Kom', 'admin@klinikpekanbaru.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Siti Rahmawati, A.Md.Kes', 'loket1@klinikpekanbaru.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'loket'),
('dr. Tengku Amirul Hakim', 'dr.amirul@klinikpekanbaru.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dokter'),
('dr. Cut Nabila Putri, Sp.A', 'dr.nabila@klinikpekanbaru.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dokter'),
('drg. Hendra Wijaya', 'drg.hendra@klinikpekanbaru.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dokter'),
('apt. Melati Kusuma, S.Farm', 'apt.melati@klinikpekanbaru.id', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'apoteker');

-- 2. SEED POLI KLINIK PRATAMA
INSERT INTO poli (kode_poli, nama_poli, lokasi_ruangan) VALUES
('POL-UMM', 'Poli Umum & Penyakit Dalam Dasar', 'Lantai 1 - Sayap Rose'),
('POL-KIA', 'Poli Kesehatan Ibu & Anak (KIA)', 'Lantai 1 - Sayap Sakura'),
('POL-GIG', 'Poli Gigi & Mulut', 'Lantai 2 - Ruang 201');

-- 3. SEED DOKTER
INSERT INTO dokter (user_id, no_str, no_sip, nama_dokter, spesialisasi, no_telepon) VALUES
(3, 'STR-1471-0019283', 'SIP-440/DINKES-PKU/2024/011', 'dr. Tengku Amirul Hakim', 'Dokter Umum', '081275110011'),
(4, 'STR-1471-0029384', 'SIP-440/DINKES-PKU/2024/012', 'dr. Cut Nabila Putri, Sp.A', 'Spesialis Anak', '081275110012'),
(5, 'STR-1471-0039485', 'SIP-440/DINKES-PKU/2024/013', 'drg. Hendra Wijaya', 'Dokter Gigi', '081275110013');

-- 4. SEED APOTEKER
INSERT INTO apoteker (user_id, no_stra, no_sipa, nama_apoteker) VALUES
(6, 'STRA-19950412/2021-147101', 'SIPA-449/DINKES-PKU/2024/088', 'apt. Melati Kusuma, S.Farm');

-- 5. SEED PASIEN (Domisili Pekanbaru, NIK 16 Digit Valid)
INSERT INTO pasien (no_rm, nik, nama_pasien, tanggal_lahir, jenis_kelamin, golongan_darah, alamat, kelurahan, kecamatan, kota, no_hp, riwayat_alergi) VALUES
('RM-2026-00001', '1471081504920001', 'Budi Santoso', '1992-04-15', 'L', 'O', 'Jl. HR. Soebrantas Km. 12 No. 45', 'Tuah Karya', 'Tuah Madani', 'Pekanbaru', '081365441101', 'Tidak ada'),
('RM-2026-00002', '1471046208980002', 'Aisyah Humaira', '1998-08-22', 'P', 'A', 'Jl. Sudirman Gg. Melati No. 18', 'Tangkerang Tengah', 'Marpoyan Damai', 'Pekanbaru', '081365441102', 'Alergi Penisilin'),
('RM-2026-00003', '1471011011190003', 'Muhammad Al-Fatih', '2019-11-10', 'L', 'B', 'Jl. Riau Ujung Perum Griya Indah B4', 'Air Hitam', 'Payung Sekaki', 'Pekanbaru', '081365441103', 'Tidak ada'),
('RM-2026-00004', '1471075503850004', 'Ratna Dewi Sari', '1985-03-15', 'P', 'AB', 'Jl. Kaharuddin Nasution No. 102', 'Simpang Tiga', 'Bukit Raya', 'Pekanbaru', '081365441104', 'Alergi Seafood'),
('RM-2026-00005', '1471092107780005', 'Zulkifli Harahap', '1978-07-21', 'L', 'O', 'Jl. Paus No. 77', 'Wonorejo', 'Marpoyan Damai', 'Pekanbaru', '081365441105', 'Tidak ada');

-- 6. SEED JADWAL PRAKTIK (Termasuk jadwal kuota kecil untuk uji race condition)
INSERT INTO jadwal_praktik (poli_id, dokter_id, hari_praktik, jam_mulai, jam_selesai, kuota_harian, status_jadwal) VALUES
(1, 1, 'Senin', '08:00:00', '14:00:00', 25, 'Aktif'),
(2, 2, 'Senin', '09:00:00', '15:00:00', 20, 'Aktif'),
(3, 3, 'Senin', '10:00:00', '16:00:00', 15, 'Aktif'),
(1, 1, 'Selasa', '08:00:00', '14:00:00', 2, 'Aktif'); -- Kuota 2 khusus untuk simulasi uji konkurensi

-- 7. SEED HIERARKI MASTER ICD-10 (Bab -> Blok -> Kategori)
-- Bab IX: Sistem Sirkulasi
INSERT INTO master_icd10 (icd_id, parent_id, kode_icd, nama_penyakit, tingkat) VALUES
(1, NULL, 'BAB-IX', 'Penyakit Sistem Sirkulasi (I00-I99)', 'Bab'),
(2, 1, 'I10-I15', 'Penyakit Hipertensi', 'Blok'),
(3, 2, 'I10', 'Hipertensi Esensial (Primer)', 'Kategori'),
(4, 2, 'I11.9', 'Penyakit Jantung Hipertensi Tanpa Gagal Jantung', 'Kategori'),
-- Bab X: Sistem Pernapasan
(5, NULL, 'BAB-X', 'Penyakit Sistem Pernapasan (J00-J99)', 'Bab'),
(6, 5, 'J00-J06', 'Infeksi Saluran Pernapasan Akut Bagian Atas (ISPA)', 'Blok'),
(7, 6, 'J00', 'Nasofaringitis Akut (Common Cold)', 'Kategori'),
(8, 6, 'J06.9', 'Infeksi Saluran Pernapasan Atas Akut, Tidak Spesifik', 'Kategori'),
-- Bab XI: Sistem Pencernaan
(9, NULL, 'BAB-XI', 'Penyakit Sistem Pencernaan (K00-K93)', 'Bab'),
(10, 9, 'K20-K31', 'Penyakit Esofagus, Lambung, dan Duodenum', 'Blok'),
(11, 10, 'K29.7', 'Gastritis, Tidak Spesifik', 'Kategori'),
(12, 10, 'K30', 'Dispepsia Fungsional', 'Kategori');

-- 8. SEED MASTER OBAT & BATCH (Mendukung Skenario FEFO Multi-Batch & Peringatan ED < 60 Hari)
INSERT INTO obat (obat_id, kode_obat, nama_obat, zat_aktif, golongan_obat, bentuk_sediaan, satuan, stok_minimum, harga_jual) VALUES
(1, 'OBT-001', 'Paracetamol 500 mg', 'Paracetamol', 'Bebas', 'Tablet', 'Tablet', 50, 1500.00),
(2, 'OBT-002', 'Amoxicillin Trihydrate 500 mg', 'Amoxicillin', 'Keras', 'Kaplet', 'Kaplet', 30, 3500.00),
(3, 'OBT-003', 'Amlodipine Besylate 5 mg', 'Amlodipine', 'Keras', 'Tablet', 'Tablet', 40, 4000.00),
(4, 'OBT-004', 'Omeprazole 20 mg', 'Omeprazole', 'Keras', 'Kapsul', 'Kapsul', 30, 5000.00);

-- Masukkan Batch Obat (Trigger otomatis memperbarui stok_total di tabel obat!)
INSERT INTO obat_batch (obat_id, nomor_batch, tanggal_produksi, tanggal_kedaluwarsa, stok_awal, stok_sisa, harga_beli, lokasi_rak) VALUES
-- Paracetamol: Batch 1 akan kedaluwarsa dalam 25 hari (stok 6), Batch 2 kedaluwarsa 2028 (stok 100)
(1, 'BATCH-PCT-24A', '2024-12-20', DATE_ADD(CURDATE(), INTERVAL 25 DAY), 50, 6, 800.00, 'RAK-BEBAS-01'),
(1, 'BATCH-PCT-26B', '2026-01-10', '2028-01-10', 100, 100, 850.00, 'RAK-BEBAS-01'),
-- Amoxicillin: Batch 1 kedaluwarsa dalam 45 hari (stok 5), Batch 2 kedaluwarsa 2027 (stok 80)
(2, 'BATCH-AMX-24X', '2024-11-01', DATE_ADD(CURDATE(), INTERVAL 45 DAY), 40, 5, 2000.00, 'RAK-KERAS-02'),
(2, 'BATCH-AMX-26Y', '2026-02-15', '2027-08-15', 80, 80, 2100.00, 'RAK-KERAS-02'),
-- Amlodipine & Omeprazole
(3, 'BATCH-AML-26A', '2026-03-01', '2028-03-01', 120, 120, 2400.00, 'RAK-KERAS-03'),
(4, 'BATCH-OMP-25Z', '2025-01-15', DATE_ADD(CURDATE(), INTERVAL 12 DAY), 30, 15, 3100.00, 'RAK-KERAS-04');

-- 9. SEED TRANSAKSI KLINIS AWAL (Pendaftaran -> Rekam Medis -> Diagnosa -> Resep -> Penyerahan FEFO)
CALL sp_daftar_pasien(1, 1, 2, CURDATE(), 'Demam sejak 2 hari lalu disertai nyeri tenggorokan', @antrean1, @daftar1);
CALL sp_daftar_pasien(2, 1, 2, CURDATE(), 'Sakit kepala bagian belakang dan tengkuk terasa berat', @antrean2, @daftar2);

-- Dokter memeriksa pasien 1 & menyimpan Rekam Medis
UPDATE pendaftaran SET status_pendaftaran = 'Selesai' WHERE pendaftaran_id = @daftar1;

INSERT INTO rekam_medis (
    pendaftaran_id, dokter_id, tekanan_darah, suhu_tubuh, nadi, berat_badan, tinggi_badan,
    anamnesis, pemeriksaan_fisik, tindakan_medis, catatan_edukasi
) VALUES (
    @daftar1, 1, '118/78', 38.4, 92, 68.50, 170.00,
    'Pasien mengeluh demam naik turun 2 hari, batuk kering, nyeri menelan.',
    'Faring hiperemis (+), tonsil T1/T1, auskultasi paru vesikuler.',
    'Observasi tanda vital & terapi simptomatik + antibiotik.',
    'Perbanyak minum air hangat dan istirahat cukup.'
);

SET @rm1 = LAST_INSERT_ID();

-- Diagnosa: 1 Utama (J06.9) dan 1 Sekunder (K30)
INSERT INTO rekam_medis_diagnosa (rekam_medis_id, icd_id, jenis_diagnosa, keterangan) VALUES
(@rm1, 8, 'Utama', 'ISPA Akut'),
(@rm1, 12, 'Sekunder', 'Keluhan mual ringan');

-- Addendum Rekam Medis (Koreksi sah tanpa mengubah record utama)
INSERT INTO rekam_medis_addendum (rekam_medis_id, dokter_id, alasan_koreksi, catatan_koreksi) VALUES
(@rm1, 1, 'Klarifikasi riwayat konsumsi obat mandiri', 'Pasien menginformasikan telah meminum Paracetamol 500mg 1 tablet 4 jam sebelum ke klinik.');

-- Pembuatan Resep untuk Pasien 1 (Meminta 10 tablet Paracetamol -> otomatis pecah 6 dari Batch 1 + 4 dari Batch 2!)
INSERT INTO resep (rekam_medis_id, no_resep, status_resep) VALUES
(@rm1, 'RSP-20261129-0001', 'Menunggu_Obat');
SET @resep1 = LAST_INSERT_ID();

INSERT INTO resep_detail (resep_id, obat_id, jumlah_diminta, aturan_pakai, catatan_racikan) VALUES
(@resep1, 1, 10, '3 x 1 Tablet sesudah makan (bila demam)', NULL);

-- Apoteker menyerahkan resep menggunakan algoritma FEFO
CALL sp_serahkan_resep_fefo(@resep1, 1);

-- 10. PEMBANGKITAN 50.000 BARIS DATA UJI DI TABEL PENDAFTARAN (Untuk Uji Index P9/P10)
CALL sp_generate_data_uji_pendaftaran(50000);