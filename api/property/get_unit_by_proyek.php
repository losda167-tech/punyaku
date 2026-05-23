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
   VALIDASI ID PROYEK
========================= */

if (!isset($_GET['id_proyek'])) {

    $response['message'] = 'ID proyek wajib dikirim';

    echo json_encode($response);

    exit;

}

$id_proyek = (int) $_GET['id_proyek'];

/* =========================
   SQL QUERY
========================= */

$sql = "

    SELECT
        id_unit,
        tahap,
        blok,
        no_unit,
        tipe,
        model,
        luas_tanah_std,
        luas_tanah_all,
        harga_rumah,
        biaya_fasum,
        biaya_hook,
        biaya_dmj,
        biaya_klt,
        total_biaya_klt,
        status_unit,
        progres

    FROM unit_rumah

    WHERE id_proyek = ?

    AND status_unit = 'Tersedia'

    ORDER BY blok ASC,
             no_unit ASC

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
   BIND PARAM
========================= */

mysqli_stmt_bind_param(

    $stmt,
    'i',
    $id_proyek

);

/* =========================
   EXECUTE
========================= */

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

/* =========================
   FETCH DATA
========================= */

$data = [];

while ($row = mysqli_fetch_assoc($result)) {

    $nama_unit =

        $row['blok']

        . ' / '

        . $row['no_unit'];

    $data[] = [

        'id_unit'           => $row['id_unit'],
        'nama_unit'         => $nama_unit,

        'tahap'             => $row['tahap'],
        'blok'              => $row['blok'],
        'no_unit'           => $row['no_unit'],

        'tipe'              => $row['tipe'],
        'model'             => $row['model'],

        'luas_tanah_std'    => $row['luas_tanah_std'],
        'luas_tanah_all'    => $row['luas_tanah_all'],

        'harga_rumah'       => $row['harga_rumah'],

        'biaya_fasum'       => $row['biaya_fasum'],
        'biaya_hook'        => $row['biaya_hook'],
        'biaya_dmj'         => $row['biaya_dmj'],
        'biaya_klt'         => $row['biaya_klt'],
        'total_biaya_klt'   => $row['total_biaya_klt'],

        'status_unit'       => $row['status_unit'],
        'progres'           => $row['progres']

    ];

}

/* =========================
   RESPONSE SUCCESS
========================= */

$response['success'] = true;
$response['data']    = $data;
$response['message'] = 'Data unit berhasil diambil';

/* =========================
   OUTPUT JSON
========================= */

echo json_encode(

    $response,

    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE

);