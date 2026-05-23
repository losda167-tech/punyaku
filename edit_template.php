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

/* =========================
   AMBIL ID
========================= */

$id = $_GET['id'] ?? 0;

if(empty($id)){
    die("ID template tidak ditemukan");
}

/* =========================
   AMBIL DATA TEMPLATE
========================= */

$query = mysqli_query(
    $conn,
    "SELECT * FROM template
     WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data template tidak ditemukan");
}

/* =========================
   UPDATE TEMPLATE
========================= */

if(isset($_POST['update'])){

    $nama_template =
    mysqli_real_escape_string(
        $conn,
        $_POST['nama_template']
    );

    $kategori =
    mysqli_real_escape_string(
        $conn,
        $_POST['kategori']
    );

    $file_lama =
    $data['file_template'];

    $file_template =
    $file_lama;

    /* =========================
       JIKA UPLOAD FILE BARU
    ========================= */

    if(
        isset($_FILES['file_template']) &&
        $_FILES['file_template']['error'] == 0
    ){

        $nama_file =
        time().'_'.
        basename(
            $_FILES['file_template']['name']
        );

        $tmp =
        $_FILES['file_template']['tmp_name'];

        $folder_upload =
        "uploads/";

        if(!is_dir($folder_upload)){

            mkdir(
                $folder_upload,
                0777,
                true
            );

        }

        $path_baru =
        $folder_upload.$nama_file;

        if(
            move_uploaded_file(
                $tmp,
                $path_baru
            )
        ){

            /* =========================
               HAPUS FILE LAMA
            ========================= */

            $path_lama =
            $folder_upload.$file_lama;

            if(file_exists($path_lama)){

                unlink($path_lama);

            }

            $file_template =
            $nama_file;

        }

    }

    /* =========================
       UPDATE DATABASE
    ========================= */

    mysqli_query(

        $conn,

        "UPDATE template SET

        nama_template='$nama_template',
        kategori='$kategori',
        file_template='$file_template'

        WHERE id='$id'"

    );

    echo "

    <script>

        alert('Template berhasil diupdate');

        window.location='lihat_file.php';

    </script>

    ";

    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Template</title>

<link rel="stylesheet" href="theme.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#0b1120;
    padding:30px;
    color:#e2e8f0;
    transition:0.3s;
}

.container{
    max-width:700px;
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

.card{
    background:#111827;
    padding:35px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    border:1px solid #1e293b;
    margin-top:70px;
}

h1{
    color:#f8fafc;
    margin-bottom:10px;
}

.desc{
    color:#94a3b8;
    margin-bottom:30px;
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#cbd5e1;
}

input,
select{
    width:100%;
    padding:13px;
    border:1px solid #334155;
    border-radius:12px;
    outline:none;
    font-size:14px;
    background:#0f172a;
    color:#f8fafc;
    transition:0.3s;
}

input:focus,
select:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,0.15);
}

.small{
    font-size:13px;
    color:#94a3b8;
    margin-top:8px;
}

.button-group{
    margin-top:30px;
    display:flex;
    gap:12px;
}

.btn{
    flex:1;
    padding:14px;
    border:none;
    border-radius:14px;
    font-size:14px;
    font-weight:bold;
    text-decoration:none;
    text-align:center;
    cursor:pointer;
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

.btn-save{
    background:linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );
    color:white;
}

.btn-save:hover{
    box-shadow:
    0 0 15px rgba(37,99,235,0.45),
    0 0 30px rgba(37,99,235,0.25);
}

.btn-back{
    background:#1e293b;
    color:#f8fafc;
    border:1px solid #334155;
}

.btn-back:hover{
    background:#334155;
    box-shadow:
    0 0 12px rgba(255,255,255,0.12),
    0 0 20px rgba(59,130,246,0.18);
}

/* =========================
   LIGHT MODE
========================= */

body.light-mode{
    background:#f1f5f9 !important;
    color:#0f172a !important;
}

body.light-mode .card{
    background:#ffffff !important;
    border:1px solid #dbeafe !important;
}

body.light-mode h1{
    color:#0f172a !important;
}

body.light-mode .desc{
    color:#64748b !important;
}

body.light-mode label{
    color:#334155 !important;
}

body.light-mode input,
body.light-mode select{
    background:#ffffff !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

body.light-mode .small{
    color:#64748b !important;
}

body.light-mode .btn-back{
    background:#e2e8f0 !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

body.light-mode .btn-back:hover{
    background:#cbd5e1 !important;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    body{
        padding:20px 12px;
    }

    .card{
        padding:25px;
        margin-top:20px;
    }

    .theme-toggle{
        position:relative;
        width:100%;
        margin-bottom:18px;
    }

    .button-group{
        flex-direction:column;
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

    <div class="card">

        <h1>Edit Template</h1>

        <div class="desc">

            Ubah data template dan upload file baru jika diperlukan.

        </div>

        <form
        method="POST"
        enctype="multipart/form-data">

            <div class="form-group">

                <label>Nama Template</label>

                <input
                type="text"
                name="nama_template"
                value="<?php echo $data['nama_template']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>Kategori Bank</label>

                <select
                name="kategori"
                required>

                    <option
                    value="Bank BRI"
                    <?php
                    if($data['kategori']=="Bank BRI"){
                        echo "selected";
                    }
                    ?>>

                        Bank BRI

                    </option>

                    <option
                    value="Bank BTN"
                    <?php
                    if($data['kategori']=="Bank BTN"){
                        echo "selected";
                    }
                    ?>>

                        Bank BTN

                    </option>

                    <option
                    value="Bank Sumsel"
                    <?php
                    if($data['kategori']=="Bank Sumsel"){
                        echo "selected";
                    }
                    ?>>

                        Bank Sumsel

                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Upload File Baru</label>

                <input
                type="file"
                name="file_template"
                accept=".doc,.docx">

                <div class="small">

                    Kosongkan jika tidak ingin mengganti file.

                </div>

            </div>

            <div class="form-group">

                <label>File Saat Ini</label>

                <input
                type="text"
                value="<?php echo $data['file_template']; ?>"
                readonly>

            </div>

            <div class="button-group">

                <button
                type="submit"
                name="update"
                class="btn btn-save">

                    Update Template

                </button>

                <a
                href="lihat_file.php"
                class="btn btn-back">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<script src="theme.js"></script>

</body>
</html>