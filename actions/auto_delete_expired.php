<?php

$today = date("Y-m-d H:i:s");

$expired_query = mysqli_query(

    $conn,

    "SELECT *
     FROM hasil_generate
     WHERE expired_at <= '$today'"

);

while (
    $exp = mysqli_fetch_assoc(
        $expired_query
    )
) {

    $folder_path =
    "hasil/" . $exp['folder'];

    if (is_dir($folder_path)) {

        hapusFolder($folder_path);

    }

    mysqli_query(

        $conn,

        "DELETE FROM hasil_generate
         WHERE id='".$exp['id']."'"

    );

}

?>