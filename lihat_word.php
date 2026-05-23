<?php
require 'vendor/autoload.php';

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Writer\HTML;

// Cek parameter file
if(!isset($_GET['file'])){
    die("File tidak ditentukan.");
}

$file = $_GET['file'];
$path = "uploads/" . $file;

// Cek file ada dan ekstensi
if(!file_exists($path)){
    die("File tidak ditemukan di folder uploads.");
}
$ext = pathinfo($file, PATHINFO_EXTENSION);
if(strtolower($ext) != 'docx'){
    die("Hanya file .docx yang bisa dibaca.");
}

// Load Word
$phpWord = IOFactory::load($path, 'Word2007');

// Gunakan HTML Writer
$writer = new HTML($phpWord);

// Render ke variabel
ob_start();
$writer->save("php://output");
$content = ob_get_clean();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lihat Word - <?php echo htmlspecialchars($file); ?></title>
    <style>
        body { font-family: 'Calibri', sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px; }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 25px; }
        .word-content { line-height: 1.5; color: #333; }
        table { border-collapse: collapse; margin: 10px 0; width: 100%; }
        table, th, td { border: 1px solid #888; padding: 5px 10px; }
        th { background-color: #eee; }
        ul, ol { margin-left: 20px; }
        strong { font-weight: bold; }
        em { font-style: italic; }
        a.back-btn { display: inline-block; margin-top: 20px; padding: 8px 15px; background:#3498db; color:white; text-decoration:none; border-radius:5px; }
        a.back-btn:hover { background:#2980b9; }
    </style>
</head>
<body>
<div class="container">
    <h2>Isi Dokumen: <?php echo htmlspecialchars($file); ?></h2>
    <div class="word-content">
        <?php echo $content; ?>
    </div>
    <a href="lihat_file.php" class="back-btn">Kembali ke Daftar File</a>
</div>
</body>
</html>