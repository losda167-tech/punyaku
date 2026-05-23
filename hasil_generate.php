<?php

require 'config/koneksi.php';

/* =========================
   HELPERS
========================= */

require 'helpers/hapus_folder.php';

require 'helpers/folder_size.php';

/* =========================
   ACTIONS
========================= */

require 'actions/auto_create_table.php';

require 'actions/auto_scan_folder.php';

require 'actions/auto_delete_expired.php';

require 'actions/delete_generate.php';

require 'actions/get_data.php';

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Hasil Generate</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<link
rel="stylesheet"
href="theme.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:#06121f;
    color:#ffffff;
    transition:0.3s;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:#081522;
    padding:25px 18px;
    overflow-y:auto;
    border-right:1px solid rgba(255,255,255,0.05);
}

.logo{
    text-align:center;
    margin-bottom:35px;
}

.logo h2{
    font-size:28px;
    font-weight:800;
}

.logo span{
    color:#60a5fa;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 18px;
    margin-bottom:12px;
    text-decoration:none;
    color:#e2e8f0;
    border-radius:16px;
    background:#0f1f32;
    transition:0.2s;
}

.sidebar a:hover,
.sidebar .active{
    background:#16395f;
}

/* =========================
   NAVBAR
========================= */

.navbar{
    margin-left:250px;
    height:75px;
    background:#081522;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
    border-bottom:1px solid rgba(255,255,255,0.05);
}

.title{
    font-size:28px;
    font-weight:800;
}

.theme-btn{
    border:none;
    padding:11px 18px;
    border-radius:14px;
    cursor:pointer;
    font-weight:700;
    background:white;
}

/* =========================
   MAIN
========================= */

.main{
    margin-left:250px;
    padding:30px;
}

/* =========================
   CARD
========================= */

.card-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:rgba(255,255,255,0.04);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,0.05);
    padding:24px;
    border-radius:24px;
    transition:0.2s;
}

.card:hover{
    transform:translateY(-3px);
}

.card h3{
    font-size:14px;
    margin-bottom:10px;
    color:#94a3b8;
}

.card strong{
    font-size:34px;
}

/* =========================
   FILTER
========================= */

.filter-box{
    background:#081522;
    border-radius:24px;
    padding:24px;
    margin-bottom:25px;
    border:1px solid rgba(255,255,255,0.05);
}

.filter-form{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.filter-form input,
.filter-form select{
    flex:1;
    min-width:220px;
    padding:14px;
    border:none;
    outline:none;
    border-radius:14px;
    background:#0f1f32;
    color:white;
}

.filter-form button{
    padding:14px 24px;
    border:none;
    border-radius:14px;
    background:#2563eb;
    color:white;
    cursor:pointer;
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

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0b1727;
    padding:18px;
    text-align:left;
    color:#94a3b8;
    font-size:13px;
}

td{
    padding:18px;
    border-bottom:1px solid rgba(255,255,255,0.05);
    font-size:14px;
}

tr:hover{
    background:#102133;
}

.status{
    width:12px;
    height:12px;
    border-radius:50%;
    display:inline-block;
    margin-right:10px;
}

.active-status{
    background:#22c55e;
}

.expired-status{
    background:#ef4444;
}

.badge{
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.badge-active{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.badge-expired{
    background:rgba(239,68,68,0.15);
    color:#f87171;
}

.delete-btn{
    padding:10px 14px;
    border:none;
    border-radius:12px;
    background:#dc2626;
    color:white;
    cursor:pointer;
    transition:0.2s;
}

.delete-btn:hover{
    opacity:0.9;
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
body.light-mode .filter-box,
body.light-mode .table-container{
    background:#ffffff;
    border:1px solid #dbeafe;
}

body.light-mode .sidebar a{
    background:#f8fafc;
    color:#0f172a;
}

body.light-mode .sidebar a:hover,
body.light-mode .sidebar .active{
    background:#dbeafe;
}

body.light-mode .card{
    background:rgba(255,255,255,0.7);
    border:1px solid #dbeafe;
    color:#0f172a;
}

body.light-mode .card h3{
    color:#475569;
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

body.light-mode input,
body.light-mode select{
    background:#ffffff;
    color:#0f172a;
    border:1px solid #cbd5e1;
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
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    table{
        display:block;
        overflow-x:auto;
    }

}

</style>

</head>

<body>

<?php require 'partials/sidebar.php'; ?>

<?php require 'partials/navbar.php'; ?>

<div class="main">

    <?php require 'partials/cards.php'; ?>

    <?php require 'partials/filter.php'; ?>

    <?php require 'partials/table.php'; ?>

</div>

<script src="theme.js"></script>

</body>
</html>