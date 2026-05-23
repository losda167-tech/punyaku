<?php

if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    $ambil = mysqli_query(

        $conn,

        "SELECT *
         FROM hasil_generate
         WHERE id='$id'"

    );

    $data_hapus =
    mysqli_fetch_assoc($ambil);

    if ($data_hapus) {

        $folder_path =

        "hasil/" .
        $data_hapus['folder'];

        if (is_dir($folder_path)) {

            hapusFolder($folder_path);

        }

        mysqli_query(

            $conn,

            "DELETE FROM hasil_generate
             WHERE id='$id'"

        );

    }

    header(
        "Location: hasil_generate.php"
    );

    exit;

}

?>