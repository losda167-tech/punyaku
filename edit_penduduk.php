<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "projek1"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

require_once 'config/placeholder_helper.php';

/* =========================
   AMBIL ID
========================= */

$id = isset($_GET['id'])
? intval($_GET['id'])
: 0;

if($id <= 0){
    die("ID tidak valid");
}

/* =========================
   QUERY DATA
========================= */

$sql = "SELECT * FROM penduduk WHERE id='$id'";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query gagal: ".mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Data tidak ditemukan");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Penduduk</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#0b1120;
    padding:40px 20px;
    color:#e2e8f0;
    transition:0.3s;
}

.container{
    max-width:950px;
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
    font-weight:700;
    background:#ffffff;
    color:#0b1120;
    transition:0.3s;
    box-shadow:0 5px 20px rgba(0,0,0,0.25);
    overflow:hidden;
}

.theme-toggle::before,
.btn::before{
    content:"";
    position:absolute;
    top:0;
    left:-120%;
    width:70%;
    height:100%;
    background:rgba(255,255,255,0.35);
    transform:skewX(-25deg);
    transition:0.7s;
}

.theme-toggle:hover::before,
.btn:hover::before{
    left:130%;
}

.theme-toggle:hover{
    transform:translateY(-3px);
    box-shadow:0 0 20px rgba(255,255,255,0.4);
}

/* =========================
   CARD
========================= */

.card{
    background:#111827;
    padding:35px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    border:1px solid #1e293b;
    margin-top:70px;
}

/* =========================
   TITLE
========================= */

h2{
    margin-bottom:10px;
    color:#f8fafc;
    font-size:30px;
}

.desc{
    color:#94a3b8;
    margin-bottom:30px;
    font-size:14px;
    line-height:1.6;
}

.section-title{
    margin-top:35px;
    margin-bottom:20px;
    font-size:18px;
    font-weight:bold;
    color:#60a5fa;
    border-bottom:1px solid #334155;
    padding-bottom:10px;
}

.grid-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    font-size:14px;
    color:#cbd5e1;
}

input,
select,
textarea{
    width:100%;
    padding:13px 14px;
    border:1px solid #334155;
    border-radius:12px;
    font-size:14px;
    outline:none;
    transition:0.3s;
    background:#0f172a;
    color:#f8fafc;
}

input::placeholder,
textarea::placeholder{
    color:#64748b;
}

input:focus,
select:focus,
textarea:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,0.15);
}

textarea{
    resize:vertical;
    min-height:100px;
}

/* =========================
   BUTTON
========================= */

.button-group{
    margin-top:35px;
    display:flex;
    gap:14px;
}

.btn{
    flex:1;
    padding:15px;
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

.btn:hover{
    transform:translateY(-4px);
}

.btn:active{
    transform:scale(0.98);
}

.btn-update{
    background:linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );
    color:white;
    box-shadow:0 8px 20px rgba(37,99,235,0.25);
}

.btn-update:hover{
    box-shadow:0 0 25px rgba(37,99,235,0.55);
}

.btn-back{
    background:#1e293b;
    color:#f8fafc;
    border:1px solid #334155;
}

.btn-back:hover{
    background:#334155;
    box-shadow:0 0 20px rgba(255,255,255,0.15);
}

/* =========================
   LIGHT MODE
========================= */

body.light-mode{
    background:#f1f5f9;
    color:#0f172a;
}

body.light-mode .card{
    background:#ffffff;
    border:1px solid #dbeafe;
}

body.light-mode h2{
    color:#0f172a;
}

body.light-mode .desc{
    color:#64748b;
}

body.light-mode .section-title{
    color:#2563eb;
    border-color:#dbeafe;
}

body.light-mode label{
    color:#334155;
}

body.light-mode input,
body.light-mode select,
body.light-mode textarea{
    background:#ffffff;
    color:#0f172a;
    border:1px solid #cbd5e1;
}

body.light-mode .btn-back{
    background:#e2e8f0;
    color:#0f172a;
    border:1px solid #cbd5e1;
}

body.light-mode .btn-back:hover{
    background:#cbd5e1;
}

@media(max-width:768px){

    body{
        padding:20px 12px;
    }

    .grid-2{
        grid-template-columns:1fr;
    }

    .card{
        padding:24px;
        margin-top:20px;
    }

    .button-group{
        flex-direction:column;
    }

    .theme-toggle{
        position:relative;
        width:100%;
        margin-bottom:18px;
    }

    h2{
        font-size:24px;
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

        <h2>Edit Penduduk</h2>

        <div class="desc">
            Silakan ubah data konsumen dengan lengkap.
        </div>

        <form method="post" action="update_penduduk.php">

            <input
            type="hidden"
            name="id"
            value="<?php echo $row['id']; ?>">

            <div class="section-title">
                Data Utama
            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo $row['nama'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik" value="<?php echo $row['nik'] ?? ''; ?>" required>
                </div>

            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo $row['email'] ?? ''; ?>">
                </div>

                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="telp" value="<?php echo $row['telp'] ?? ''; ?>">
                </div>

            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="<?php echo $row['tempat_lahir'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?php echo $row['tanggal_lahir'] ?? ''; ?>" required>
                </div>

            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Jenis Kelamin</label>

                    <select name="jenis_kelamin" required>

                        <option value="Laki-laki" <?php if(($row['jenis_kelamin'] ?? '')=="Laki-laki"){ echo "selected"; } ?>>
                            Laki-laki
                        </option>

                        <option value="Perempuan" <?php if(($row['jenis_kelamin'] ?? '')=="Perempuan"){ echo "selected"; } ?>>
                            Perempuan
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Status Perkawinan</label>

                    <select name="status_perkawinan" id="status_perkawinan" required>

                        <option value="Belum Kawin" <?php if(($row['status_perkawinan'] ?? '')=="Belum Kawin"){ echo "selected"; } ?>>
                            Belum Kawin
                        </option>

                        <option value="Kawin" <?php if(($row['status_perkawinan'] ?? '')=="Kawin"){ echo "selected"; } ?>>
                            Kawin
                        </option>

                        <option value="Cerai" <?php if(($row['status_perkawinan'] ?? '')=="Cerai"){ echo "selected"; } ?>>
                            Cerai
                        </option>

                    </select>

                </div>

            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required><?php echo $row['alamat'] ?? ''; ?></textarea>
            </div>

            <div class="form-group">
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" value="<?php echo $row['pekerjaan'] ?? ''; ?>" required>
            </div>

            <!-- DYNAMIC UTAMA -->
            <?php renderPlaceholderByBagian($conn, 'utama', $row); ?>

            <div id="dataPasangan">

                <div class="section-title">
                    Data Pasangan
                </div>

                <div class="grid-2">

                    <div class="form-group">
                        <label>Nama Pasangan</label>
                        <input type="text" name="nama_pasangan" value="<?php echo $row['nama_pasangan'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>NIK Pasangan</label>
                        <input type="text" name="nik_pasangan" value="<?php echo $row['nik_pasangan'] ?? ''; ?>">
                    </div>

                </div>

                <div class="grid-2">

                    <div class="form-group">
                        <label>Tempat Lahir Pasangan</label>
                        <input type="text" name="tempat_lahir_pasangan" value="<?php echo $row['tempat_lahir_pasangan'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir Pasangan</label>
                        <input type="date" name="tanggal_lahir_pasangan" value="<?php echo $row['tanggal_lahir_pasangan'] ?? ''; ?>">
                    </div>

                </div>

                <div class="form-group">
                    <label>Alamat Pasangan</label>
                    <textarea name="alamat_pasangan"><?php echo $row['alamat_pasangan'] ?? ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Pekerjaan Pasangan</label>
                    <input type="text" name="pekerjaan_pasangan" value="<?php echo $row['pekerjaan_pasangan'] ?? ''; ?>">
                </div>

                <!-- DYNAMIC PASANGAN -->
                <?php renderPlaceholderByBagian($conn, 'pasangan', $row); ?>

            </div>

            <div class="section-title">
                Data Perumahan
            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Nama Perumahan</label>
                    <input type="text" name="nama_perumahan" value="<?php echo $row['nama_perumahan'] ?? ''; ?>">
                </div>

                <div class="form-group">
                    <label>Nomor Rumah</label>
                    <input type="text" name="nomor_rumah" value="<?php echo $row['nomor_rumah'] ?? ''; ?>">
                </div>

            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Luas Tanah & Lantai</label>
                    <input type="text" name="luas_tanah_lantai" value="<?php echo $row['luas_tanah_lantai'] ?? ''; ?>">
                </div>

                <div class="form-group">
                    <label>Kota / Kabupaten / Provinsi</label>
                    <input type="text" name="kota_kabupaten_provinsi" value="<?php echo $row['kota_kabupaten_provinsi'] ?? ''; ?>">
                </div>

            </div>

            <div class="form-group">
                <label>Alamat Perumahan</label>
                <textarea name="alamat_perumahan"><?php echo $row['alamat_perumahan'] ?? ''; ?></textarea>
            </div>

            <!-- DYNAMIC PERUMAHAN -->
            <?php renderPlaceholderByBagian($conn, 'perumahan', $row); ?>

            <div class="button-group">

                <button type="submit" class="btn btn-update">
                    Update Data
                </button>

                <a href="daftar_konsumen.php" class="btn btn-back">
                    ← Kembali
                </a>

            </div>

        </form>

    </div>

</div>

<script>

const statusPerkawinan =
document.getElementById("status_perkawinan");

const dataPasangan =
document.getElementById("dataPasangan");

function togglePasangan(){

    if(statusPerkawinan.value === "Kawin"){

        dataPasangan.style.display = "block";

    }else{

        dataPasangan.style.display = "none";

    }

}

togglePasangan();

statusPerkawinan.addEventListener(
    "change",
    togglePasangan
);

/* =========================
   DARK / LIGHT MODE
========================= */

const toggleTheme =
document.getElementById("toggleTheme");

if(localStorage.getItem("theme") === "light"){

    document.body.classList.add("light-mode");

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

});

</script>

</body>
</html>