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

if(!$conn){

    die(
        "Koneksi gagal : " .
        mysqli_connect_error()
    );
}

/* =========================
   AUTO DELETE 30 HARI
========================= */

$expired_query = mysqli_query(

    $conn,

    "
    SELECT *
    FROM hasil_generate
    WHERE expired_at <= NOW()
    "
);

while(

    $expired =
    mysqli_fetch_assoc($expired_query)

){

    $folder_hapus =
    $expired['folder'];

    if(

        !empty($folder_hapus)
        &&
        strpos($folder_hapus,'hasil/') === 0
        &&
        is_dir($folder_hapus)

    ){

        $files = scandir($folder_hapus);

        foreach($files as $file){

            if(

                $file == '.'
                ||
                $file == '..'

            ){
                continue;
            }

            $path =
            $folder_hapus .
            '/' .
            $file;

            if(is_file($path)){

                unlink($path);

            }

        }

        rmdir($folder_hapus);

    }

    $zip_hapus =
    $folder_hapus . '.zip';

    if(file_exists($zip_hapus)){

        unlink($zip_hapus);

    }

    mysqli_query(

        $conn,

        "
        DELETE FROM hasil_generate
        WHERE id='".$expired['id']."'
        "
    );

}

/* =========================
   AMBIL ID KONSUMEN
========================= */

$id =
$_GET['id']
?? '';

if(empty($id)){

    die(
        "ID tidak ditemukan"
    );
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

$data =
mysqli_fetch_assoc($query);

if(!$data){

    die(
        "Data tidak ditemukan"
    );
}

/* =========================
   AMBIL KATEGORI BANK
========================= */

$kategori =
$_GET['kategori']
?? '';

if(empty($kategori)){

    die(
        "Kategori bank tidak ditemukan"
    );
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

if(

    mysqli_num_rows($template_query)
    == 0

){

    die(
        "Template bank tidak ditemukan"
    );
}

/* =========================
   BUAT NAMA FOLDER
========================= */

$nama_konsumen =
trim($data['nama']);

$nama_folder_bersih =
preg_replace(

    '/[^A-Za-z0-9_\-]/',

    '_',

    $nama_konsumen
);

$nama_folder =
"hasil/" .
$nama_folder_bersih .
"_" .
time();

if(!is_dir($nama_folder)){

    mkdir(

        $nama_folder,

        0777,

        true
    );
}

/* =========================
   FORMAT TTL UTAMA
========================= */

$ttl = '';

if(

    !empty($data['tempat_lahir'])
    &&
    !empty($data['tanggal_lahir'])

){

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

if(

    !empty($data['tempat_lahir_pasangan'])
    &&
    !empty($data['tanggal_lahir_pasangan'])

){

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
   HITUNG FILE
========================= */

$total_file_generate = 0;

/* =========================
   LOOP TEMPLATE
========================= */

while(

    $template =
    mysqli_fetch_assoc($template_query)

){

    /* =========================
       FILE TEMPLATE
    ========================= */

    $file_template =

    "template/" .

    $template['file_template'];

    if(!file_exists($file_template)){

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

    foreach(

        $data
        as $column => $value

    ){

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
    $document->getVariables();

    /* =========================
       AUTO GANTI PLACEHOLDER
    ========================= */

    foreach(

        $variables
        as $var

    ){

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
       NAMA FILE
    ========================= */

    $nama_template_bersih =

    preg_replace(

        '/[^A-Za-z0-9_\-]/',

        '_',

        $template['nama_template']
    );

    $nama_file =

    $nama_folder .

    "/" .

    $nama_template_bersih .

    ".docx";

    /* =========================
       SAVE FILE
    ========================= */

    $document->saveAs(
        $nama_file
    );

    /* =========================
       HITUNG FILE
    ========================= */

    if(file_exists($nama_file)){

        $total_file_generate++;

    }

}

/* =========================
   BUAT ZIP
========================= */

$zip_nama =
$nama_folder . ".zip";

$zip = new ZipArchive();

if(

    $zip->open(

        $zip_nama,

        ZipArchive::CREATE
        |
        ZipArchive::OVERWRITE

    ) === TRUE

){

    $files =
    scandir($nama_folder);

    foreach($files as $file){

        if(

            $file == "."
            ||
            $file == ".."

        ){

            continue;
        }

        $file_path =

        $nama_folder .
        '/' .
        $file;

        if(file_exists($file_path)){

            $zip->addFile(

                $file_path,

                $file
            );

        }

    }

    $zip->close();

}else{

    die(
        "ZIP gagal dibuat"
    );
}

/* =========================
   SIMPAN DATABASE
========================= */

$created_at =
date('Y-m-d H:i:s');

$expired_at =
date(

    'Y-m-d H:i:s',

    strtotime('+30 days')
);

mysqli_query(

    $conn,

    "
    INSERT INTO hasil_generate
    (
        nama_konsumen,
        bank,
        folder,
        jumlah_file,
        created_at,
        expired_at
    )
    VALUES
    (
        '".mysqli_real_escape_string($conn,$nama_konsumen)."',
        '".mysqli_real_escape_string($conn,$kategori)."',
        '".mysqli_real_escape_string($conn,$nama_folder)."',
        '$total_file_generate',
        '$created_at',
        '$expired_at'
    )
    "
);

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