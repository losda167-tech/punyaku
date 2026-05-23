<?php
require 'vendor/autoload.php';
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if(!isset($_GET['file'])){
    die("File tidak ditentukan.");
}

$file = $_GET['file'];
$path = "uploads/" . $file;

if(!file_exists($path)){
    die("File tidak ditemukan di folder uploads.");
}

$ext = pathinfo($file, PATHINFO_EXTENSION);
if($ext != 'docx'){
    die("Hanya file .docx yang bisa dikonversi.");
}

// Load Word
$phpWord = IOFactory::load($path, 'Word2007');

// Buat Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'Isi Dokumen');

// Mulai dari baris 2
$rowNumber = 2;
foreach ($phpWord->getSections() as $section) {
    $elements = $section->getElements();
    foreach ($elements as $element) {
        if(method_exists($element, 'getText')) {
            $sheet->setCellValue('A'.$rowNumber, $element->getText());
            $rowNumber++;
        }
    }
}

// Download Excel
$filename = pathinfo($file, PATHINFO_FILENAME) . ".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'. $filename .'"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>