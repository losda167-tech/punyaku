<?php

$hasil_dir = "hasil";

if (is_dir($hasil_dir)) {

    $folders = scandir($hasil_dir);

    foreach ($folders as $folder) {

        if (
            $folder == "."
            ||
            $folder == ".."
        ) {
            continue;
        }

        $full_path =
        $hasil_dir . "/" . $folder;

        if (is_dir($full_path)) {

            $cek = mysqli_query(

                $conn,

                "SELECT *
                 FROM hasil_generate
                 WHERE folder='$folder'"

            );

            if (mysqli_num_rows($cek) == 0) {

                $created = date(

                    "Y-m-d H:i:s",

                    filemtime($full_path)

                );

                $expired = date(

                    "Y-m-d H:i:s",

                    strtotime(
                        $created . " +30 days"
                    )

                );

                $nama_konsumen = $folder;

                $bank =
                "Bank Tidak Diketahui";

                mysqli_query(

                    $conn,

                    "INSERT INTO hasil_generate
                    (
                        nama_konsumen,
                        bank,
                        folder,
                        created_at,
                        expired_at
                    )
                    VALUES
                    (
                        '$nama_konsumen',
                        '$bank',
                        '$folder',
                        '$created',
                        '$expired'
                    )"

                );

            }

        }

    }

}

?>