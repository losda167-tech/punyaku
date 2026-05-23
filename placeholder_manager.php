<?php
require_once 'includes/pm_config.php';
require_once 'includes/pm_add.php';
require_once 'includes/pm_delete.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Kelola Placeholder
</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
/>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:#0b1220;
    color:white;
    padding:30px;
}

.container{
    max-width:1350px;
    margin:auto;
}

.card{
    background:#111827;
    border-radius:32px;
    padding:40px;
    border:1px solid rgba(255,255,255,0.06);
    box-shadow:
    0 15px 40px rgba(0,0,0,0.4);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
    margin-bottom:35px;
}

.header h1{
    font-size:36px;
    font-weight:800;
}

.header p{
    margin-top:10px;
    color:#94a3b8;
    line-height:1.8;
    font-size:14px;
}

.back-btn{
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:15px 24px;
    border-radius:18px;
    font-weight:700;
}

.alert{
    padding:18px 22px;
    border-radius:18px;
    margin-bottom:25px;
    font-weight:700;
}

.success{
    background:rgba(16,185,129,0.15);
    color:#6ee7b7;
}

.deleted{
    background:rgba(239,68,68,0.15);
    color:#fca5a5;
}

.section-title{
    font-size:20px;
    font-weight:800;
    margin-bottom:25px;
}

.form-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(260px,1fr));
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:10px;
}

label{
    font-size:13px;
    font-weight:700;
    color:#cbd5e1;
}

input,
select,
textarea{
    width:100%;
    padding:16px;
    border:none;
    border-radius:18px;
    background:#1e293b;
    color:white;
    font-size:14px;
    outline:none;
}

textarea{
    min-height:110px;
    resize:vertical;
}

input:focus,
select:focus,
textarea:focus{
    outline:2px solid #2563eb;
}

.info-box{
    margin-top:20px;
    padding:18px;
    border-radius:18px;
    background:rgba(37,99,235,0.08);
    border:1px solid rgba(37,99,235,0.2);
    font-size:13px;
    line-height:1.8;
    color:#bfdbfe;
}

.checkbox{
    display:flex;
    align-items:center;
    gap:12px;
    margin-top:20px;
}

.checkbox input{
    width:auto;
}

.submit-btn{
    width:100%;
    border:none;
    margin-top:30px;
    padding:18px;
    border-radius:20px;
    cursor:pointer;
    font-size:15px;
    font-weight:800;
    background:
    linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    color:white;
}

.submit-btn:hover{
    transform:translateY(-2px);
}

.table-wrapper{
    overflow:auto;
    margin-top:45px;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1200px;
}

th{
    background:#1e293b;
    padding:18px;
    text-align:left;
    color:#94a3b8;
    font-size:12px;
    text-transform:uppercase;
}

td{
    padding:18px;
    border-bottom:1px solid rgba(255,255,255,0.05);
    font-size:14px;
}

tr:hover{
    background:rgba(255,255,255,0.02);
}

.code{
    background:#1e293b;
    padding:8px 12px;
    border-radius:12px;
    color:#60a5fa;
    font-size:13px;
    font-weight:700;
}

.badge{
    display:inline-block;
    padding:8px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
}

.required{
    background:rgba(239,68,68,0.15);
    color:#fca5a5;
}

.optional{
    background:rgba(16,185,129,0.15);
    color:#6ee7b7;
}

.delete-btn{
    text-decoration:none;
    background:#dc2626;
    color:white;
    padding:10px 14px;
    border-radius:14px;
    font-size:12px;
    font-weight:700;
}

.delete-btn:hover{
    opacity:0.9;
}

@media(max-width:768px){

    body{
        padding:15px;
    }

    .card{
        padding:25px;
    }

}

.table-title{
    font-weight:700;
    color:white;
}

.description{
    max-width:250px;
    line-height:1.7;
    color:#cbd5e1;
    font-size:13px;
}

.empty-text{
    color:#64748b;
    font-style:italic;
}

.bagian-utama{
    background:rgba(37,99,235,0.2);
    color:#93c5fd;
}

.bagian-pasangan{
    background:rgba(168,85,247,0.2);
    color:#d8b4fe;
}

.bagian-perumahan{
    background:rgba(16,185,129,0.2);
    color:#6ee7b7;
}

.input-type{
    background:rgba(255,255,255,0.08);
    color:#f8fafc;
}

.empty-wrapper{
    text-align:center;
    padding:60px 20px;
}

.empty-icon{
    font-size:50px;
    margin-bottom:15px;
}

.empty-title{
    font-size:22px;
    font-weight:800;
    margin-bottom:10px;
}

.empty-desc{
    color:#94a3b8;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="header">

<div>

<h1>
Dynamic Placeholder Manager
</h1>

<p>
Tambah field baru otomatis ke:
form tambah penduduk,
edit data,
database,
dan generator DOCX.
</p>

</div>

<a
href="tampil.php"
class="back-btn">

← Dashboard

</a>

</div>

<?php if(isset($_GET['success'])){ ?>

<div class="alert success">

✅ Placeholder berhasil ditambahkan

</div>

<?php } ?>

<?php if(isset($_GET['deleted'])){ ?>

<div class="alert deleted">

❌ Placeholder berhasil dihapus

</div>

<?php } ?>

<div class="section-title">
Tambah Placeholder Baru
</div>

<form method="POST">

<div class="form-grid">

<div class="form-group">

<label>
Nama Field Form
</label>

<input
type="text"
name="label_form"
placeholder="Contoh: Penghasilan"
required>

</div>

<div class="form-group">

<label>
Kode Database
</label>

<input
type="text"
name="nama_placeholder"
placeholder="contoh: penghasilan"
required>

</div>

<div class="form-group">

<label>
Placeholder DOCX
</label>

<input
type="text"
name="tag_word"
placeholder='${PENGHASILAN}'
required>

</div>

<div class="form-group">

<label>
Muncul Di Bagian
</label>

<select
name="bagian_form"
required>

<option value="utama">
Data Utama
</option>

<option value="pasangan">
Data Pasangan
</option>

<option value="perumahan">
Data Perumahan
</option>

</select>

</div>

<div class="form-group">

<label>
Jenis Input
</label>

<select
name="type_input"
id="type_input">

<option value="text">
Text
</option>

<option value="textarea">
Textarea
</option>

<option value="number">
Number
</option>

<option value="date">
Date
</option>

<option value="select">
Select
</option>

</select>

</div>

</div>

<div
class="form-group"
id="select_option_group"
style="display:none; margin-top:20px;">

<label>
Pilihan Select
</label>

<textarea
name="select_option"
placeholder="Contoh: Islam,Kristen,Hindu">
</textarea>

</div>

<div
class="form-group"
style="margin-top:20px;">

<label>
Keterangan
</label>

<textarea
name="keterangan"
placeholder="Penjelasan fungsi field ini">
</textarea>

</div>

<div class="checkbox">

<input
type="checkbox"
name="wajib_diisi"
id="wajib_diisi">

<label for="wajib_diisi">

Jadikan wajib diisi

</label>

</div>

<div class="info-box">

<b>Contoh:</b><br><br>

Nama Field :
Penghasilan<br>

Kode Database :
penghasilan<br>

Placeholder DOCX :
${PENGHASILAN}

</div>

<button
type="submit"
name="add_placeholder"
class="submit-btn">

+ Tambah Placeholder

</button>

</form>

<?php require_once 'includes/pm_table.php'; ?>

</div>

</div>

<script>

const typeInput =
document.getElementById(
'type_input'
);

const selectOptionGroup =
document.getElementById(
'select_option_group'
);

typeInput.addEventListener(
'change',
function(){

if(this.value === 'select'){

selectOptionGroup.style.display =
'block';

}else{

selectOptionGroup.style.display =
'none';

}

}
);

</script>

</body>
</html>