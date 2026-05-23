<?php

$where = "WHERE 1=1";

/* =========================
   SEARCH
========================= */

if (isset($_GET['search'])) {

    $search = mysqli_real_escape_string(

        $conn,

        $_GET['search']

    );

    $where .= "

    AND (

        nama_konsumen
        LIKE '%$search%'

        OR

        bank
        LIKE '%$search%'

    )

    ";

}

/* =========================
   FILTER BANK
========================= */

if (

    isset($_GET['bank'])

    &&

    $_GET['bank'] != ''

) {

    $bank_filter =
    mysqli_real_escape_string(

        $conn,

        $_GET['bank']

    );

    $where .= "

    AND bank='$bank_filter'

    ";

}

/* =========================
   AMBIL DATA
========================= */

$data = mysqli_query(

    $conn,

    "SELECT *
     FROM hasil_generate

     $where

     ORDER BY id DESC"

);

/* =========================
   TOTAL DATA
========================= */

$total_generate =
mysqli_num_rows($data);

/* =========================
   RESET POINTER
========================= */

mysqli_data_seek($data, 0);

/* =========================
   TOTAL STORAGE
========================= */

$total_storage =
folderSize("hasil");

$total_storage_mb =
round(

    $total_storage
    / 1024
    / 1024,

    2

);

?>