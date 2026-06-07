<?php
session_start();
if(!isset($_SESSION['login'])) header("Location: login.php");

include "koneksi.php";

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM siswa"));
$tkj = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM siswa WHERE jurusan='TKJ'"));
$tkr = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM siswa WHERE jurusan='TKR'"));
$ak = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM siswa WHERE jurusan='Akuntansi'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard PPDB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
    min-height:100vh;
    font-family:'Segoe UI',sans-serif;

    background:
    radial-gradient(
        rgba(255,255,255,0.06) 2px,
        transparent 2px
    ),
    linear-gradient(
        135deg,
        #c4cad8,
        #6c4881,
        #353355
    );

    background-size:
    28px 28px,
    cover;
}

.header-card{

    background:rgba(255, 255, 255, 0.23);

    border-radius:25px;

    padding:30px;

    color:#353355;

    box-shadow:
    0 15px 40px rgba(0,0,0,.15);
}

.header-card img{
    border-radius:20px;
    border:4px solid white;
}

.stat-card{
    border:none;
    border-radius:20px;
    color:white;
    transition:0.4s;
    overflow:hidden;
}

.stat-card:hover{
    transform:translateY(-8px);
}

.menu-card{
    border:none;
    border-radius:20px;
    transition:0.4s;
    color:white;
}

.menu-card:hover{
    transform:scale(1.05);
}

.menu-icon{
    font-size:50px;
}

.footer{
    color:white;
    text-align:center;
    margin-top:40px;
    opacity:0.8;
}

</style>

</head>
<body>

<div class="container py-5">

<div class="header-card text-center mb-5">

<img src="foto sekolah.png" class="img-fluid mb-3" width="250">

<h1 class="fw-bold">
<i class="bi bi-mortarboard-fill"></i>
PPDB SMKN 1 CANDIPURO
</h1>

<p class="fs-5 mb-0">
Tahun Ajaran 2026 / 2027
</p>

</div>

<div class="row g-4 mb-5">

<div class="col-md-4">
<div class="card stat-card shadow-lg"
style="background:linear-gradient(135deg,#3b82f6,#2563eb);">

<div class="card-body text-center">

<h1>
<i class="bi bi-people-fill"></i>
</h1>

<h2><?= $total['jml']; ?></h2>

<p class="mb-0">
Total Pendaftar
</p>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card stat-card shadow-lg"
style="background:linear-gradient(135deg,#22c55e,#16a34a);">

<div class="card-body text-center">

<h1>
<i class="bi bi-pc-display"></i>
</h1>

<h2><?= $tkj['jml']; ?></h2>

<p class="mb-0">
Jurusan TKJ
</p>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card stat-card shadow-lg"
style="background:linear-gradient(135deg,#f59e0b,#d97706);">

<div class="card-body text-center">

<h1>
<i class="bi bi-calculator-fill"></i>
</h1>

<h2><?= $ak['jml']; ?></h2>

<p class="mb-0">
Akuntansi
</p>

</div>
</div>
</div>

</div>

<div class="row g-4">

<div class="col-md-3">

<div class="card menu-card shadow-lg text-center p-4"
style="background:linear-gradient(135deg,#4f46e5,#7c3aed);">

<div class="menu-icon">
<i class="bi bi-person-plus-fill"></i>
</div>

<h4>Input Data</h4>

<a href="tambah.php"
class="btn btn-light mt-2">
Masuk
</a>

</div>

</div>

<div class="col-md-3">

<div class="card menu-card shadow-lg text-center p-4"
style="background:linear-gradient(135deg,#0891b2,#06b6d4);">

<div class="menu-icon">
<i class="bi bi-table"></i>
</div>

<h4>Data Siswa</h4>

<a href="data.php"
class="btn btn-light mt-2">
Lihat
</a>

</div>

</div>

<div class="col-md-3">

<div class="card menu-card shadow-lg text-center p-4"
style="background:linear-gradient(135deg,#16a34a,#22c55e);">

<div class="menu-icon">
<i class="bi bi-bar-chart-fill"></i>
</div>

<h4>Laporan</h4>

<a href="laporan.php"
class="btn btn-light mt-2">
Cek
</a>

</div>

</div>

<div class="col-md-3">

<div class="card menu-card shadow-lg text-center p-4"
style="background:linear-gradient(135deg,#dc2626,#ef4444);">

<div class="menu-icon">
<i class="bi bi-box-arrow-right"></i>
</div>

<h4>Logout</h4>

<a href="logout.php"
class="btn btn-light mt-2">
Keluar
</a>

</div>

</div>

</div>

<div class="footer">

<hr class="border-light">

<p>
© 2026 Sistem PPDB SMKN 1 Candipuro
</p>

</div>

</div>

</body>
</html>