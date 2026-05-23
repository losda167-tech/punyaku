<?php
require_once 'config/koneksi.php';
require_once 'config/placeholder_helper.php';

$queryUnit = mysqli_query($conn, "
    SELECT 
        unit_rumah.*,
        proyek.nama_proyek
    FROM unit_rumah
    LEFT JOIN proyek 
        ON proyek.id_proyek = unit_rumah.id_proyek
    ORDER BY proyek.nama_proyek ASC
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penduduk</title>

    <link rel="stylesheet" href="theme.css">
    <link rel="stylesheet" href="assets/css/tambah_penduduk.css">
</head>

<body>

    <div class="toast" id="toast">
        <span id="toastIcon">ℹ️</span>
        <span id="toastMsg">Data berhasil diproses</span>
    </div>

    <div class="container">

        <button id="toggleTheme" class="theme-toggle">
            ☀️ Light Mode
        </button>

        <div class="card">

            <div class="header">
                <h2>Tambah Konsumen</h2>
                <p>Form modern management konsumen</p>
            </div>

            <div class="progress-wrapper">

                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>

                <div class="step-text">
                    <span class="active">Data Utama</span>
                    <span>Pasangan</span>
                    <span>Pendukung</span>
                    <span>Keluarga</span>
                    <span>Property</span>
                    <span>Review</span>
                </div>

            </div>

            <form method="POST" action="simpan_penduduk.php" id="mainForm">

                <!-- STEP 1 -->
                <div class="step active">

                    <div class="section-title">
                        Data Utama
                    </div>

                    <div class="form-group floating-group">
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            placeholder=" "
                            required>

                        <label>Nama Lengkap *</label>
                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="nik"
                            id="nik"
                            maxlength="16"
                            placeholder=" "
                            required>

                        <label>NIK (16 Digit) *</label>

                        <div class="warning" id="nikWarning">
                            NIK harus 16 digit angka
                        </div>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="tempat_lahir"
                            placeholder=" "
                            required>

                        <label>Tempat Lahir *</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="date"
                            name="tanggal_lahir"
                            placeholder=" "
                            required>

                        <label>Tanggal Lahir *</label>

                    </div>

                    <div class="form-group floating-group">

                        <select
                            name="jenis_kelamin"
                            required>

                            <option value=""></option>

                            <option value="Laki-laki">
                                Laki-laki
                            </option>

                            <option value="Perempuan">
                                Perempuan
                            </option>

                        </select>

                        <label>Jenis Kelamin *</label>

                    </div>

                    <div class="form-group floating-group">

                        <div class="search-container">

                            <input
                                type="text"
                                id="pekerjaan_input"
                                placeholder=" "
                                autocomplete="off"
                                required>

                            <input
                                type="hidden"
                                name="pekerjaan"
                                id="pekerjaan_value">

                            <label>Pekerjaan *</label>

                            <div
                                class="search-results"
                                id="pekerjaan_results">
                            </div>

                        </div>

                    </div>

                    <div
                        class="form-group floating-group"
                        id="custom_pekerjaan_wrapper"
                        style="display:none;">

                        <input
                            type="text"
                            name="pekerjaan_lainnya"
                            id="pekerjaan_lainnya"
                            placeholder=" ">

                        <label>
                            Sebutkan Pekerjaan Lainnya *
                        </label>

                    </div>

                    <div class="form-group floating-group">

                        <textarea
                            name="alamat"
                            placeholder=" "
                            required></textarea>

                        <label>Alamat *</label>

                    </div>

                    <?php renderPlaceholderByBagian($conn, 'utama'); ?>

                    <div class="button-group">

                        <a href="tampil.php" class="btn btn-back">
                            Batal / Dashboard
                        </a>

                        <button
                            type="button"
                            class="btn btn-next"
                            onclick="validateAndNext()">

                            Selanjutnya

                        </button>

                    </div>

                </div>

                <!-- STEP 2 -->
                <div class="step">

                    <div class="section-title">
                        Data Pasangan
                    </div>

                    <div class="form-group floating-group">

                        <select
                            name="status_perkawinan"
                            id="status_perkawinan"
                            required>

                            <option value=""></option>

                            <option value="Belum Kawin">
                                Belum Kawin
                            </option>

                            <option value="Kawin">
                                Kawin
                            </option>

                            <option value="Cerai">
                                Cerai
                            </option>

                        </select>

                        <label>Status Perkawinan *</label>

                    </div>

                    <div id="dataPasangan" style="display:none;">

                        <div style="
                            padding:15px;
                            background:rgba(37,99,235,0.05);
                            border-radius:16px;
                            margin-bottom:20px;
                            border:1px dashed #2563eb;
                        ">

                            <div class="form-group floating-group">

                                <input
                                    type="text"
                                    name="nama_pasangan"
                                    id="nama_pasangan"
                                    placeholder=" ">

                                <label>Nama Pasangan *</label>

                            </div>

                            <div class="form-group floating-group">

                                <input
                                    type="text"
                                    name="nik_pasangan"
                                    id="nik_pasangan"
                                    maxlength="16"
                                    placeholder=" ">

                                <label>NIK Pasangan *</label>

                            </div>

                            <div class="form-group floating-group">

                                <input
                                    type="text"
                                    name="ttl_pasangan"
                                    id="ttl_pasangan"
                                    placeholder=" ">

                                <label>
                                    Tempat, Tanggal Lahir Pasangan *
                                </label>

                            </div>

                            <div class="form-group floating-group">

                                <input
                                    type="text"
                                    name="pekerjaan_pasangan"
                                    id="pekerjaan_pasangan"
                                    placeholder=" ">

                                <label>Pekerjaan Pasangan *</label>

                            </div>

                            <div class="form-group floating-group">

                                <textarea
                                    name="alamat_pasangan"
                                    id="alamat_pasangan"
                                    placeholder=" "></textarea>

                                <label>Alamat Pasangan *</label>

                            </div>

                        </div>

                    </div>

                    <?php renderPlaceholderByBagian($conn, 'pasangan'); ?>

                    <div class="button-group">

                        <button
                            type="button"
                            class="btn btn-prev"
                            onclick="prevStep()">

                            Kembali

                        </button>

                        <button
                            type="button"
                            class="btn btn-next"
                            onclick="validateAndNext()">

                            Selanjutnya

                        </button>

                    </div>

                </div>

                <!-- STEP 3 -->
                <div class="step">

                    <div class="section-title">
                        Data Pendukung
                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="tel"
                            name="no_hp"
                            id="no_hp"
                            placeholder=" ">

                        <label>Nomor HP</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder=" ">

                        <label>Email</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="kode_pos"
                            id="kode_pos"
                            placeholder=" ">

                        <label>Kode Pos</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="nama_ibu_kandung"
                            id="nama_ibu_kandung"
                            placeholder=" ">

                        <label>Nama Ibu Kandung</label>

                    </div>

                    <?php renderPlaceholderByBagian($conn, 'pendukung'); ?>

                    <div class="button-group">

                        <button
                            type="button"
                            class="btn btn-prev"
                            onclick="prevStep()">

                            Kembali

                        </button>

                        <button
                            type="button"
                            class="btn btn-next"
                            onclick="validateAndNext()">

                            Selanjutnya

                        </button>

                    </div>

                </div>

                <!-- STEP 4 -->
                <div class="step">

                    <div class="section-title">
                        Keluarga Terdekat
                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="nama_keluarga"
                            id="nama_keluarga"
                            placeholder=" ">

                        <label>Nama Keluarga</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="hubungan_keluarga"
                            id="hubungan_keluarga"
                            placeholder=" ">

                        <label>Hubungan Keluarga</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="nik_keluarga"
                            id="nik_keluarga"
                            placeholder=" ">

                        <label>NIK Keluarga</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="ttl_keluarga"
                            id="ttl_keluarga"
                            placeholder=" ">

                        <label>TTL Keluarga</label>

                    </div>

                    <div class="form-group floating-group">

                        <input
                            type="text"
                            name="hp_keluarga"
                            id="hp_keluarga"
                            placeholder=" ">

                        <label>HP Keluarga</label>

                    </div>

                    <div class="form-group floating-group">

                        <textarea
                            name="alamat_keluarga"
                            id="alamat_keluarga"
                            placeholder=" "></textarea>

                        <label>Alamat Keluarga</label>

                    </div>

                    <div class="button-group">

                        <button
                            type="button"
                            class="btn btn-prev"
                            onclick="prevStep()">

                            Kembali

                        </button>

                        <button
                            type="button"
                            class="btn btn-next"
                            onclick="validateAndNext()">

                            Selanjutnya

                        </button>

                    </div>

                </div>
				
				                <!-- STEP 5 -->
                <div class="step">

                    <div class="section-title">
                        Property
                    </div>

                    <div class="form-group floating-group">

                        <div class="search-container">

                            <input
                                type="text"
                                id="proyek_search"
                                placeholder=" "
                                autocomplete="off">

                            <input
                                type="hidden"
                                name="id_proyek"
                                id="id_proyek">

                            <label>Cari Proyek</label>

                            <div
                                class="search-results"
                                id="proyek_results">
                            </div>

                        </div>

                    </div>

                    <div class="form-group floating-group">

                        <select
                            name="id_unit"
                            id="id_unit">

                            <option value="">
                                Pilih Unit Rumah
                            </option>

                        </select>

                        <label>Unit Rumah</label>

                    </div>

                    <!-- DETAIL PROPERTY -->
                    <div
                        class="property-detail-box"
                        id="propertyDetailBox"
                        style="display:none;">

                        <div class="property-detail-title">
                            Detail Property
                        </div>

                        <div class="property-grid">

                            <div class="property-item">
                                <span>Nama Proyek</span>
                                <strong id="detail_nama_proyek">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Blok</span>
                                <strong id="detail_blok">-</strong>
                            </div>

                            <div class="property-item">
                                <span>No Unit</span>
                                <strong id="detail_no_unit">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Tipe</span>
                                <strong id="detail_tipe">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Luas Tanah STD</span>
                                <strong id="detail_luas_std">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Luas Tanah ALL</span>
                                <strong id="detail_luas_all">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Harga Rumah</span>
                                <strong id="detail_harga_rumah">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Biaya Hook</span>
                                <strong id="detail_biaya_hook">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Biaya DMJ</span>
                                <strong id="detail_biaya_dmj">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Biaya KLT</span>
                                <strong id="detail_biaya_klt">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Total KLT</span>
                                <strong id="detail_total_klt">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Biaya Fasum</span>
                                <strong id="detail_fasum">-</strong>
                            </div>

                        </div>

                    </div>

                    <!-- SIMULASI -->
                    <div
                        class="property-detail-box"
                        id="simulasiBox"
                        style="display:none;">

                        <div class="property-detail-title">
                            Simulasi Cicilan Tambahan
                        </div>

                        <div class="property-grid">

                            <div class="property-item">
                                <span>Total Tambahan</span>
                                <strong id="sim_total_tambahan">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Cicilan 1</span>
                                <strong id="sim_cicilan_1">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Cicilan 2</span>
                                <strong id="sim_cicilan_2">-</strong>
                            </div>

                            <div class="property-item">
                                <span>Cicilan 3</span>
                                <strong id="sim_cicilan_3">-</strong>
                            </div>

                        </div>

                    </div>

                    <!-- hidden -->
                    <input type="hidden" name="nama_proyek" id="nama_proyek">
                    <input type="hidden" name="blok_rumah" id="blok_rumah">
                    <input type="hidden" name="nomor_rumah" id="nomor_rumah">

                    <input type="hidden" name="harga_rumah" id="harga_rumah">
                    <input type="hidden" name="biaya_hook" id="biaya_hook">
                    <input type="hidden" name="biaya_dmj" id="biaya_dmj">
                    <input type="hidden" name="biaya_klt" id="biaya_klt">
                    <input type="hidden" name="total_biaya_klt" id="total_biaya_klt">
                    <input type="hidden" name="biaya_fasum" id="biaya_fasum">

                    <input type="hidden" name="total_tambahan" id="total_tambahan">
                    <input type="hidden" name="cicilan_1" id="cicilan_1">
                    <input type="hidden" name="cicilan_2" id="cicilan_2">
                    <input type="hidden" name="cicilan_3" id="cicilan_3">

                    <div class="button-group">

                        <button
                            type="button"
                            class="btn btn-prev"
                            onclick="prevStep()">

                            Kembali

                        </button>

                        <button
                            type="button"
                            class="btn btn-next"
                            onclick="showReview()">

                            Review Data

                        </button>

                    </div>

                </div>

                <!-- STEP 6 -->
                <div class="step">

                    <div class="section-title">
                        Review Data
                    </div>

                    <div class="review-card" id="reviewContent">

                    </div>

                    <div class="button-group">

                        <button
                            type="button"
                            class="btn btn-prev"
                            onclick="prevStep()">

                            Kembali

                        </button>

                        <button
                            type="submit"
                            class="btn btn-save"
                            id="saveBtn">

                            Simpan Data

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <script src="assets/js/tambah_penduduk.js"></script>

</body>
</html>