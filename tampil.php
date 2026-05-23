<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {
    die(
        "Koneksi gagal: ".
        mysqli_connect_error()
    );
}

/* =========================
   TOTAL KONSUMEN
========================= */

$total_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
     FROM penduduk"
);

$total_row = mysqli_fetch_assoc(
    $total_result
);

$total_konsumen =
$total_row['total'] ?? 0;

/* =========================
   TOTAL BERKAS
========================= */

$berkas_count = 0;

if(is_dir('hasil')){

    $files = scandir('hasil');

    $berkas_count =
    count(
        array_diff(
            $files,
            array('.', '..')
        )
    );

}

/* =========================
   KONSUMEN HARI INI
========================= */

$konsumen_hari_ini = 0;

$cek_kolom = mysqli_query(
    $conn,
    "SHOW COLUMNS FROM penduduk
     LIKE 'tanggal_input'"
);

if(
    mysqli_num_rows($cek_kolom) > 0
){

    $today = date('Y-m-d');

    $today_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) as total
         FROM penduduk
         WHERE DATE(tanggal_input)='$today'"
    );

    $today_row = mysqli_fetch_assoc(
        $today_result
    );

    $konsumen_hari_ini =
    $today_row['total'];

}

/* =========================
   DATA TERBARU
========================= */

$sql = "
SELECT *
FROM penduduk
ORDER BY id DESC
LIMIT 5
";

$result = mysqli_query(
    $conn,
    $sql
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Penduduk</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#06121f;
    color:#e2e8f0;
    overflow-x:hidden;
    transition:0.2s;
}

/* =========================
   SCROLLBAR
========================= */

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-track{
    background:#081522;
}

::-webkit-scrollbar-thumb{
    background:#1e3a5f;
    border-radius:20px;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#081522;
    border-right:1px solid rgba(255,255,255,0.05);
    padding:24px 18px;
    overflow-y:auto;
    transition:0.2s;
}

.logo{
    text-align:center;
    margin-bottom:35px;
}

.logo h2{
    color:#ffffff;
    font-size:28px;
    font-weight:800;
    letter-spacing:1px;
}

.logo span{
    color:#60a5fa;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:14px;
    text-decoration:none;
    color:#e2e8f0;
    padding:14px 18px;
    border-radius:16px;
    margin-bottom:12px;
    font-size:14px;
    font-weight:600;
    transition:0.2s;
    background:#0f1f32;
    border:1px solid rgba(255,255,255,0.04);
}

.sidebar a i{
    width:20px;
    text-align:center;
}

.sidebar a:hover{
    transform:translateX(3px);
    background:#16395f;
}

/* =========================
   NAVBAR
========================= */

.navbar{
    margin-left:250px;
    height:75px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
    background:#081522;
    border-bottom:1px solid rgba(255,255,255,0.05);
}

.navbar .title{
    font-size:28px;
    font-weight:800;
    color:#ffffff;
}

.navbar-right{
    display:flex;
    align-items:center;
    gap:18px;
}

.info{
    color:#94a3b8;
    font-size:14px;
    font-weight:500;
}

.theme-btn{
    border:none;
    padding:11px 18px;
    border-radius:14px;
    cursor:pointer;
    font-weight:700;
    background:#ffffff;
    color:#06121f;
    transition:0.2s;
}

.theme-btn:hover{
    transform:translateY(-2px);
}

/* =========================
   MAIN
========================= */

.main{
    margin-left:250px;
    padding:30px;
}

/* =========================
   GREETING
========================= */

.greeting{
    background:#081522;
    border:1px solid rgba(255,255,255,0.05);
    border-radius:24px;
    padding:30px;
    margin-bottom:28px;
    animation:fadeUp 0.4s ease;
}

.greeting h2{
    font-size:30px;
    color:#ffffff;
    margin-bottom:10px;
}

.greeting p{
    color:#94a3b8;
    line-height:1.8;
    font-size:14px;
}

/* =========================
   CARD
========================= */

.card-container{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
    margin-bottom:28px;
}

.card{
    border-radius:22px;
    padding:24px;
    transition:0.2s;
    border:1px solid rgba(255,255,255,0.05);
    animation:fadeUp 0.5s ease;
}

.card:hover{
    transform:translateY(-3px);
}

.card-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px;
}

.card-icon{
    width:54px;
    height:54px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    background:rgba(255,255,255,0.12);
}

.card h3{
    font-size:15px;
    font-weight:500;
    opacity:0.9;
}

.card strong{
    font-size:38px;
    font-weight:800;
}

.blue{
    background:
    linear-gradient(
        135deg,
        #16395f,
        #1b4673
    );
}

.green{
    background:
    linear-gradient(
        135deg,
        #0f3b56,
        #14557d
    );
}

.red{
    background:
    linear-gradient(
        135deg,
        #102b47,
        #18406b
    );
}

/* =========================
   QUICK ACTION
========================= */

.quick-action{
    background:#081522;
    border-radius:24px;
    padding:28px;
    margin-bottom:28px;
    border:1px solid rgba(255,255,255,0.05);
}

.quick-action h2{
    margin-bottom:22px;
    color:#ffffff;
    font-size:24px;
}

.action-buttons{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
}

.action-buttons a{
    text-decoration:none;
    color:white;
    padding:22px;
    border-radius:18px;
    transition:0.2s;
    background:#0f2740;
    border:1px solid rgba(255,255,255,0.05);
}

.action-buttons a:hover{
    transform:translateY(-3px);
    background:#16395f;
}

.action-buttons a i{
    font-size:24px;
    margin-bottom:14px;
}

.action-buttons a h4{
    margin-bottom:6px;
    font-size:16px;
}

.action-buttons a p{
    font-size:13px;
    color:#cbd5e1;
    line-height:1.6;
}

/* =========================
   TABLE
========================= */

.table-container{
    background:#081522;
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.05);
}

.table-header{
    padding:24px 28px;
    border-bottom:1px solid rgba(255,255,255,0.05);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
}

.table-header h2{
    font-size:24px;
    color:#ffffff;
}

.search-box{
    position:relative;
}

.search-box input{
    width:260px;
    padding:12px 16px 12px 42px;
    border:none;
    border-radius:14px;
    background:#0f1f32;
    color:white;
    outline:none;
    border:1px solid rgba(255,255,255,0.05);
}

.search-box i{
    position:absolute;
    left:15px;
    top:13px;
    color:#94a3b8;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0b1727;
    padding:16px;
    text-align:left;
    color:#94a3b8;
    font-size:13px;
    text-transform:uppercase;
}

td{
    padding:16px;
    border-bottom:1px solid rgba(255,255,255,0.05);
    color:#e2e8f0;
    font-size:14px;
}

tr{
    transition:0.2s;
}

tr:hover{
    background:#102133;
}

.badge{
    background:rgba(37,99,235,0.15);
    color:#60a5fa;
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

/* =========================
   LIGHT MODE
========================= */

body.light-mode{
    background:#f1f5f9;
    color:#0f172a;
}

body.light-mode .sidebar,
body.light-mode .navbar,
body.light-mode .greeting,
body.light-mode .quick-action,
body.light-mode .table-container{
    background:#ffffff;
    border:1px solid #dbeafe;
}

body.light-mode .sidebar a{
    background:#f8fafc;
    color:#0f172a;
    border:1px solid #e2e8f0;
}

body.light-mode .sidebar a:hover{
    background:#dbeafe;
    color:#0f172a;
}

body.light-mode .logo h2,
body.light-mode .navbar .title,
body.light-mode .greeting h2,
body.light-mode .quick-action h2,
body.light-mode .table-header h2{
    color:#0f172a;
}

body.light-mode .blue{
    background:
    linear-gradient(
        135deg,
        #dbeafe,
        #bfdbfe
    );
    color:#1e3a8a;
}

body.light-mode .green{
    background:
    linear-gradient(
        135deg,
        #dcfce7,
        #bbf7d0
    );
    color:#166534;
}

body.light-mode .red{
    background:
    linear-gradient(
        135deg,
        #fee2e2,
        #fecaca
    );
    color:#991b1b;
}

body.light-mode .card h3,
body.light-mode .card strong{
    color:inherit;
}

body.light-mode .card-icon{
    background:rgba(255,255,255,0.6);
}

body.light-mode .card-icon i{
    color:inherit;
}

body.light-mode th{
    background:#f8fafc;
    color:#0f172a;
}

body.light-mode td{
    color:#0f172a;
    border-bottom:1px solid #e2e8f0;
}

body.light-mode tr:hover{
    background:#f8fafc;
}

body.light-mode .search-box input{
    background:#ffffff;
    color:#0f172a;
    border:1px solid #cbd5e1;
}

body.light-mode .action-buttons a{
    background:#f8fafc;
    color:#0f172a;
    border:1px solid #e2e8f0;
}

body.light-mode .action-buttons a:hover{
    background:#dbeafe;
}

body.light-mode .badge{
    background:#dbeafe;
    color:#1d4ed8;
}

/* =========================
   ANIMATION
========================= */

@keyframes fadeUp{

    from{
        opacity:0;
        transform:translateY(10px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .navbar{
        margin-left:0;
        flex-direction:column;
        gap:15px;
        height:auto;
        padding:20px;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    .table-header{
        flex-direction:column;
        align-items:flex-start;
    }

    .search-box input{
        width:100%;
    }

    table{
        display:block;
        overflow-x:auto;
    }

}

</style>

<script>

function showTimeWIB(){

    const now = new Date();

    const utc =
    now.getTime() +
    (now.getTimezoneOffset() * 60000);

    const wibTime =
    new Date(utc + (7 * 60 * 60 * 1000));

    const h =
    String(
        wibTime.getHours()
    ).padStart(2,'0');

    const m =
    String(
        wibTime.getMinutes()
    ).padStart(2,'0');

    const s =
    String(
        wibTime.getSeconds()
    ).padStart(2,'0');

    document
    .getElementById('current-time')
    .textContent =
    h + ':' + m + ':' + s;

    setTimeout(
        showTimeWIB,
        1000
    );

}

window.onload = function(){

    showTimeWIB();

    const btn =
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

        btn.innerHTML =
        "🌙 Dark";

    }

    btn.onclick = function(){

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

            btn.innerHTML =
            "🌙 Dark";

        }else{

            localStorage.setItem(
                "theme",
                "dark"
            );

            btn.innerHTML =
            "☀️ Light";

        }

    }

}

/* =========================
   SEARCH TABLE
========================= */

function searchTable(){

    let input =
    document
    .getElementById("searchInput")
    .value
    .toLowerCase();

    let rows =
    document.querySelectorAll(
        "#dataTable tr"
    );

    rows.forEach((row,index)=>{

        if(index === 0) return;

        let text =
        row.innerText.toLowerCase();

        row.style.display =
        text.includes(input)
        ? ""
        : "none";

    });

}

</script>

</head>

<body>

<div class="sidebar">

    <div class="logo">

        <h2>
            Admin<span>Panel</span>
        </h2>

    </div>

    <a href="#">

        <i class="fa-solid fa-house"></i>

        Dashboard

    </a>

    <a href="tambah_penduduk.php">

        <i class="fa-solid fa-user-plus"></i>

        Input Konsumen

    </a>

    <a href="daftar_konsumen.php">

        <i class="fa-solid fa-users"></i>

        Daftar Konsumen

    </a>

    <a href="upload_template.php">

        <i class="fa-solid fa-upload"></i>

        Upload Template

    </a>

    <a href="placeholder_manager.php">

        <i class="fa-solid fa-code"></i>

        Kelola Placeholder

    </a>

    <a href="generate_berkas.php">

        <i class="fa-solid fa-file-lines"></i>

        Generate Berkas

    </a>

    <a href="lihat_file.php">

        <i class="fa-solid fa-folder-open"></i>

        Lihat File

    </a>

    <a href="hasil_generate.php">

        <i class="fa-solid fa-folder-tree"></i>

        Hasil Generate

    </a>

</div>

<div class="navbar">

    <div class="title">
        Dashboard Admin
    </div>

    <div class="navbar-right">

        <button
        id="toggleTheme"
        class="theme-btn">

            ☀️ Light

        </button>

        <div class="info">

            <span id="current-time"></span>

            |

            Lubuklinggau (WIB)

        </div>

    </div>

</div>

<div class="main">

    <div class="greeting">

        <h2>
            Selamat Datang, Admin 👋
        </h2>

        <p>
            Sistem Management Konsumen &
            Generate Berkas Otomatis.
        </p>

    </div>

    <div class="card-container">

        <div class="card blue">

            <div class="card-top">

                <div>

                    <h3>
                        Total Konsumen
                    </h3>

                </div>

                <div class="card-icon">

                    <i class="fa-solid fa-users"></i>

                </div>

            </div>

            <strong>
                <?php echo $total_konsumen; ?>
            </strong>

        </div>

        <div class="card green">

            <div class="card-top">

                <div>

                    <h3>
                        Total Berkas
                    </h3>

                </div>

                <div class="card-icon">

                    <i class="fa-solid fa-folder"></i>

                </div>

            </div>

            <strong>
                <?php echo $berkas_count; ?>
            </strong>

        </div>

        <div class="card red">

            <div class="card-top">

                <div>

                    <h3>
                        Konsumen Hari Ini
                    </h3>

                </div>

                <div class="card-icon">

                    <i class="fa-solid fa-calendar-day"></i>

                </div>

            </div>

            <strong>
                <?php echo $konsumen_hari_ini; ?>
            </strong>

        </div>

    </div>

    <div class="quick-action">

        <h2>
            Quick Action
        </h2>

        <div class="action-buttons">

            <a href="tambah_penduduk.php">

                <i class="fa-solid fa-user-plus"></i>

                <h4>
                    Tambah Konsumen
                </h4>

                <p>
                    Tambahkan data
                    konsumen baru.
                </p>

            </a>

            <a href="upload_template.php">

                <i class="fa-solid fa-upload"></i>

                <h4>
                    Upload Template
                </h4>

                <p>
                    Upload template DOCX bank.
                </p>

            </a>

            <a href="generate_berkas.php">

                <i class="fa-solid fa-file-lines"></i>

                <h4>
                    Generate Berkas
                </h4>

                <p>
                    Generate otomatis
                    semua file.
                </p>

            </a>

            <a href="placeholder_manager.php">

                <i class="fa-solid fa-code"></i>

                <h4>
                    Kelola Placeholder
                </h4>

                <p>
                    Tambah placeholder dynamic
                    untuk form & DOCX.
                </p>

            </a>

            <a href="lihat_file.php">

                <i class="fa-solid fa-folder-open"></i>

                <h4>
                    Lihat File
                </h4>

                <p>
                    Kelola semua file
                    hasil generate.
                </p>

            </a>

        </div>

    </div>

    <div class="table-container">

        <div class="table-header">

            <h2>
                Data Konsumen Terbaru
            </h2>

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                type="text"
                id="searchInput"
                onkeyup="searchTable()"
                placeholder="Cari konsumen...">

            </div>

        </div>

        <table id="dataTable">

            <tr>

                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Status</th>

            </tr>

            <?php

            $no = 1;

            while(
                $row =
                mysqli_fetch_assoc($result)
            ){

            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>

                <td>
                    <?php echo $row['nama']; ?>
                </td>

                <td>
                    <?php echo $row['nik']; ?>
                </td>

                <td>
                    <?php echo $row['alamat']; ?>
                </td>

                <td>

                    <span class="badge">
                        Aktif
                    </span>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>