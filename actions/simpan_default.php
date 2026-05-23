<?php

$default_columns = [];
$default_values = [];

/* =========================
   FIELD DEFAULT
========================= */

$fields = [

'nama',
'nik',
'tempat_lahir',
'tanggal_lahir',
'jenis_kelamin',
'alamat',
'pekerjaan',
'email',
'telp',
'status_perkawinan',

'nama_pasangan',
'nik_pasangan',
'tempat_lahir_pasangan',
'tanggal_lahir_pasangan',
'alamat_pasangan',
'pekerjaan_pasangan',

'nama_perumahan',
'nomor_rumah',
'luas_tanah_lantai',
'alamat_perumahan',
'kota_kabupaten_provinsi'

];

/* =========================
   AMBIL DATA
========================= */

foreach($fields as $field){

    $value =
    $_POST[$field] ?? '';

    $value =
    mysqli_real_escape_string(
        $conn,
        $value
    );

    $default_columns[] = $field;
    $default_values[] = $value;

}

/* =========================
   RESET PASANGAN
========================= */

$status =
$_POST['status_perkawinan'] ?? '';

if(
    $status != 'Kawin' &&
    $status != 'Sudah Kawin'
){

    $pasangan_fields = [

        'nama_pasangan',
        'nik_pasangan',
        'tempat_lahir_pasangan',
        'tanggal_lahir_pasangan',
        'alamat_pasangan',
        'pekerjaan_pasangan'

    ];

    foreach($pasangan_fields as $pf){

        $index =
        array_search(
            $pf,
            $default_columns
        );

        if($index !== false){

            $default_values[$index] = '';

        }

    }

}