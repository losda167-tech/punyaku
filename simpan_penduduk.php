<?php

require_once 'config/koneksi.php';

/* =========================
   SKIP FIELD
========================= */

$skip_fields = [

    'submit',
    'simpan',
    'action',
    'csrf',
    'csrf_token',
    'token',
    'id',
    'file',
    'folder',
    'kategori'

];

/* =========================
   ARRAY INSERT
========================= */

$columns = [];
$values  = [];

/* =========================
   LOOP SEMUA POST
========================= */

foreach ($_POST as $key => $value) {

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
       NORMALISASI COLUMN
    ========================= */

    $column = strtolower(
        trim($key)
    );

    /* =========================
       GANTI SPASI KE _
    ========================= */

    $column = str_replace(
        ' ',
        '_',
        $column
    );

    /* =========================
       HANYA IZINKAN
       a-z 0-9 _
    ========================= */

    $column = preg_replace(

        '/[^a-z0-9_]/',

        '',

        $column
    );

    /* =========================
       VALUE
    ========================= */

    $value = trim($value);

    /* =========================
       SKIP FIELD TIDAK VALID
    ========================= */

    if (

        $column == ''
        ||
        in_array(
            $column,
            $skip_fields
        )

    ) {

        continue;
    }

    /* =========================
       ESCAPE SQL
    ========================= */

    $column_sql = mysqli_real_escape_string(

        $conn,

        $column
    );

    $value_sql = mysqli_real_escape_string(

        $conn,

        $value
    );

    /* =========================
       CEK COLUMN DATABASE
    ========================= */

    $check_column = mysqli_query(

        $conn,

        "
        SHOW COLUMNS
        FROM penduduk
        LIKE '$column_sql'
        "
    );

    if (

        mysqli_num_rows($check_column)
        == 0

    ) {

        $create_column = mysqli_query(

            $conn,

            "
            ALTER TABLE penduduk
            ADD `$column_sql`
            LONGTEXT NULL
            "
        );

        if (!$create_column) {

            die(

                "<h3>Gagal membuat kolom</h3>" .

                mysqli_error($conn)

            );
        }
    }

    /* =========================
       MASUKKAN ARRAY INSERT
    ========================= */

    $columns[] =

    "`$column_sql`";

    $values[] =

    "'$value_sql'";
}

/* =========================
   VALIDASI
========================= */

if (empty($columns)) {

    die(
        "Tidak ada data disimpan"
    );
}

/* =========================
   QUERY INSERT
========================= */

$sql = "

INSERT INTO penduduk (

" .

implode(

    ',',

    $columns

)

. "

)

VALUES

(

" .

implode(

    ',',

    $values

)

. "

)

";

/* =========================
   DEBUG QUERY
========================= */

/*
echo "<pre>";

echo $sql;

exit;
*/

/* =========================
   EXECUTE QUERY
========================= */

$query = mysqli_query(

    $conn,

    $sql
);

/* =========================
   ERROR QUERY
========================= */

if (!$query) {

    die(

        "<h3>Query Error</h3>" .

        mysqli_error($conn) .

        "<hr><pre>" .

        $sql .

        "</pre>"
    );
}

/* =========================
   REDIRECT
========================= */

header(

    "Location: tampil.php?success=1"
);

exit;

?>