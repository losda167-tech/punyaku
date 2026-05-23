<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if(!$conn){
    die("Koneksi gagal");
}

$folder = "uploads/";

if(!is_dir($folder)){
    mkdir($folder,0777,true);
}

/* =========================
   HAPUS FILE
========================= */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $ambil = mysqli_query(
        $conn,
        "SELECT * FROM template WHERE id='$id'"
    );

    $data = mysqli_fetch_assoc($ambil);

    if($data){

        $path =
        $folder.$data['file_template'];

        if(file_exists($path)){

            unlink($path);

        }

        mysqli_query(
            $conn,
            "DELETE FROM template
             WHERE id='$id'"
        );

    }

    header("Location: lihat_file.php");
    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Daftar File Upload</title>

<link rel="stylesheet" href="theme.css">

<style>

*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:Arial,sans-serif;
}

body{
    background:#0b1120;
    padding:30px;
    color:#e2e8f0;
    transition:0.3s;
}

.container{
    max-width:1200px;
    margin:auto;
    position:relative;
}

/* =========================
   THEME BUTTON
========================= */

.theme-toggle{
    position:absolute;
    top:0;
    right:0;
    padding:12px 18px;
    border:none;
    border-radius:14px;
    cursor:pointer;
    font-weight:bold;
    background:#ffffff;
    color:#0b1120;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 5px 20px rgba(0,0,0,0.25);
}

.theme-toggle::before{
    content:"";
    position:absolute;
    top:0;
    left:-120%;
    width:80%;
    height:100%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.7),
        transparent
    );
    transition:0.6s;
}

.theme-toggle:hover::before{
    left:130%;
}

.theme-toggle:hover{
    box-shadow:
    0 0 12px rgba(255,255,255,0.35),
    0 0 25px rgba(59,130,246,0.35);
    transform:translateY(-2px);
}

h1{
    color:#f8fafc;
    margin-bottom:10px;
    padding-top:70px;
}

.desc{
    color:#94a3b8;
    margin-bottom:15px;
}

.bank-box{
    background:#111827;
    padding:25px;
    border-radius:22px;
    margin-bottom:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    border:1px solid #1e293b;
}

.bank-title{
    font-size:22px;
    font-weight:bold;
    color:#f8fafc;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:white;
    padding:14px;
    text-align:left;
    font-size:14px;
}

td{
    padding:14px;
    border-bottom:1px solid #1e293b;
    font-size:14px;
    color:#e2e8f0;
}

tr:nth-child(even){
    background:#0f172a;
}

tr:hover{
    background:#172033;
}

.btn{
    padding:8px 12px;
    text-decoration:none;
    border-radius:10px;
    color:white;
    font-size:13px;
    display:inline-block;
    margin-right:5px;
    margin-bottom:5px;
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.btn::before{
    content:"";
    position:absolute;
    top:0;
    left:-120%;
    width:70%;
    height:100%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.4),
        transparent
    );
    transition:0.6s;
}

.btn:hover::before{
    left:130%;
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-open{
    background:#2563eb;
}

.btn-open:hover{
    box-shadow:
    0 0 12px rgba(37,99,235,0.45),
    0 0 25px rgba(37,99,235,0.25);
}

.btn-edit{
    background:#f59e0b;
}

.btn-edit:hover{
    box-shadow:
    0 0 12px rgba(245,158,11,0.45),
    0 0 25px rgba(245,158,11,0.25);
}

.btn-delete{
    background:#ef4444;
}

.btn-delete:hover{
    box-shadow:
    0 0 12px rgba(239,68,68,0.45),
    0 0 25px rgba(239,68,68,0.25);
}

.btn-back{
    background:#1e293b;
    margin-bottom:30px;
    border:1px solid #334155;
}

.btn-back:hover{
    background:#334155;
    box-shadow:
    0 0 12px rgba(255,255,255,0.12),
    0 0 20px rgba(59,130,246,0.18);
}

.empty{
    text-align:center;
    color:#94a3b8;
    padding:20px;
}

/* =========================
   LIGHT MODE
========================= */

body.light-mode{
    background:#f1f5f9 !important;
    color:#0f172a !important;
}

body.light-mode h1{
    color:#0f172a !important;
}

body.light-mode .desc{
    color:#64748b !important;
}

body.light-mode .bank-box{
    background:#ffffff !important;
    border:1px solid #dbeafe !important;
}

body.light-mode .bank-title{
    color:#0f172a !important;
}

body.light-mode td{
    color:#0f172a !important;
    border-bottom:1px solid #e2e8f0 !important;
}

body.light-mode tr:nth-child(even){
    background:#f8fafc !important;
}

body.light-mode tr:hover{
    background:#eef6ff !important;
}

body.light-mode .btn-back{
    background:#e2e8f0 !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

body.light-mode .btn-back:hover{
    background:#cbd5e1 !important;
}

body.light-mode .empty{
    color:#64748b !important;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    body{
        padding:20px 12px;
    }

    .theme-toggle{
        position:relative;
        width:100%;
        margin-bottom:18px;
    }

    h1{
        padding-top:0;
    }

    table{
        display:block;
        overflow-x:auto;
    }

}

</style>

</head>

<body>

<div class="container">

    <button
    id="toggleTheme"
    class="theme-toggle">

        ☀️ Light Mode

    </button>

    <h1>Daftar File Template</h1>

    <div class="desc">

        Semua template otomatis dipisahkan berdasarkan kategori bank.

    </div>

    <a href="tampil.php" class="btn btn-back">

        ← Kembali ke Dashboard

    </a>

<?php

$kategori_list = [

    "Bank BRI",
    "Bank BTN",
    "Bank Sumsel",
    "Bank BNI"

];

foreach($kategori_list as $kategori){

?>

<div class="bank-box">

    <div class="bank-title">

        <?php echo $kategori; ?>

    </div>

    <table>

        <tr>

            <th>No</th>
            <th>Nama Template</th>
            <th>Nama File</th>
            <th>Aksi</th>

        </tr>

<?php

$no = 1;

$query = mysqli_query(

    $conn,

    "SELECT * FROM template
     WHERE kategori='$kategori'
     ORDER BY
     CAST(
        SUBSTRING_INDEX(
            nama_template,
            '.',
            1
        ) AS UNSIGNED
     ) ASC,
     nama_template ASC"

);

if(mysqli_num_rows($query) > 0){

    while($row = mysqli_fetch_assoc($query)){

?>

<tr>

    <td>
        <?php echo $no++; ?>
    </td>

    <td>
        <?php echo $row['nama_template']; ?>
    </td>

    <td>
        <?php echo $row['file_template']; ?>
    </td>

    <td>

        <a
        href="uploads/<?php echo $row['file_template']; ?>"
        target="_blank"
        class="btn btn-open">

        Buka

        </a>

        <a
        href="uploads/<?php echo $row['file_template']; ?>"
        download
        class="btn btn-open">

        Download

        </a>

        <a
        href="edit_template.php?id=<?php echo $row['id']; ?>"
        class="btn btn-edit">

        Edit

        </a>

        <a
        href="?hapus=<?php echo $row['id']; ?>"
        class="btn btn-delete"
        onclick="return confirm('Yakin ingin menghapus file ini?')">

        Hapus

        </a>

    </td>

</tr>

<?php

    }

}else{

    echo "

    <tr>

        <td colspan='4' class='empty'>

            Belum ada template

        </td>

    </tr>

    ";

}

?>

    </table>

</div>

<?php } ?>

</div>

<script src="theme.js"></script>

</body>
</html>