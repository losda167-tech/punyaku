<?php

require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

/* =========================
   KONEKSI
========================= */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {

    die("Koneksi gagal");
}

/* =========================
   AMBIL PARAMETER
========================= */

$id =
isset($_GET['id'])
? intval($_GET['id'])
: 0;

$kategori =
isset($_GET['kategori'])
? trim($_GET['kategori'])
: '';

if ($id <= 0) {

    die("ID tidak ditemukan");
}

if (empty($kategori)) {

    die("Kategori tidak ditemukan");
}

/* =========================
   AMBIL DATA PENDUDUK
========================= */

$query = mysqli_query(

    $conn,

    "
    SELECT *
    FROM penduduk
    WHERE id='$id'
    "
);

$data = mysqli_fetch_assoc($query);

if (!$data) {

    die("Data tidak ditemukan");
}

/* =========================
   AMBIL TEMPLATE
========================= */

$template_query = mysqli_query(

    $conn,

    "
    SELECT *
    FROM template
    WHERE kategori='$kategori'
    "
);

if (mysqli_num_rows($template_query) == 0) {

    die("Template tidak ditemukan");
}

/* =========================
   FOLDER HASIL
========================= */

$nama_folder =
"hasil/" .
str_replace(
    ' ',
    '_',
    $data['nama']
);

if (!is_dir($nama_folder)) {

    mkdir(
        $nama_folder,
        0777,
        true
    );
}

/* =========================
   FORMAT TTL
========================= */

$ttl = '';

if (

    !empty($data['tempat_lahir'])
    &&
    !empty($data['tanggal_lahir'])

) {

    $ttl =
    $data['tempat_lahir']
    .
    ", "
    .
    date(
        'd-m-Y',
        strtotime(
            $data['tanggal_lahir']
        )
    );
}

/* =========================
   FORMAT TTL PASANGAN
========================= */

$ttl_pasangan = '';

if (

    !empty($data['tempat_lahir_pasangan'])
    &&
    !empty($data['tanggal_lahir_pasangan'])

) {

    $ttl_pasangan =
    $data['tempat_lahir_pasangan']
    .
    ", "
    .
    date(
        'd-m-Y',
        strtotime(
            $data['tanggal_lahir_pasangan']
        )
    );
}

/* =========================
   FUNCTION AMAN
========================= */

function aman($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

/* =========================
   LOOP TEMPLATE
========================= */

while (

    $template =
    mysqli_fetch_assoc($template_query)

) {

    /* =========================
       FILE TEMPLATE
    ========================= */

    $file_template =
    "template/" .
    $template['kategori'] .
    "/" .
    $template['file_template'];

    if (!file_exists($file_template)) {

        continue;
    }

    /* =========================
       LOAD TEMPLATE WORD
    ========================= */

    $document =
    new TemplateProcessor(
        $file_template
    );

    /* =========================
       ARRAY PLACEHOLDER
    ========================= */

    $placeholders = [];

    /* =========================
       FORMAT KHUSUS
    ========================= */

    $placeholders['ttl'] =
    aman($ttl);

    $placeholders['ttl_pasangan'] =
    aman($ttl_pasangan);

    /* =========================
       AUTO AMBIL SEMUA KOLOM
    ========================= */

    foreach (

        $data
        as $column => $value

    ) {

        $placeholders[$column] =
        aman($value);
    }

    /* =========================
       AMBIL SEMUA PLACEHOLDER
       DARI TEMPLATE WORD
    ========================= */

    $variables =
    $document->getVariables();

    /* =========================
       AUTO GANTI PLACEHOLDER
    ========================= */

    foreach (

        $variables
        as $var

    ) {

        $value =
        $placeholders[$var]
        ??
        '';

        $document->setValue(
            $var,
            $value
        );
    }

    /* =========================
       NAMA FILE HASIL
    ========================= */

    $nama_hasil =
    $nama_folder .
    "/" .
    $template['nama_template'] .
    ".docx";

    /* =========================
       SAVE FILE
    ========================= */

    $document->saveAs(
        $nama_hasil
    );
}

/* =========================
   BUAT ZIP
========================= */

$zip_nama =
$nama_folder . ".zip";

$zip = new ZipArchive();

if (

    $zip->open(

        $zip_nama,

        ZipArchive::CREATE |
        ZipArchive::OVERWRITE

    ) === TRUE

) {

    $files = scandir($nama_folder);

    foreach ($files as $file) {

        if (

            $file == "."
            ||
            $file == ".."

        ) {

            continue;
        }

        $zip->addFile(

            $nama_folder . "/" . $file,

            $file
        );
    }

    $zip->close();

} else {

    die("ZIP gagal dibuat");
}

/* =========================
   DOWNLOAD ZIP
========================= */

header(
    'Content-Type: application/zip'
);

header(

    'Content-Disposition: attachment; filename="' .

    basename($zip_nama) .

    '"'
);

header(

    'Content-Length: ' .

    filesize($zip_nama)

);

readfile($zip_nama);

exit;

?>