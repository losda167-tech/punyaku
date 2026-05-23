<?php

mysqli_query($conn, "

CREATE TABLE IF NOT EXISTS hasil_generate (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nama_konsumen VARCHAR(255),

    bank VARCHAR(255),

    folder VARCHAR(255),

    created_at DATETIME,

    expired_at DATETIME

)

");

?>