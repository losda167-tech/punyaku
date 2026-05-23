<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if(!$conn){
    die("Koneksi gagal");
}

/* =========================
   AMBIL ID
========================= */

$id = $_GET['id'] ?? 0;

if(empty($id)){
    die("ID tidak ditemukan");
}

/* =========================
   AMBIL DATA PENDUDUK
========================= */

$data = mysqli_query(
    $conn,
    "SELECT * FROM penduduk
     WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(!$row){
    die("Data tidak ditemukan");
}

/* =========================
   FUNCTION AMAN
========================= */

function aman($value){

    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );

}

/* =========================
   AMBIL FOLDER BANK
========================= */

$folder_bank =
$_GET['folder'] ?? 'UMUM';

/* =========================
   FILE LAMPIRAN
========================= */

$lampiran_html = "";

if(
    isset($_GET['files']) &&
    is_array($_GET['files']) &&
    count($_GET['files']) > 0
){

    foreach($_GET['files'] as $file){

        $lampiran_html .= "
        <li>".aman($file)."</li>
        ";

    }

}else{

    $lampiran_html = "
    <li></li>
    ";

}

/* =========================
   FORMAT TTL
========================= */

$ttl = '';

if(
    !empty($row['tempat_lahir']) &&
    !empty($row['tanggal_lahir'])
){

    $ttl =
    $row['tempat_lahir'].", ".
    date(
        'd-m-Y',
        strtotime($row['tanggal_lahir'])
    );

}

/* =========================
   HTML PDF
========================= */

$html = '

<style>

body{
    font-family:Arial, sans-serif;
    font-size:14px;
    color:#334155;
    padding:25px;
}

.header{
    text-align:center;
    margin-bottom:25px;
}

.bank{
    font-size:18px;
    font-weight:bold;
    color:#2563eb;
}

.title{
    font-size:28px;
    font-weight:bold;
    margin-top:8px;
    color:#0f172a;
}

.subtitle{
    margin-top:5px;
    color:#64748b;
    font-size:13px;
}

.line{
    margin-top:20px;
    margin-bottom:25px;
    border-bottom:2px solid #2563eb;
}

.card{
    border:1px solid #e2e8f0;
    border-radius:10px;
    padding:20px;
    background:#f8fafc;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    padding:10px 5px;
    vertical-align:top;
}

.label{
    width:35%;
    font-weight:bold;
    color:#0f172a;
}

.section-title{
    margin-top:30px;
    margin-bottom:12px;
    font-size:18px;
    font-weight:bold;
    color:#0f172a;
}

ul{
    padding-left:20px;
    line-height:28px;
}

.footer{
    margin-top:50px;
    text-align:right;
    font-size:12px;
    color:#64748b;
}

</style>

<div class="header">

    <div class="bank">
        '.strtoupper(aman($folder_bank)).'
    </div>

    <div class="title">
        DATA KONSUMEN
    </div>

    <div class="subtitle">
        Sistem Generate Berkas Otomatis
    </div>

</div>

<div class="line"></div>

<div class="card">

<table>

<tr>
<td class="label">Nama</td>
<td>: '.aman($row['nama']).'</td>
</tr>

<tr>
<td class="label">NIK</td>
<td>: '.aman($row['nik']).'</td>
</tr>

<tr>
<td class="label">Tempat, Tanggal Lahir</td>
<td>: '.aman($ttl).'</td>
</tr>

<tr>
<td class="label">Jenis Kelamin</td>
<td>: '.aman($row['jenis_kelamin']).'</td>
</tr>

<tr>
<td class="label">Alamat</td>
<td>: '.aman($row['alamat']).'</td>
</tr>

<tr>
<td class="label">Pekerjaan</td>
<td>: '.aman($row['pekerjaan']).'</td>
</tr>

<tr>
<td class="label">Status Perkawinan</td>
<td>: '.aman($row['status_perkawinan']).'</td>
</tr>

<tr>
<td class="label">Email</td>
<td>: '.aman($row['email']).'</td>
</tr>

<tr>
<td class="label">Telepon</td>
<td>: '.aman($row['telp']).'</td>
</tr>

</table>

</div>

<div class="section-title">
Lampiran File
</div>

<ul>

'.$lampiran_html.'

</ul>

<div class="footer">
Dicetak pada :
'.date('d-m-Y H:i:s').'
</div>

';

/* =========================
   GENERATE PDF
========================= */

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper(
    'A4',
    'portrait'
);

$dompdf->render();

/* =========================
   NAMA FILE PDF
========================= */

$nama_pdf =
'Data_'.
str_replace(
    ' ',
    '_',
    $row['nama']
).
'.pdf';

/* =========================
   TAMPILKAN PDF
========================= */

$dompdf->stream(
    $nama_pdf,
    array(
        "Attachment" => false
    )
);

?>