<div class="table-container">

    <table>

        <tr>

            <th>Status</th>
            <th>Nama Konsumen</th>
            <th>Bank</th>
            <th>Folder</th>
            <th>Tanggal Generate</th>
            <th>Expired</th>
            <th>Jumlah File</th>
            <th>Hapus</th>

        </tr>

        <?php

        while (
            $row =
            mysqli_fetch_assoc($data)
        ) {

            $folder_path =
            "hasil/" .
            $row['folder'];

            $jumlah_file = 0;

            if (
                is_dir($folder_path)
            ) {

                $jumlah_file =

                count(

                    array_diff(

                        scandir(
                            $folder_path
                        ),

                        array(
                            '.',
                            '..'
                        )

                    )

                );

            }

            $expired =
            strtotime(
                $row['expired_at']
            );

            $now = time();

            $selisih =
            $expired - $now;

            $hari =
            floor(
                $selisih / 86400
            );

            $status =
            $selisih > 0
            ? "Aktif"
            : "Expired";

        ?>

        <tr>

            <td>

                <span class="

                status

                <?php

                echo
                $status == "Aktif"
                ?

                "active-status"

                :

                "expired-status";

                ?>

                "></span>

                <span class="

                badge

                <?php

                echo
                $status == "Aktif"
                ?

                "badge-active"

                :

                "badge-expired";

                ?>

                ">

                    <?php
                    echo $status;
                    ?>

                </span>

            </td>

            <td>

                <?php
                echo $row['nama_konsumen'];
                ?>

            </td>

            <td>

                <?php
                echo $row['bank'];
                ?>

            </td>

            <td>

                <?php
                echo $row['folder'];
                ?>

            </td>

            <td>

                <?php
                echo $row['created_at'];
                ?>

            </td>

            <td>

                <?php

                if (
                    $status == "Aktif"
                ) {

                    echo
                    $hari .
                    " hari lagi";

                } else {

                    echo
                    "Sudah Expired";

                }

                ?>

            </td>

            <td>

                <?php
                echo $jumlah_file;
                ?>

                file

            </td>

            <td>

                <a

                href="?hapus=<?php
                echo $row['id'];
                ?>"

                onclick="
                return confirm(
                'Hapus hasil generate ini?'
                )
                ">

                    <button
                    class="delete-btn">

                        Hapus

                    </button>

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>