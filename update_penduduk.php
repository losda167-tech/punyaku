<?php

require_once 'config/koneksi.php';

/* =========================
   AMBIL ID
========================= */

$id =
isset($_POST['id'])
? intval($_POST['id'])
: 0;

if($id <= 0){

    die("ID tidak valid");

}

/* =========================
   AMBIL SEMUA KOLOM DATABASE
========================= */

$columns = [];

$getColumns = mysqli_query(

    $conn,

    "
    SHOW COLUMNS
    FROM penduduk
    "
);

while(

    $col =
    mysqli_fetch_assoc($getColumns)

){

    if($col['Field'] != 'id'){

        $columns[] =
        strtolower(
            trim(
                $col['Field']
            )
        );

    }

}

/* =========================
   STATUS PERKAWINAN
========================= */

$status_perkawinan =

$_POST['status_perkawinan']
?? '';

/* =========================
   FIELD PASANGAN
========================= */

$pasangan_fields = [

    'nama_pasangan',
    'nik_pasangan',
    'tempat_lahir_pasangan',
    'tanggal_lahir_pasangan',
    'alamat_pasangan',
    'pekerjaan_pasangan'

];

/* =========================
   ARRAY UPDATE
========================= */

$update = [];

/* =========================
   LOOP SEMUA KOLOM
========================= */

foreach($columns as $column){

    /* =========================
       SKIP JIKA FIELD
       TIDAK ADA DI FORM
    ========================= */

    if(

        !isset($_POST[$column])

    ){

        continue;
    }

    /* =========================
       AMBIL VALUE
    ========================= */

    $value =
    $_POST[$column];

    /* =========================
       SUPPORT ARRAY
    ========================= */

    if(is_array($value)){

        $value = implode(
            ', ',
            $value
        );
    }

    /* =========================
       TRIM VALUE
    ========================= */

    $value = trim($value);

    /* =========================
       KOSONGKAN DATA PASANGAN
       JIKA BELUM KAWIN
    ========================= */

    if(

        $status_perkawinan != "Kawin"
        &&
        $status_perkawinan != "Sudah Kawin"

    ){

        if(

            in_array(
                $column,
                $pasangan_fields
            )

        ){

            $value = '';

        }

    }

    /* =========================
       ESCAPE SQL
    ========================= */

    $value = mysqli_real_escape_string(

        $conn,

        $value
    );

    /* =========================
       ARRAY UPDATE
    ========================= */

    $update[] =

    "`$column`='$value'";

}

/* =========================
   VALIDASI UPDATE
========================= */

if(empty($update)){

    die(
        "Tidak ada data diupdate"
    );

}

/* =========================
   QUERY UPDATE
========================= */

$sql = "

UPDATE penduduk SET

" .

implode(

    ",",

    $update

)

. "

WHERE id='$id'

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

if(!$query){

    die(

        "<h3>Query Error</h3>" .

        mysqli_error($conn) .

        "<hr><pre>" .

        $sql .

        "</pre>"

    );

}

/* =========================
   SUCCESS
========================= */

echo "

<script>

    alert('Data berhasil diupdate');

    window.location='daftar_konsumen.php';

</script>

";

mysqli_close($conn);

?>