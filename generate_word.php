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

    die(
        "Koneksi gagal : " .
        mysqli_connect_error()
    );
}

/* =========================
   PARAMETER
========================= */

$id_template =
isset($_GET['template'])
? intval($_GET['template'])
: 0;

$id_penduduk =
isset($_GET['id'])
? intval($_GET['id'])
: 0;

if ($id_template <= 0) {

    die(
        "Template tidak valid"
    );
}

if ($id_penduduk <= 0) {

    die(
        "ID penduduk tidak valid"
    );
}

/* =========================
   AMBIL TEMPLATE
========================= */

$query_template = mysqli_query(

    $conn,

    "
    SELECT *
    FROM template
    WHERE id='$id_template'
    "
);

$data_template =
mysqli_fetch_assoc(
    $query_template
);

if (!$data_template) {

    die(
        "Template tidak ditemukan"
    );
}

/* =========================
   FILE TEMPLATE
========================= */

$template =
"template/" .
$data_template['file_template'];

if (!file_exists($template)) {

    die(
        "File template tidak ditemukan"
    );
}

/* =========================
   AMBIL DATA PENDUDUK
========================= */

$query_penduduk = mysqli_query(

    $conn,

    "
    SELECT *
    FROM penduduk
    WHERE id='$id_penduduk'
    "
);

$data =
mysqli_fetch_assoc(
    $query_penduduk
);

if (!$data) {

    die(
        "Data penduduk tidak ditemukan"
    );
}

/* =========================
   LOAD TEMPLATE WORD
========================= */

$templateProcessor =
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
   ARRAY PLACEHOLDER
========================= */

$placeholders = [];

/* =========================
   PLACEHOLDER KHUSUS
========================= */

$placeholders['ttl'] =
aman($ttl);

$placeholders['ttl_pasangan'] =
aman($ttl_pasangan);

/* =========================
   AUTO AMBIL SEMUA
   DATA DATABASE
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
   AMBIL SEMUA VARIABLE
   DARI TEMPLATE WORD
========================= */

$variables =
$templateProcessor->getVariables();

/* =========================
   DEBUG VARIABLE WORD
========================= */

/*
echo "<pre>";

print_r($variables);

exit;
*/

/* =========================
   AUTO GANTI PLACEHOLDER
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

    $templateProcessor->setValue(

        $clean_key,

        $value
    );
}

/* =========================
   NAMA FILE
========================= */

$nama_template = str_replace(

    ' ',

    '_',

    $data_template['nama_template']

);

$nama_konsumen = str_replace(

    ' ',

    '_',

    $data['nama']

);

$filename =

$nama_template
.
'_'
.
$nama_konsumen
.
'.docx';

/* =========================
   TEMP FILE
========================= */

$tempFile = tempnam(

    sys_get_temp_dir(),

    'word'
);

/* =========================
   SAVE FILE
========================= */

$templateProcessor->saveAs(
    $tempFile
);

/* =========================
   DOWNLOAD FILE
========================= */

header(
    'Content-Description: File Transfer'
);

header(
    'Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document'
);

header(
    'Content-Disposition: attachment; filename="' . $filename . '"'
);

header(
    'Cache-Control: max-age=0'
);

header(
    'Content-Length: ' . filesize($tempFile)
);

readfile($tempFile);

/* =========================
   HAPUS TEMP FILE
========================= */

unlink($tempFile);

exit;

?>