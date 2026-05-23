<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}

/* =========================
   CEK KOLOM KATEGORI
========================= */

$cek = mysqli_query(
    $conn,
    "SHOW COLUMNS FROM template LIKE 'kategori'"
);

if(mysqli_num_rows($cek) == 0){

    mysqli_query(
        $conn,
        "ALTER TABLE template
         ADD kategori VARCHAR(100)"
    );

}

/* =========================
   BUAT FOLDER
========================= */

$folder = "uploads/";

if(!is_dir($folder)){

    mkdir($folder,0777,true);

}

/* =========================
   AMBIL DATA
========================= */

$nama_template =
$_POST['nama_template'] ?? '';

$kategori =
$_POST['kategori'] ?? '';

$file =
$_FILES['file_template'] ?? null;

/* =========================
   VALIDASI FILE
========================= */

if(!$file){

    die("Tidak ada file yang di-upload.");

}

$ext = strtolower(
    pathinfo(
        $file['name'],
        PATHINFO_EXTENSION
    )
);

if($ext != "docx"){

    die("File harus format .docx");

}

/* =========================
   NAMA FILE BARU
========================= */

$nama_baru =
time().'_'.basename($file['name']);

$path_file =
$folder.$nama_baru;

/* =========================
   UPLOAD FILE
========================= */

if(
    move_uploaded_file(
        $file['tmp_name'],
        $path_file
    )
){

    /* =========================
       SIMPAN DATABASE
    ========================= */

    mysqli_query(
        $conn,
        "INSERT INTO template
        (
            nama_template,
            file_template,
            kategori
        )
        VALUES
        (
            '$nama_template',
            '$nama_baru',
            '$kategori'
        )"
    );

    echo "

    <script>

        alert('Template berhasil diupload!');

        window.location='lihat_file.php';

    </script>

    ";

}else{

    echo "Gagal menyimpan file.";

}

?>