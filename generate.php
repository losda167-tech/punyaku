<?php

require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

/* =========================
   KONEKSI DATABASE
========================= */

$conn = mysqli_connect("localhost","root","","projek1");

if (!$conn) {
    die("Koneksi gagal: ".mysqli_connect_error());
}

/* =========================
   AMBIL ID PENDUDUK
========================= */

if(!isset($_GET['id'])){

    die("ID penduduk tidak ditemukan");

}

$id = $_GET['id'];

/* =========================
   AMBIL DATA PENDUDUK
========================= */

$query = mysqli_query($conn,"
SELECT * FROM penduduk
WHERE id='$id'
");

if(mysqli_num_rows($query) == 0){

    die("Data penduduk tidak ditemukan");

}

$data = mysqli_fetch_assoc($query);

/* =========================
   AMBIL TEMPLATE TERBARU
========================= */

$template_query = mysqli_query($conn,"
SELECT * FROM template
ORDER BY id DESC
LIMIT 1
");

if(mysqli_num_rows($template_query) == 0){

    die("Template Word belum diupload");

}

$template_data = mysqli_fetch_assoc($template_query);

$template_file = "template/" . $template_data['file_template'];

/* =========================
   CEK FILE TEMPLATE
========================= */

if(!file_exists($template_file)){

    die("File template tidak ditemukan");

}

/* =========================
   LOAD TEMPLATE WORD
========================= */

$template = new TemplateProcessor($template_file);

/* =========================
   FORMAT TTL
========================= */

$ttl = $data['tempat_lahir'] . ", " . $data['tanggal_lahir'];

/* =========================
   GANTI PLACEHOLDER
========================= */

$template->setValue(
    'nama',
    htmlspecialchars($data['nama'])
);

$template->setValue(
    'ttl',
    htmlspecialchars($ttl)
);

$template->setValue(
    'nik',
    htmlspecialchars($data['nik'])
);

$template->setValue(
    'alamat',
    htmlspecialchars($data['alamat'])
);

$template->setValue(
    'pekerjaan',
    htmlspecialchars($data['pekerjaan'])
);

$template->setValue(
    'jenis_kelamin',
    htmlspecialchars($data['jenis_kelamin'])
);

$template->setValue(
    'status_perkawinan',
    htmlspecialchars($data['status_perkawinan'])
);

$template->setValue(
    'email',
    htmlspecialchars($data['email'] ?? '-')
);

$template->setValue(
    'telp',
    htmlspecialchars($data['telp'] ?? '-')
);

/* =========================
   BUAT FOLDER HASIL
========================= */

if(!is_dir("hasil")){

    mkdir("hasil");

}

/* =========================
   NAMA FILE HASIL
========================= */

$nama_file = "hasil/" . $data['nama'] . ".docx";

/* =========================
   SIMPAN FILE
========================= */

$template->saveAs($nama_file);

/* =========================
   DOWNLOAD OTOMATIS
========================= */

header("Content-Description: File Transfer");

header(
    "Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document"
);

header(
    "Content-Disposition: attachment; filename=\"" . basename($nama_file) . "\""
);

header(
    "Content-Length: " . filesize($nama_file)
);

readfile($nama_file);

exit;

?>