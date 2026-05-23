<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {

    die(
        "Koneksi database gagal: " .
        mysqli_connect_error()
    );

}

$status = "success";
$message = [];

/* =========================================
   BUAT TABLE PLACEHOLDER BARU
========================================= */

$sql_placeholder = "
CREATE TABLE IF NOT EXISTS placeholder_fields (

    id INT AUTO_INCREMENT PRIMARY KEY,

    label_form VARCHAR(255) NOT NULL,

    nama_placeholder VARCHAR(255) NOT NULL,

    tag_word VARCHAR(255) NOT NULL,

    keterangan TEXT DEFAULT NULL,

    type_input VARCHAR(100) NOT NULL DEFAULT 'text',

    wajib_diisi TINYINT(1) DEFAULT 0,

    bagian_form VARCHAR(100) NOT NULL DEFAULT 'utama',

    select_option TEXT DEFAULT NULL,

    urutan INT DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

)
";

if (mysqli_query($conn, $sql_placeholder)) {

    $message[] =
    "✅ Table placeholder_fields berhasil dibuat / sudah tersedia.";

} else {

    $status = "error";

    $message[] =
    "❌ Error placeholder_fields : "
    . mysqli_error($conn);

}

/* =========================================
   CEK TABLE PENDUDUK
========================================= */

$cekPenduduk = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'penduduk'"
);

if (mysqli_num_rows($cekPenduduk) > 0) {

    $message[] =
    "✅ Table penduduk ditemukan.";

} else {

    $status = "error";

    $message[] =
    "❌ Table penduduk belum ada.";

}

/* =========================================
   HAPUS TABLE LAMA
========================================= */

mysqli_query(
    $conn,
    "DROP TABLE IF EXISTS custom_placeholders"
);

$message[] =
"✅ Table lama custom_placeholders dibersihkan.";

/* =========================================
   TAMBAH KOLOM DEFAULT JIKA BELUM ADA
========================================= */

$defaultColumns = [

    "email" => "VARCHAR(255) NULL",
    "telp" => "VARCHAR(50) NULL",

    "nama_pasangan" => "TEXT NULL",
    "nik_pasangan" => "TEXT NULL",
    "ttl_pasangan" => "TEXT NULL",
    "alamat_pasangan" => "LONGTEXT NULL",
    "pekerjaan_pasangan" => "TEXT NULL",

    "nama_perumahan" => "TEXT NULL",
    "nomor_rumah" => "TEXT NULL",
    "luas_tanah_lantai" => "TEXT NULL",
    "alamat_perumahan" => "LONGTEXT NULL",
    "kota_kabupaten_provinsi" => "TEXT NULL"

];

foreach ($defaultColumns as $column => $type) {

    $cekKolom = mysqli_query(
        $conn,
        "SHOW COLUMNS FROM penduduk
         LIKE '$column'"
    );

    if (mysqli_num_rows($cekKolom) == 0) {

        mysqli_query(
            $conn,
            "ALTER TABLE penduduk
             ADD `$column` $type"
        );

        $message[] =
        "✅ Kolom $column berhasil ditambahkan.";

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Setup Database Dynamic Placeholder
</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:#081220;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    color:#e2e8f0;
}

.card{
    width:100%;
    max-width:850px;
    background:#0f172a;
    border-radius:30px;
    padding:40px;
    border:1px solid rgba(255,255,255,0.06);
    box-shadow:
    0 15px 40px rgba(0,0,0,0.4);
}

.title{
    text-align:center;
    margin-bottom:30px;
}

.title h1{
    font-size:36px;
    font-weight:800;
    margin-bottom:10px;
}

.title p{
    color:#94a3b8;
    line-height:1.8;
    font-size:14px;
}

.status-box{
    padding:25px;
    border-radius:22px;
    line-height:2;
    font-size:14px;
}

.success{
    background:
    rgba(16,185,129,0.12);

    border:
    1px solid rgba(16,185,129,0.3);

    color:#6ee7b7;
}

.error{
    background:
    rgba(239,68,68,0.12);

    border:
    1px solid rgba(239,68,68,0.3);

    color:#fca5a5;
}

.button-group{
    display:flex;
    gap:15px;
    margin-top:30px;
    flex-wrap:wrap;
}

.btn{
    flex:1;
    text-decoration:none;
    text-align:center;
    padding:16px;
    border-radius:18px;
    font-weight:700;
    transition:0.3s;
}

.btn-dashboard{
    background:#1e293b;
    color:white;
}

.btn-dashboard:hover{
    background:#334155;
}

.btn-manager{
    background:
    linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    color:white;
}

.btn-manager:hover{
    transform:translateY(-3px);
}

@media(max-width:768px){

    .card{
        padding:25px;
    }

    .button-group{
        flex-direction:column;
    }

}

</style>

</head>

<body>

<div class="card">

    <div class="title">

        <h1>
            Setup Dynamic Placeholder
        </h1>

        <p>
            Sistem otomatis sinkron database,
            placeholder manager,
            tambah penduduk,
            edit penduduk,
            dan generator dokumen.
        </p>

    </div>

    <div class="status-box <?php echo $status; ?>">

        <?php

        foreach ($message as $msg) {

            echo $msg . "<br>";

        }

        ?>

    </div>

    <div class="button-group">

        <a
        href="tampil.php"
        class="btn btn-dashboard">

            ← Dashboard

        </a>

        <a
        href="placeholder_manager.php"
        class="btn btn-manager">

            Buka Placeholder Manager →

        </a>

    </div>

</div>

</body>
</html>