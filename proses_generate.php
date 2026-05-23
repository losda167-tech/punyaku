<?php

require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

/* =========================
   KONEKSI DATABASE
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
   AMBIL ID
========================= */

$id =
isset($_GET['id'])
? intval($_GET['id'])
: 0;

if ($id <= 0) {

    die("ID tidak ditemukan");
}

/* =========================
   AMBIL FILE TEMPLATE
========================= */

$file_template =
$_GET['file'] ?? '';

if (empty($file_template)) {

    die("Template belum dipilih");
}

/* =========================
   AMBIL FOLDER BANK
========================= */

$folder_bank =
$_GET['folder'] ?? '';

if (empty($folder_bank)) {

    die("Folder bank belum dipilih");
}

/* =========================
   PATH TEMPLATE
========================= */

$template =
"uploads/" .
$folder_bank .
"/" .
$file_template;

/* =========================
   CEK TEMPLATE
========================= */

if (!file_exists($template)) {

    die("Template Word tidak ditemukan");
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
   LOAD TEMPLATE WORD
========================= */

$document =
new TemplateProcessor($template);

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
   PLACEHOLDER OTOMATIS
========================= */

$placeholders = [];

/* =========================
   FIELD CUSTOM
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

    $column =
    strtolower(
        trim($column)
    );

    $placeholders[$column] =
    aman($value);
}

/* =========================
   FILE LAMPIRAN
========================= */

$file_terlampir =
"Tidak ada lampiran";

if (

    isset($_GET['files'])
    &&
    is_array($_GET['files'])
    &&
    count($_GET['files']) > 0

) {

    $file_terlampir = "";

    foreach (

        $_GET['files']
        as $file

    ) {

        $file_terlampir .=
        "- " .
        $file .
        "\n";
    }
}

$placeholders['lampiran'] =
aman($file_terlampir);

/* =========================
   AMBIL SEMUA VARIABLE
   DARI TEMPLATE WORD
========================= */

$variables =
$document->getVariables();

/* =========================
   DEBUG VARIABLE WORD
========================= */

/*
echo "<pre>";

print_r($variables);

exit;
*/

/* =========================
   AUTO SET PLACEHOLDER
========================= */

foreach (

    $variables
    as $var

) {

    $clean_key =
    strtolower(
        trim($var)
    );

    $value =
    $placeholders[$clean_key]
    ??
    '';

    $document->setValue(

        $clean_key,

        $value
    );
}

/* =========================
   BUAT FOLDER HASIL
========================= */

$folder_hasil =
"hasil/" .
$folder_bank .
"/";

if (!is_dir($folder_hasil)) {

    mkdir(
        $folder_hasil,
        0777,
        true
    );
}

/* =========================
   NAMA FILE
========================= */

$nama_file =
$folder_hasil .
str_replace(
    ' ',
    '_',
    $data['nama']
) .
'_' .
time() .
'.docx';

/* =========================
   SAVE FILE
========================= */

$document->saveAs(
    $nama_file
);

/* =========================
   DOWNLOAD
========================= */

header(
    "Content-Description: File Transfer"
);

header(
    "Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document"
);

header(
    'Content-Disposition: attachment; filename="' .
    basename($nama_file) .
    '"'
);

header(
    'Content-Length: ' .
    filesize($nama_file)
);

readfile($nama_file);

exit;

?>