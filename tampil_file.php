<?php
$folder = "uploads/";
if(!is_dir($folder)){
    die("Folder uploads tidak ditemukan!");
}

$files = scandir($folder);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar File Upload</title>
    <style>
        body { font-family: Arial; background:#f0f2f5; padding:20px; margin:0; }
        h2 { color:#34495e; text-align:center; }
        .container { max-width:900px; margin:auto; }
        table { width:100%; border-collapse:collapse; margin-top:15px; background:white; border-radius:6px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left; font-size:14px; }
        th { background-color:#34495e; color:white; }
        tr:nth-child(even) { background-color:#f2f2f2; }
        a.link-btn { background:#3498db; color:white; padding:5px 10px; text-decoration:none; border-radius:4px; margin-right:5px; }
        a.link-btn:hover { background:#2980b9; }
        .excel-btn { background:#27ae60; }
        .excel-btn:hover { background:#1e8449; }
        .footer-btns { margin-top:15px; }
    </style>
</head>
<body>
    <h2>Daftar File Upload</h2>
    <div class="container">
        <table>
            <tr>
                <th>No</th>
                <th>Nama File</th>
                <th>Aksi</th>
            </tr>
            <?php
            $i = 1;
            foreach($files as $file){
                if($file == "." || $file == "..") continue;
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $lihatBtn = '';
                $excelBtn = '';

                if($ext == 'docx'){
                    $lihatBtn = "<a href='lihat_file.php?file=".$file."' class='link-btn'>Lihat Word</a>";
                    $excelBtn = "<a href='convert_word_to_excel.php?file=".$file."' class='link-btn excel-btn'>Convert ke Excel</a>";
                }

                echo "<tr>
                        <td>".$i."</td>
                        <td>".$file."</td>
                        <td>
                            <a href='".$folder.$file."' target='_blank' class='link-btn'>Buka / Download</a>
                            $lihatBtn
                            $excelBtn
                        </td>
                      </tr>";
                $i++;
            }

            if($i == 1){
                echo "<tr><td colspan='3' style='text-align:center'>Tidak ada file di folder uploads.</td></tr>";
            }
            ?>
        </table>
        <div class="footer-btns">
            <a href="tampil.php" class="link-btn">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>