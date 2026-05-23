<?php

$conn = mysqli_connect("localhost","root","","projek1");

if (!$conn) {
    die("Koneksi gagal: ".mysqli_connect_error());
}

/* =========================
   TOTAL DATA
========================= */

$total_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total FROM penduduk"
);

$total_row = mysqli_fetch_assoc($total_result);

$total_konsumen = $total_row['total'];

/* =========================
   DATA PENDUDUK
========================= */

$sql = "SELECT * FROM penduduk ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: ".mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Daftar Penduduk</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter', sans-serif;
}

body{
    background:#eef2f7;
    color:#1e293b;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    width:240px;
    height:100vh;
    background:#0f172a;
    position:fixed;
    left:0;
    top:0;
    color:white;
    padding-top:20px;
    overflow-y:auto;
}

.sidebar h2{
    text-align:center;
    margin-bottom:35px;
    font-size:24px;
    font-weight:700;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    color:white;
    text-decoration:none;
    padding:14px 24px;
    transition:0.3s;
    font-size:14px;
    border-left:4px solid transparent;
}

.sidebar a:hover{
    background:#1e293b;
    border-left:4px solid #2563eb;
}

/* =========================
   NAVBAR
========================= */

.navbar{
    margin-left:240px;
    height:75px;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    border-bottom:1px solid #e5e7eb;
}

.navbar .title{
    font-size:24px;
    color:#0f172a;
    font-weight:700;
}

.navbar .info{
    font-size:14px;
    color:#64748b;
    font-weight:500;
}

/* =========================
   MAIN
========================= */

.main{
    margin-left:240px;
    padding:30px;
}

/* =========================
   HEADER BOX
========================= */

.header-box{
    background:white;
    padding:28px;
    border-radius:18px;
    margin-bottom:28px;
    box-shadow:0 10px 25px rgba(15,23,42,0.06);
    border:1px solid #e2e8f0;
}

.header-box h2{
    font-size:28px;
    color:#0f172a;
    margin-bottom:8px;
}

.header-box p{
    color:#64748b;
    font-size:14px;
    line-height:1.8;
}

/* =========================
   CARD
========================= */

.card-container{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));
    gap:22px;
    margin-bottom:30px;
}

.card{
    padding:25px;
    border-radius:18px;
    color:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.card h3{
    font-size:15px;
    margin-bottom:14px;
    font-weight:500;
    opacity:0.9;
}

.card strong{
    font-size:36px;
    font-weight:700;
}

.blue{
    background:
    linear-gradient(135deg,#2563eb,#1d4ed8);
}

/* =========================
   ACTION BUTTON
========================= */

.quick-action{
    background:white;
    padding:28px;
    border-radius:18px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(15,23,42,0.06);
    border:1px solid #e2e8f0;
}

.quick-action h2{
    margin-bottom:20px;
    color:#0f172a;
    font-size:22px;
}

.action-buttons{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
}

.action-buttons a{
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:13px 20px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
}

.action-buttons a:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

/* =========================
   TABLE
========================= */

.table-container{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(15,23,42,0.06);
    border:1px solid #e2e8f0;
}

.table-header{
    padding:22px 25px;
    border-bottom:1px solid #e5e7eb;
}

.table-header h2{
    color:#0f172a;
    font-size:22px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f8fafc;
    padding:16px;
    text-align:left;
    font-size:13px;
    color:#475569;
    font-weight:700;
    text-transform:uppercase;
}

td{
    padding:16px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
    color:#334155;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f8fbff;
}

/* =========================
   BUTTON
========================= */

.button{
    padding:10px 14px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    display:inline-block;
    font-size:12px;
    font-weight:600;
    transition:0.3s;
    margin-bottom:5px;
}

.button:hover{
    transform:translateY(-2px);
}

.edit{
    background:#2563eb;
}

.delete{
    background:#ef4444;
}

.generate{
    background:#10b981;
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
        padding:20px;
        flex-direction:column;
        gap:10px;
        height:auto;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    table{
        display:block;
        overflow-x:auto;
    }

    .action-buttons{
        flex-direction:column;
    }

    .action-buttons a{
        width:100%;
        text-align:center;
    }

}

</style>

<!-- JAM -->

<script>

function showTimeWIB(){

    const now = new Date();

    const utc =
    now.getTime() +
    (now.getTimezoneOffset() * 60000);

    const wibTime =
    new Date(utc + (7 * 60 * 60 * 1000));

    const h =
    String(wibTime.getHours()).padStart(2,'0');

    const m =
    String(wibTime.getMinutes()).padStart(2,'0');

    const s =
    String(wibTime.getSeconds()).padStart(2,'0');

    document.getElementById('current-time')
    .textContent =
    h + ':' + m + ':' + s;

    setTimeout(showTimeWIB,1000);

}

window.onload = showTimeWIB;

</script>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>Penduduk</h2>

    <a href="tampil.php">
        🏠 Dashboard
    </a>

    <a href="tambah_penduduk.php">
        ➕ Input Data Konsumen
    </a>

    <a href="index.php">
        📋 Daftar Konsumen
    </a>

    <a href="upload_template.php">
        📤 Upload Template
    </a>

    <a href="generate_berkas.php">
        📄 Generate Berkas
    </a>

    <a href="lihat_file.php">
        📁 Lihat File
    </a>

</div>

<!-- NAVBAR -->

<div class="navbar">

    <div class="title">
        Daftar Konsumen
    </div>

    <div class="info">
        <span id="current-time"></span>
        |
        Lubuklinggau (WIB)
    </div>

</div>

<!-- MAIN -->

<div class="main">

    <!-- HEADER -->

    <div class="header-box">

        <h2>Data Penduduk</h2>

        <p>
            Kelola data konsumen,
            edit data,
            hapus data,
            dan generate berkas otomatis.
        </p>

    </div>

    <!-- CARD -->

    <div class="card-container">

        <div class="card blue">

            <h3>Total Konsumen</h3>

            <strong>
                <?php echo $total_konsumen; ?>
            </strong>

        </div>

    </div>

    <!-- ACTION -->

    <div class="quick-action">

        <h2>Quick Action</h2>

        <div class="action-buttons">

            <a href="tambah_penduduk.php">
                + Tambah Konsumen
            </a>

            <a href="upload_template.php">
                + Upload Template
            </a>

            <a href="generate_berkas.php">
                + Generate Berkas
            </a>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <div class="table-header">

            <h2>Daftar Konsumen</h2>

        </div>

        <table>

            <tr>

                <th>Nama</th>
                <th>NIK</th>
                <th>TTL</th>
                <th>JK</th>
                <th>Alamat</th>
                <th>Pekerjaan</th>
                <th>Status</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>

            </tr>

            <?php

            if(mysqli_num_rows($result) > 0){

                while($row = mysqli_fetch_assoc($result)){

            ?>

            <tr>

                <td>
                    <?php echo $row['nama']; ?>
                </td>

                <td>
                    <?php echo $row['nik']; ?>
                </td>

                <td>

                    <?php
                    echo $row['tempat_lahir']
                    . ", " .
                    $row['tanggal_lahir'];
                    ?>

                </td>

                <td>
                    <?php echo $row['jenis_kelamin']; ?>
                </td>

                <td>
                    <?php echo $row['alamat']; ?>
                </td>

                <td>
                    <?php echo $row['pekerjaan']; ?>
                </td>

                <td>
                    <?php echo $row['status_perkawinan']; ?>
                </td>

                <td>
                    <?php echo $row['email'] ?? '-'; ?>
                </td>

                <td>
                    <?php echo $row['telp'] ?? '-'; ?>
                </td>

                <td>

                    <a href="edit_penduduk.php?id=<?php echo $row['id']; ?>"
                    class="button edit">

                        Edit

                    </a>

                    <a href="hapus_penduduk.php?id=<?php echo $row['id']; ?>"
                    onclick="return confirm('Yakin ingin hapus?')"
                    class="button delete">

                        Hapus

                    </a>

                    <a href="generate.php?id=<?php echo $row['id']; ?>"
                    class="button generate">

                        Generate

                    </a>

                </td>

            </tr>

            <?php

                }

            } else {

                echo "
                <tr>
                    <td colspan='10'>
                        Tidak ada data
                    </td>
                </tr>
                ";

            }

            mysqli_close($conn);

            ?>

        </table>

    </div>

</div>

</body>
</html>