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
   SEARCH QUERY
========================= */

$search = '';

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

}

/* =========================
   SQL QUERY
========================= */

$sql = "
    SELECT
        id_proyek,
        nama_proyek,
        lokasi,
        no_hp_marketing
    FROM proyek
";

/* =========================
   FILTER SEARCH
========================= */

$params = [];
$types  = '';

if ($search !== '') {

    $sql .= "
        WHERE
            nama_proyek LIKE ?
            OR lokasi LIKE ?
    ";

    $searchLike = "%" . $search . "%";

    $params[] = $searchLike;
    $params[] = $searchLike;

    $types .= 'ss';

}

/* =========================
   ORDER
========================= */

$sql .= "
    ORDER BY nama_proyek ASC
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

if (!empty($params)) {

    mysqli_stmt_bind_param(

        $stmt,
        $types,
        ...$params

    );

}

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

    $data[] = [

        'id_proyek'       => $row['id_proyek'],
        'nama_proyek'     => $row['nama_proyek'],
        'lokasi'          => $row['lokasi'],
        'no_hp_marketing' => $row['no_hp_marketing']

    ];

}

/* =========================
   RESPONSE SUCCESS
========================= */

$response['success'] = true;
$response['data']    = $data;
$response['message'] = 'Data proyek berhasil diambil';

/* =========================
   OUTPUT JSON
========================= */

echo json_encode(

    $response,

    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE

);