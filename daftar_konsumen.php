<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {

    die(
        "Koneksi gagal: " .
        mysqli_connect_error()
    );

}

/* =========================
   AMBIL PLACEHOLDER DINAMIS
========================= */

$dynamic_fields = [];

$get_dynamic = mysqli_query(
    $conn,
    "SELECT *
    FROM placeholder_fields
    ORDER BY id ASC"
);

while($df = mysqli_fetch_assoc($get_dynamic)){

    $dynamic_fields[] = $df;

}

/* =========================
   SEARCH
========================= */

$keyword =
isset($_GET['search'])
? trim($_GET['search'])
: "";

if($keyword != ""){

    $sql = "
    SELECT *
    FROM penduduk
    WHERE nama LIKE '%$keyword%'
    ORDER BY id DESC
    ";

}else{

    $sql = "
    SELECT *
    FROM penduduk
    ORDER BY id DESC
    ";

}

$result = mysqli_query($conn, $sql);

if(!$result){

    die(
        "Query gagal: " .
        mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Daftar Konsumen
</title>

<link
rel="stylesheet"
href="theme.css">

<style>

:root{
    --bg-body:#0f172a;
    --bg-card:#1e293b;
    --bg-table-header:#334155;
    --text-main:#f8fafc;
    --text-muted:#94a3b8;
    --border-color:#334155;
    --accent-blue:#3b82f6;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:var(--bg-body);
    color:var(--text-main);
    padding:30px 20px;
}

.container{
    max-width:1700px;
    margin:auto;
}

.header-wrapper{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    gap:20px;
    flex-wrap:wrap;
}

.title-area h2{
    font-size:30px;
    font-weight:800;
}

.title-area p{
    color:var(--text-muted);
    margin-top:5px;
}

.btn{
    padding:12px 20px;
    border-radius:14px;
    text-decoration:none;
    font-size:14px;
    font-weight:700;
    display:inline-flex;
    align-items:center;
    gap:8px;
    border:none;
    cursor:pointer;
}

.btn-add{
    background:#2563eb;
    color:white;
}

.btn-dashboard{
    background:#334155;
    color:white;
}

.search-card{
    background:var(--bg-card);
    padding:20px;
    border-radius:22px;
    margin-bottom:20px;
}

.search-form{
    display:flex;
    gap:10px;
}

.search-input{
    flex:1;
    background:#0f172a;
    border:1px solid #334155;
    padding:14px;
    border-radius:14px;
    color:white;
}

.table-card{
    background:var(--bg-card);
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.05);
}

.table-wrapper{
    overflow:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1800px;
}

th{
    background:#334155;
    padding:18px;
    font-size:12px;
    text-transform:uppercase;
    color:#cbd5e1;
    text-align:left;
}

td{
    padding:16px;
    border-bottom:1px solid rgba(255,255,255,0.05);
    font-size:13px;
    vertical-align:top;
}

tr:hover{
    background:rgba(255,255,255,0.02);
}

.small{
    display:block;
    margin-top:5px;
    font-size:11px;
    color:#94a3b8;
}

.badge{
    padding:6px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
}

.badge-kawin{
    background:rgba(34,197,94,0.2);
    color:#4ade80;
}

.badge-belum{
    background:rgba(234,179,8,0.2);
    color:#facc15;
}

.badge-cerai{
    background:rgba(239,68,68,0.2);
    color:#f87171;
}

.action-group{
    display:flex;
    flex-direction:column;
    gap:8px;
}

.action-btn{
    text-decoration:none;
    padding:8px 12px;
    border-radius:10px;
    text-align:center;
    font-size:12px;
    font-weight:700;
}

.edit{
    background:#2563eb;
    color:white;
}

.delete{
    background:#dc2626;
    color:white;
}

.dynamic-title{
    color:#60a5fa;
    font-weight:700;
}

</style>

</head>

<body>

<div class="container">

<div class="header-wrapper">

<div class="title-area">

<h2>
Daftar Konsumen
</h2>

<p>
Semua data konsumen & placeholder dinamis
</p>

</div>

<div style="display:flex; gap:10px;">

<a
href="tampil.php"
class="btn btn-dashboard">

← Dashboard

</a>

<a
href="tambah_penduduk.php"
class="btn btn-add">

+ Tambah Konsumen

</a>

</div>

</div>

<div class="search-card">

<form method="GET" class="search-form">

<input
type="text"
name="search"
class="search-input"
placeholder="Cari nama konsumen..."
value="<?php echo htmlspecialchars($keyword); ?>">

<button
type="submit"
class="btn btn-add">

Cari

</button>

<?php if($keyword != ""){ ?>

<a
href="daftar_konsumen.php"
class="btn btn-dashboard">

Reset

</a>

<?php } ?>

</form>

</div>

<div class="table-card">

<div class="table-wrapper">

<table>

<thead>

<tr>

<th>Nama</th>
<th>NIK</th>
<th>TTL</th>
<th>Gender</th>
<th>Alamat</th>
<th>Pekerjaan</th>
<th>Status</th>
<th>Pasangan</th>
<th>Perumahan</th>

<?php
foreach($dynamic_fields as $df){
?>

<th class="dynamic-title">

<?php
echo $df['label_form'];
?>

</th>

<?php } ?>

<th>Opsi</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$status =
strtolower(
$row['status_perkawinan']
);

$badge =
$status == "kawin"
? "badge-kawin"
: (
$status == "cerai"
? "badge-cerai"
: "badge-belum"
);

?>

<tr>

<td>

<strong>
<?php echo $row['nama']; ?>
</strong>

</td>

<td>
<?php echo $row['nik']; ?>
</td>

<td>

<?php echo $row['tempat_lahir']; ?>

<span class="small">
<?php echo $row['tanggal_lahir']; ?>
</span>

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

<span class="badge <?php echo $badge; ?>">

<?php
echo $row['status_perkawinan'];
?>

</span>

</td>

<td>
<?php echo $row['nama_pasangan'] ?: '-'; ?>
</td>

<td>

<?php
echo $row['nama_perumahan'] ?: '-';
?>

<span class="small">

<?php
echo $row['nomor_rumah'];
?>

</span>

</td>

<?php
foreach($dynamic_fields as $df){

$field_name =
$df['nama_placeholder'];

?>

<td>

<?php
echo !empty($row[$field_name])
? nl2br($row[$field_name])
: '-';
?>

</td>

<?php } ?>

<td>

<div class="action-group">

<a
href="edit_penduduk.php?id=<?php echo $row['id']; ?>"
class="action-btn edit">

Edit

</a>

<a
href="hapus_penduduk.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Yakin hapus data?')"
class="action-btn delete">

Hapus

</a>

</div>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td
colspan="50"
style="
text-align:center;
padding:50px;
color:#94a3b8;
">

Data tidak ditemukan

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="theme.js"></script>

</body>
</html>