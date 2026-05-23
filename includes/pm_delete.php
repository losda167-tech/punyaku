<?php

if(isset($_GET['hapus'])){

    $id = (int) $_GET['hapus'];

    mysqli_query(
        $conn,
        "DELETE FROM placeholder_fields
        WHERE id='$id'"
    );

    header(
        "Location: placeholder_manager.php?deleted=1"
    );

    exit;

}