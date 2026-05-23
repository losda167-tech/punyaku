<?php
// File: convert_excel.php

require 'vendor/autoload.php'; // Pastikan path ke PhpSpreadsheet sudah benar

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// 1️⃣ Koneksi database
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) { 
    die("Koneksi gagal: ".mysqli_connect_error());
}

// 2️⃣ Ambil data penduduk
$sql = "SELECT * FROM penduduk ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query gagal: ".mysqli_error($conn));
}

// 3️⃣ Buat Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// 4️⃣ Buat header kolom
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'NIK');
$sheet->setCellValue('D1', 'Tempat Lahir');
$sheet->setCellValue('E1', 'Tanggal Lahir');
$sheet->setCellValue('F1', 'Jenis Kelamin');
$sheet->setCellValue('G1', 'Alamat');
$sheet->setCellValue('H1', 'Pekerjaan');
$sheet->setCellValue('I1', 'Status Perkawinan');
$sheet->setCellValue('J1', 'Email');
$sheet->setCellValue('K1', 'Telepon');

// 5️⃣ Isi data
$rowNumber = 2; // Mulai dari baris 2 karena baris 1 untuk header
while($row = mysqli_fetch_assoc($result)){
    $sheet->setCellValue('A'.$rowNumber, $row['id']);
    $sheet->setCellValue('B'.$rowNumber, $row['nama']);
    $sheet->setCellValue('C'.$rowNumber, $row['nik']);
    $sheet->setCellValue('D'.$rowNumber, $row['tempat_lahir']);
    $sheet->setCellValue('E'.$rowNumber, $row['tanggal_lahir']);
    $sheet->setCellValue('F'.$rowNumber, $row['jenis_kelamin']);
    $sheet->setCellValue('G'.$rowNumber, $row['alamat']);
    $sheet->setCellValue('H'.$rowNumber, $row['pekerjaan']);
    $sheet->setCellValue('I'.$rowNumber, $row['status_perkawinan']);
    $sheet->setCellValue('J'.$rowNumber, $row['email'] ?? '-');
    $sheet->setCellValue('K'.$rowNumber, $row['telp'] ?? '-');
    $rowNumber++;
}

mysqli_close($conn);

// 6️⃣ Simpan sebagai Excel dan langsung download
$filename = 'Data_Penduduk.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'. $filename .'"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>