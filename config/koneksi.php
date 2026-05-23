<?php

/* =========================
   DATABASE CONFIG
========================= */

$host     = "localhost";
$username = "root";
$password = "";
$database = "projek1";

/* =========================
   KONEKSI DATABASE
========================= */

$conn = mysqli_connect(

    $host,
    $username,
    $password,
    $database

);

/* =========================
   CEK KONEKSI
========================= */

if (!$conn) {

    die(

        "Koneksi database gagal: " .

        mysqli_connect_error()

    );

}

/* =========================
   SET UTF8
========================= */

mysqli_set_charset(
    $conn,
    "utf8mb4"
);

?>