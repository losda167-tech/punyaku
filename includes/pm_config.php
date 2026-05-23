<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {
    die("Koneksi gagal");
}

mysqli_query($conn, "
CREATE TABLE IF NOT EXISTS placeholder_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label_form VARCHAR(255),
    nama_placeholder VARCHAR(255),
    tag_word TEXT,
    type_input VARCHAR(100),
    wajib_diisi TINYINT(1),
    bagian_form VARCHAR(100),
    select_option TEXT
)
");