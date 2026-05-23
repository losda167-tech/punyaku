<?php

header('Content-Type: application/json');

require_once '../../config/koneksi.php';

/* =========================
   RESPONSE DEFAULT
========================= */

$response = [

    'success' => false,
    'data'    => [],
    'message' => ''

];

/* =========================
   VALIDASI ID UNIT
========================= */

if (!isset($_GET['id_unit'])) {

    $response['message'] = 'ID unit wajib dikirim';

    echo json_encode($response);

    exit;

}

$id_unit = (int) $_GET['id_unit'];

/* =========================
   SQL QUERY
========================= */

$sql = "

    SELECT

        ur.id_unit,
        ur.id_proyek,

        ur.tahap,
        ur.blok,
        ur.no_unit,

        ur.tipe,
        ur.model,

        ur.luas_tanah_std,
        ur.luas_tanah_all,

        ur.harga_rumah,

        ur.biaya_fasum,
        ur.biaya_hook,
        ur.biaya_dmj,
        ur.biaya_klt,
        ur.total_biaya_klt,

        ur.status_unit,
        ur.progres,

        p.nama_proyek,
        p.lokasi,
        p.no_hp_marketing

    FROM unit_rumah ur

    LEFT JOIN proyek p
    ON ur.id_proyek = p.id_proyek

    WHERE ur.id_unit = ?

    LIMIT 1

";

/* =========================
   PREPARE
========================= */

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    $response['message'] = 'Prepare statement gagal';

    echo json_encode($response);

    exit;

}

/* =========================
   BIND
========================= */

mysqli_stmt_bind_param(

    $stmt,
    'i',
    $id_unit

);

/* =========================
   EXECUTE
========================= */

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

/* =========================
   CEK DATA
========================= */

if (mysqli_num_rows($result) <= 0) {

    $response['message'] = 'Data unit tidak ditemukan';

    echo json_encode($response);

    exit;

}

/* =========================
   FETCH DATA
========================= */

$row = mysqli_fetch_assoc($result);

/* =========================
   HITUNG OTOMATIS
========================= */

/* KELEBIHAN TANAH */

$kelebihan_tanah =

    (float)$row['luas_tanah_all']

    -

    (float)$row['luas_tanah_std'];

if ($kelebihan_tanah < 0) {

    $kelebihan_tanah = 0;

}

/* TOTAL BIAYA TAMBAHAN */

$total_biaya_tambahan =

    (float)$row['biaya_fasum']

    +

    (float)$row['biaya_hook']

    +

    (float)$row['biaya_dmj']

    +

    (float)$row['total_biaya_klt'];

/* CICILAN PERTAMA */

$cicilan_pertama =

    $total_biaya_tambahan * 0.30;

/* SISA CICILAN */

$sisa_cicilan =

    $total_biaya_tambahan

    -

    $cicilan_pertama;

/* CICILAN KEDUA */

$cicilan_kedua =

    $sisa_cicilan / 2;

/* CICILAN KETIGA */

$cicilan_ketiga =

    $sisa_cicilan / 2;

/* TOTAL PEMBAYARAN */

$total_pembayaran =

    (float)$row['harga_rumah']

    +

    $total_biaya_tambahan;

/* =========================
   FINAL DATA
========================= */

$data = [

    /* PROJECT */

    'id_proyek'         => $row['id_proyek'],
    'nama_proyek'       => $row['nama_proyek'],
    'lokasi'            => $row['lokasi'],
    'no_hp_marketing'   => $row['no_hp_marketing'],

    /* UNIT */

    'id_unit'           => $row['id_unit'],
    'tahap'             => $row['tahap'],
    'blok'              => $row['blok'],
    'no_unit'           => $row['no_unit'],
    'nama_unit'         => $row['blok'] . ' / ' . $row['no_unit'],

    'tipe'              => $row['tipe'],
    'model'             => $row['model'],

    /* TANAH */

    'luas_tanah_std'    => $row['luas_tanah_std'],
    'luas_tanah_all'    => $row['luas_tanah_all'],
    'kelebihan_tanah'   => $kelebihan_tanah,

    /* HARGA */

    'harga_rumah'       => $row['harga_rumah'],

    'biaya_fasum'       => $row['biaya_fasum'],
    'biaya_hook'        => $row['biaya_hook'],
    'biaya_dmj'         => $row['biaya_dmj'],
    'biaya_klt'         => $row['biaya_klt'],
    'total_biaya_klt'   => $row['total_biaya_klt'],

    /* SIMULASI */

    'total_biaya_tambahan' => $total_biaya_tambahan,

    'cicilan_pertama'   => $cicilan_pertama,
    'cicilan_kedua'     => $cicilan_kedua,
    'cicilan_ketiga'    => $cicilan_ketiga,

    'total_pembayaran'  => $total_pembayaran,

    /* STATUS */

    'status_unit'       => $row['status_unit'],
    'progres'           => $row['progres']

];

/* =========================
   RESPONSE SUCCESS
========================= */

$response['success'] = true;
$response['data']    = $data;
$response['message'] = 'Detail property berhasil diambil';

/* =========================
   OUTPUT JSON
========================= */

echo json_encode(

    $response,

    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE

);