<?php

$folder = "hasil/";

if(!is_dir($folder)){
    die("Folder hasil tidak ditemukan!");
}

$files = scandir($folder);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cetak Berkas</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f6f9;
    padding:30px;
}

/* Container */

.container{
    max-width:1100px;
    margin:auto;
}

/* Header */

.header{
    background:white;
    padding:25px;
    border-radius:12px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.header h1{
    color:#111827;
    margin-bottom:8px;
}

.header p{
    color:#6b7280;
    font-size:14px;
}

/* Tombol */

.button-group{
    margin-top:20px;
}

.btn{
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    color:white;
    font-size:14px;
    transition:0.3s;
}

.btn-back{
    background:#374151;
}

.btn-back:hover{
    background:#1f2937;
}

/* Table */

.table-container{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f9fafb;
    padding:16px;
    text-align:left;
    color:#374151;
    font-size:14px;
    border-bottom:1px solid #eee;
}

td{
    padding:16px;
    border-bottom:1px solid #f1f1f1;
    font-size:14px;
}

tr:hover{
    background:#f9fbff;
}

/* Action Buttons */

.action-btn{
    text-decoration:none;
    color:white;
    padding:8px 14px;
    border-radius:6px;
    font-size:13px;
    display:inline-block;
    margin-right:5px;
    transition:0.3s;
}

.btn-open{
    background:#2563eb;
}

.btn-open:hover{
    background:#1d4ed8;
}

.btn-print{
    background:#10b981;
}

.btn-print:hover{
    background:#059669;
}

/* Empty */

.empty{
    text-align:center;
    padding:30px;
    color:#6b7280;
}

</style>

</head>

<body>

<div class="container">

    <!-- Header -->

    <div class="header">

        <h1>Cetak Berkas</h1>

        <p>
            Daftar seluruh file hasil generate dokumen konsumen.
        </p>

        <div class="button-group">

            <a href="tampil.php" class="btn btn-back">
                ← Kembali ke Dashboard
            </a>

        </div>

    </div>

    <!-- Table -->

    <div class="table-container">

        <table>

            <tr>
                <th>No</th>
                <th>Nama File</th>
                <th>Aksi</th>
            </tr>

            <?php

            $no = 1;

            foreach($files as $file){

                if($file == "." || $file == ".."){
                    continue;
                }

            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>

                <td>
                    <?php echo $file; ?>
                </td>

                <td>

                    <!-- Buka -->

                    <a href="<?php echo $folder.$file; ?>"
                       target="_blank"
                       class="action-btn btn-open">

                        Buka

                    </a>

                    <!-- Cetak -->

                    <a href="<?php echo $folder.$file; ?>"
                       target="_blank"
                       class="action-btn btn-print">

                        Cetak

                    </a>

                </td>

            </tr>

            <?php } ?>

            <?php if($no == 1){ ?>

            <tr>

                <td colspan="3" class="empty">
                    Belum ada file hasil generate.
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>