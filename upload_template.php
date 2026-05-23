<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* =========================
   CEK KOLOM KATEGORI
========================= */

$cek = mysqli_query(
    $conn,
    "SHOW COLUMNS FROM template LIKE 'kategori'"
);

if(mysqli_num_rows($cek) == 0){

    mysqli_query(
        $conn,
        "ALTER TABLE template
         ADD kategori VARCHAR(100)"
    );

}

/* =========================
   UPLOAD TEMPLATE
========================= */

if(isset($_POST['upload'])){

    $nama_template =
    trim($_POST['nama_template']);

    $kategori =
    trim($_POST['kategori']);

    $nama_file =
    $_FILES['file_template']['name'];

    $tmp =
    $_FILES['file_template']['tmp_name'];

    $ext = strtolower(
        pathinfo(
            $nama_file,
            PATHINFO_EXTENSION
        )
    );

    if($ext != "docx"){

        $_SESSION['notif'] = [

            'type' => 'error',
            'title' => 'Upload Gagal',
            'message' => 'File harus format .docx'

        ];

        header(
            "Location: upload_template.php"
        );

        exit;

    }

    /* =========================
       BUAT FOLDER
    ========================= */

    $folder = "template/";

    if(!is_dir($folder)){

        mkdir($folder);

    }

    /* =========================
       NAMA FILE BARU
    ========================= */

    $nama_baru =
    time().'_'.$nama_file;

    /* =========================
       UPLOAD FILE
    ========================= */

    move_uploaded_file(
        $tmp,
        $folder.$nama_baru
    );

    /* =========================
       SIMPAN DATABASE
    ========================= */

    mysqli_query($conn,"
    INSERT INTO template
    (
        nama_template,
        file_template,
        kategori
    )
    VALUES
    (
        '$nama_template',
        '$nama_baru',
        '$kategori'
    )
    ");

    $_SESSION['notif'] = [

        'type' => 'success',
        'title' => 'Upload Berhasil',
        'message' => 'Template berhasil ditambahkan ke sistem'

    ];

    header(
        "Location: upload_template.php"
    );

    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>
Upload Template Berkas
</title>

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
    padding:40px;
    color:#e2e8f0;
    transition:0.3s;
}

.container{
    max-width:700px;
    margin:auto;
    background:rgba(17,24,39,0.95);
    backdrop-filter:blur(12px);
    padding:35px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    border:1px solid rgba(255,255,255,0.06);
}

/* =========================
   NOTIFIKASI
========================= */

.notif{
    position:fixed;
    top:20px;
    right:20px;
    width:340px;
    padding:18px 20px;
    border-radius:18px;
    display:flex;
    gap:15px;
    align-items:flex-start;
    z-index:99999;
    animation:slideNotif 0.4s ease;
    overflow:hidden;
    backdrop-filter:blur(14px);
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

.notif.success{
    background:rgba(16,185,129,0.12);
    border:1px solid rgba(16,185,129,0.35);
}

.notif.error{
    background:rgba(239,68,68,0.12);
    border:1px solid rgba(239,68,68,0.35);
}

.notif-icon{
    font-size:24px;
    margin-top:2px;
}

.notif.success .notif-icon{
    color:#34d399;
}

.notif.error .notif-icon{
    color:#f87171;
}

.notif-title{
    font-size:15px;
    font-weight:700;
    margin-bottom:4px;
}

.notif-message{
    font-size:13px;
    line-height:1.6;
    color:#cbd5e1;
}

.notif-bar{
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    height:4px;
    background:rgba(255,255,255,0.08);
}

.notif-bar::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    height:100%;
    width:100%;
    animation:loadingBar 4s linear forwards;
}

.notif.success .notif-bar::before{
    background:#10b981;
}

.notif.error .notif-bar::before{
    background:#ef4444;
}

@keyframes loadingBar{

    from{
        width:100%;
    }

    to{
        width:0%;
    }

}

@keyframes slideNotif{

    from{
        opacity:0;
        transform:translateX(60px);
    }

    to{
        opacity:1;
        transform:translateX(0);
    }

}

/* =========================
   THEME BUTTON
========================= */

.theme-toggle{
    position:fixed;
    top:20px;
    right:20px;
    z-index:9999;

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

h2{
    text-align:center;
    color:#f8fafc;
    margin-bottom:30px;
    font-size:28px;
}

label{
    font-weight:bold;
    display:block;
    margin-top:18px;
    margin-bottom:8px;
    color:#cbd5e1;
}

input[type="text"],
input[type="file"],
select{
    width:100%;
    padding:13px;
    border-radius:12px;
    border:1px solid #334155;
    font-size:14px;
    outline:none;
    background:#0f172a;
    color:#f8fafc;
    transition:0.3s;
}

input[type="submit"]{
    margin-top:25px;
    width:100%;
    padding:14px;

    background:linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    color:white;
    font-weight:bold;
    border:none;
    border-radius:14px;
    cursor:pointer;
    transition:0.3s;
    font-size:15px;
}

.btn-back{
    display:block;
    text-align:center;
    margin-top:15px;
    padding:13px;

    background:#1e293b;
    color:white;

    text-decoration:none;
    border-radius:14px;
    font-weight:bold;
    transition:0.3s;

    border:1px solid #334155;
}

.info{
    margin-top:30px;
    background:#0f172a;
    padding:20px;
    border-radius:16px;
    font-size:14px;
    line-height:30px;
    border:1px solid #1e293b;
}

.placeholder{
    background:#111827;
    padding:8px 12px;
    border-radius:10px;
    margin-bottom:8px;
    border:1px solid #334155;
    color:#e2e8f0;
}

.group-title{
    margin-top:20px;
    margin-bottom:10px;
    font-weight:bold;
    color:#60a5fa;
    font-size:15px;
}

body.light-mode{
    background:#f1f5f9 !important;
    color:#0f172a !important;
}

body.light-mode .container{
    background:rgba(255,255,255,0.92) !important;
    border:1px solid #dbeafe !important;
}

body.light-mode h2{
    color:#0f172a !important;
}

body.light-mode label{
    color:#334155 !important;
}

body.light-mode input[type="text"],
body.light-mode input[type="file"],
body.light-mode select{
    background:#ffffff !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

body.light-mode .info{
    background:#f8fafc !important;
    border:1px solid #dbeafe !important;
}

body.light-mode .placeholder{
    background:#ffffff !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

body.light-mode .group-title{
    color:#2563eb !important;
}

body.light-mode .btn-back{
    background:#e2e8f0 !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

@media(max-width:768px){

    body{
        padding:20px 12px;
    }

    .container{
        padding:25px;
    }

}

</style>

</head>

<body>

<?php if(isset($_SESSION['notif'])){ ?>

<div
class="notif <?php echo $_SESSION['notif']['type']; ?>"
id="notifBox">

<div class="notif-icon">

<?php

if($_SESSION['notif']['type'] == 'success'){

    echo "✅";

}else{

    echo "⚠️";

}

?>

</div>

<div>

<div class="notif-title">

<?php
echo $_SESSION['notif']['title'];
?>

</div>

<div class="notif-message">

<?php
echo $_SESSION['notif']['message'];
?>

</div>

</div>

<div class="notif-bar"></div>

</div>

<?php unset($_SESSION['notif']); } ?>

<button
id="toggleTheme"
class="theme-toggle">

☀️ Light Mode

</button>

<div class="container">

<h2>
Upload Template Berkas
</h2>

<form
method="post"
enctype="multipart/form-data">

<label>
Nama Template
</label>

<input
type="text"
name="nama_template"
required>

<label>
Pilih Bank / Kategori
</label>

<select
name="kategori"
required>

<option value="">
-- Pilih Kategori --
</option>

<option value="Bank BRI">
Bank BRI
</option>

<option value="Bank BTN">
Bank BTN
</option>

<option value="Bank Sumsel">
Bank Sumsel
</option>

<option value="Bank BNI">
Bank BNI
</option>

</select>

<label>
Pilih File (.docx)
</label>

<input
type="file"
name="file_template"
accept=".docx"
required>

<input
type="submit"
name="upload"
value="Upload Template">

<a
href="tampil.php"
class="btn-back">

Kembali ke Dashboard

</a>

</form>

<div class="info">

<b>
Placeholder yang bisa digunakan:
</b>

<div class="group-title">
PLACEHOLDER DEFAULT
</div>

<?php

$default_placeholder = [

    'nama',
    'ttl',
    'nik',
    'alamat',
    'pekerjaan',
    'jenis_kelamin',
    'status_perkawinan',
    'email',
    'telp',

    'nama_pasangan',
    'nik_pasangan',
    'ttl_pasangan',
    'alamat_pasangan',
    'pekerjaan_pasangan',

    'nama_perumahan',
    'nomor_rumah',
    'luas_tanah_lantai',
    'alamat_perumahan',
    'kota_kabupaten_provinsi',

    'lampiran'

];

foreach($default_placeholder as $item){

    echo '
    <div class="placeholder">
        ${'.$item.'}
    </div>
    ';

}

?>

<div class="group-title">
PLACEHOLDER CUSTOM
</div>

<?php

$custom = mysqli_query(
    $conn,
    "SELECT *
     FROM placeholder_fields
     ORDER BY bagian_form ASC, id DESC"
);

while($c = mysqli_fetch_assoc($custom)){

    echo '
    <div class="placeholder">
        ${'.$c['nama_placeholder'].'}
    </div>
    ';

}

?>

</div>

</div>

<script>

setTimeout(function(){

const notif =
document.getElementById(
    "notifBox"
);

if(notif){

    notif.style.opacity = "0";

    notif.style.transform =
    "translateX(80px)";

    setTimeout(function(){

        notif.remove();

    },400);

}

},4000);

/* =========================
   DARK MODE
========================= */

const toggleTheme =
document.getElementById(
    "toggleTheme"
);

if(
    localStorage.getItem("theme")
    === "light"
){

    document.body.classList.add(
        "light-mode"
    );

    toggleTheme.innerHTML =
    "🌙 Dark Mode";

}

toggleTheme.addEventListener(
"click",
function(){

    document.body.classList.toggle(
        "light-mode"
    );

    if(
        document.body.classList.contains(
            "light-mode"
        )
    ){

        localStorage.setItem(
            "theme",
            "light"
        );

        toggleTheme.innerHTML =
        "🌙 Dark Mode";

    }else{

        localStorage.setItem(
            "theme",
            "dark"
        );

        toggleTheme.innerHTML =
        "☀️ Light Mode";

    }

}
);

</script>

</body>
</html>