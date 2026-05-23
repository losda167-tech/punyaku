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

/* =========================
   AUTO CREATE TABLE
========================= */

mysqli_query($conn, "
CREATE TABLE IF NOT EXISTS hasil_generate (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_konsumen VARCHAR(255),
    bank VARCHAR(255),
    folder VARCHAR(255),
    created_at DATETIME,
    expired_at DATETIME
)
");

/* =========================
   AMBIL DATA PENDUDUK
========================= */

$data = mysqli_query($conn, "
SELECT * FROM penduduk
ORDER BY id DESC
");

$total_data = mysqli_num_rows($data);

/* =========================
   AMBIL DATA BANK
========================= */

$bank_query = mysqli_query(
    $conn,
    "SELECT DISTINCT kategori
     FROM template
     WHERE kategori IS NOT NULL
     AND kategori != ''
     ORDER BY kategori ASC"
);

/* =========================
   TOTAL GENERATE
========================= */

$total_generate_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
     FROM hasil_generate"
);

$total_generate =
mysqli_fetch_assoc(
    $total_generate_query
)['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Generate Berkas</title>

<link
rel="stylesheet"
href="theme.css">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter', sans-serif;
}

body{
    background:#0b1120;
    color:#e2e8f0;
    transition:0.3s;
    overflow-x:hidden;
}

/* =========================
   CONTAINER
========================= */

.container{
    width:95%;
    max-width:1450px;
    margin:40px auto;
    position:relative;
}

/* =========================
   THEME BUTTON
========================= */

.theme-toggle{
    position:absolute;
    top:-5px;
    right:0;
    padding:12px 18px;
    border:none;
    border-radius:14px;
    cursor:pointer;
    font-weight:700;
    background:#ffffff;
    color:#0b1120;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 5px 20px rgba(0,0,0,0.25);
    z-index:999;
}

.theme-toggle:hover{
    transform:translateY(-2px);
}

/* =========================
   HEADER
========================= */

.header{
    background:#111827;
    padding:35px;
    border-radius:24px;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    margin-bottom:30px;
    border:1px solid #1e293b;
    position:relative;
    overflow:hidden;
}

.header::before{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    background:rgba(37,99,235,0.08);
    border-radius:50%;
    top:-100px;
    right:-100px;
}

.header h1{
    font-size:34px;
    font-weight:700;
    color:#f8fafc;
    margin-bottom:10px;
    position:relative;
}

.header p{
    color:#94a3b8;
    font-size:15px;
    line-height:1.7;
    position:relative;
}

/* =========================
   BACK BUTTON
========================= */

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-top:22px;
    background:#1e293b;
    color:white;
    text-decoration:none;
    padding:13px 22px;
    border-radius:14px;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
    border:1px solid #334155;
    position:relative;
    z-index:2;
}

.back-btn:hover{
    background:#334155;
    transform:translateY(-2px);
}

/* =========================
   STATS CARD
========================= */

.stats-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.stats-card{
    background:rgba(17,24,39,0.9);
    border:1px solid #1e293b;
    border-radius:22px;
    padding:25px;
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.stats-card::before{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    background:rgba(37,99,235,0.08);
    border-radius:50%;
    top:-40px;
    right:-40px;
}

.stats-card:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

.stats-card h3{
    color:#94a3b8;
    font-size:14px;
    margin-bottom:12px;
    position:relative;
}

.stats-card .number{
    font-size:38px;
    font-weight:700;
    color:#ffffff;
    position:relative;
}

.stats-card i{
    position:absolute;
    right:25px;
    top:25px;
    font-size:26px;
    color:#3b82f6;
}

/* =========================
   TABLE CARD
========================= */

.table-card{
    background:#111827;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    border:1px solid #1e293b;
}

/* =========================
   TABLE HEADER
========================= */

.table-header{
    padding:25px 30px;
    border-bottom:1px solid #1e293b;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
}

.table-header h2{
    font-size:24px;
    color:#f8fafc;
    font-weight:700;
}

.search-box{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.search-box input{
    padding:13px 18px;
    border:1px solid #334155;
    border-radius:14px;
    outline:none;
    width:280px;
    background:#0f172a;
    color:#f8fafc;
    font-size:14px;
}

.search-box input:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,0.15);
}

/* =========================
   TABLE
========================= */

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0f172a;
    padding:18px;
    text-align:left;
    font-size:13px;
    color:#94a3b8;
    font-weight:700;
    text-transform:uppercase;
    border-bottom:1px solid #1e293b;
}

td{
    padding:20px 18px;
    font-size:14px;
    border-bottom:1px solid #1e293b;
    vertical-align:top;
    color:#e2e8f0;
}

tr{
    transition:0.2s;
}

tr:hover{
    background:#172033;
}

select{
    padding:10px 12px;
    border-radius:12px;
    border:1px solid #334155;
    width:220px;
    background:#0f172a;
    color:#f8fafc;
    outline:none;
    font-size:13px;
    height:42px;
}

.form-generate{
    display:flex;
    flex-direction:column;
    gap:10px;
    align-items:flex-start;
}

/* =========================
   BUTTON
========================= */

.btn{
    border:none;
    padding:12px 15px;
    border-radius:12px;
    color:white;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    width:220px;
    transition:0.3s;
}

.btn-word{
    background:
    linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );
}

.btn-word:hover{
    transform:translateY(-2px);
    box-shadow:
    0 0 18px rgba(37,99,235,0.35);
}

/* =========================
   EMPTY TEMPLATE
========================= */

.empty-template{
    padding:20px;
    background:#3b1d12;
    color:#fdba74;
    border:1px solid #ea580c;
    border-radius:14px;
    margin:20px;
    font-size:14px;
}

.empty-template a{
    color:#fdba74;
    font-weight:600;
    text-decoration:none;
}

/* =========================
   LIGHT MODE
========================= */

body.light-mode{
    background:#eef2f7 !important;
    color:#1e293b !important;
}

body.light-mode .header,
body.light-mode .table-card,
body.light-mode .stats-card{
    background:#ffffff !important;
    border:1px solid #e2e8f0 !important;
}

body.light-mode .header h1,
body.light-mode .table-header h2,
body.light-mode .stats-card .number{
    color:#0f172a !important;
}

body.light-mode .header p,
body.light-mode .stats-card h3{
    color:#64748b !important;
}

body.light-mode th{
    background:#f8fafc !important;
    color:#475569 !important;
    border-bottom:1px solid #e2e8f0 !important;
}

body.light-mode td{
    color:#1e293b !important;
    border-bottom:1px solid #f1f5f9 !important;
}

body.light-mode tr:hover{
    background:#f8fbff !important;
}

body.light-mode .search-box input,
body.light-mode select{
    background:#ffffff !important;
    color:#0f172a !important;
    border:1px solid #cbd5e1 !important;
}

body.light-mode .back-btn{
    background:#0f172a !important;
    color:white !important;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

    .container{
        width:100%;
        padding:15px;
    }

    .theme-toggle{
        position:relative;
        width:100%;
        margin-bottom:20px;
    }

    .table-header{
        flex-direction:column;
        align-items:flex-start;
    }

    .search-box{
        width:100%;
        flex-direction:column;
    }

    .search-box input{
        width:100%;
    }

    table{
        display:block;
        overflow-x:auto;
    }

    select,
    .btn{
        width:100%;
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

    <div class="header">

        <h1>
            Generate Berkas
        </h1>

        <p>
            Pilih data konsumen dan bank
            untuk generate semua berkas otomatis.
        </p>

        <a href="tampil.php" class="back-btn">
            ← Kembali ke Dashboard
        </a>

    </div>

    <div class="stats-grid">

        <div class="stats-card">

            <i class="fa-solid fa-users"></i>

            <h3>Total Konsumen</h3>

            <div class="number">
                <?php echo $total_data; ?>
            </div>

        </div>

        <div class="stats-card">

            <i class="fa-solid fa-folder-open"></i>

            <h3>Total Hasil Generate</h3>

            <div class="number">
                <?php echo $total_generate; ?>
            </div>

        </div>

    </div>

    <div class="table-card">

        <div class="table-header">

            <h2>
                Daftar Konsumen
            </h2>

            <div class="search-box">

                <input
                type="text"
                id="searchInput"
                placeholder="Cari konsumen...">

            </div>

        </div>

        <?php if(mysqli_num_rows($bank_query) == 0){ ?>

            <div class="empty-template">

                Template bank belum tersedia.

                <br><br>

                <a href="upload_template.php">
                    Upload Template Sekarang
                </a>

            </div>

        <?php } ?>

        <table id="tableKonsumen">

            <tr>

                <th>No</th>
                <th>Nama Konsumen</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Generate Semua Berkas</th>

            </tr>

            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($data)){
            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['nama']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['nik']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['alamat']); ?>
                </td>

                <td>

                    <form
                    class="form-generate"
                    action="generate_zip.php"
                    method="GET">

                        <input
                        type="hidden"
                        name="id"
                        value="<?php echo $row['id']; ?>">

                        <select name="kategori" required>

                            <option value="">
                                Pilih Bank
                            </option>

                            <?php

                            mysqli_data_seek($bank_query, 0);

                            while(
                                $bank =
                                mysqli_fetch_assoc($bank_query)
                            ){

                                $kategori =
                                strtoupper(
                                    trim($bank['kategori'])
                                );

                                echo "
                                <option value='".$kategori."'>
                                    ".$kategori."
                                </option>
                                ";

                            }

                            ?>

                        </select>

                        <button
                        type="submit"
                        class="btn btn-word">

                            Generate Semua Berkas

                        </button>

                    </form>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script>

const searchInput =
document.getElementById(
    "searchInput"
);

searchInput.addEventListener(
    "keyup",
    function(){

        let filter =
        this.value.toLowerCase();

        let rows =
        document.querySelectorAll(
            "#tableKonsumen tr"
        );

        rows.forEach((row,index)=>{

            if(index === 0) return;

            let text =
            row.innerText.toLowerCase();

            row.style.display =
            text.includes(filter)
            ? ""
            : "none";

        });

});

/* =========================
   GLOBAL THEME
========================= */

const toggleBtn =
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

    toggleBtn.innerHTML =
    "🌙 Dark Mode";

}

toggleBtn.onclick = function(){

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

        toggleBtn.innerHTML =
        "🌙 Dark Mode";

    }else{

        localStorage.setItem(
            "theme",
            "dark"
        );

        toggleBtn.innerHTML =
        "☀️ Light Mode";

    }

}

</script>

<script src="theme.js"></script>

</body>
</html>