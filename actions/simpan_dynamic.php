```php
<?php

/* =========================
   FIELD DINAMIS
========================= */

$dynamic_columns = [];
$dynamic_values  = [];

/* =========================
   FIELD YANG DI SKIP
========================= */

$skip_fields = [

    'nama',
    'nik',
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin',
    'pekerjaan',
    'alamat',
    'status_perkawinan',
    'nama_pasangan',
    'nik_pasangan',
    'ttl_pasangan',
    'pekerjaan_pasangan',
    'alamat_pasangan',
    'email',
    'telp',
    'nama_perumahan',
    'nomor_rumah',
    'kota_kabupaten_provinsi',
    'luas_tanah_lantai',
    'alamat_perumahan'

];

/* =========================
   LOOP POST
========================= */

foreach ($_POST as $key => $value) {

    /* =========================
       SKIP DEFAULT FIELD
    ========================= */

    if (in_array($key, $skip_fields)) {
        continue;
    }

    /* =========================
       JIKA ARRAY
    ========================= */

    if (is_array($value)) {

        $value = implode(
            ', ',
            $value
        );
    }

    /* =========================
       CLEAN
    ========================= */

    $column = trim($key);

    $value = trim($value);

    $column = mysqli_real_escape_string(
        $conn,
        $column
    );

    $value = mysqli_real_escape_string(
        $conn,
        $value
    );

    /* =========================
       AUTO CREATE COLUMN
    ========================= */

    $check_column = mysqli_query(

        $conn,

        "
        SHOW COLUMNS
        FROM penduduk
        LIKE '$column'
        "

    );

    if (

        mysqli_num_rows($check_column) == 0

    ) {

        mysqli_query(

            $conn,

            "
            ALTER TABLE penduduk
            ADD `$column` LONGTEXT NULL
            "

        );

    }

    /* =========================
       MASUKKAN ARRAY
    ========================= */

    $dynamic_columns[] =
    "`$column`";

    $dynamic_values[] =
    "'$value'";
}
?>
```
