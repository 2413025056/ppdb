<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM siswa");
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Siswa</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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

.form-card{
    background:rgba(255,255,255,.92);
    border-radius:25px;
    padding:35px;
    box-shadow:0 15px 40px rgba(0,0,0,.2);
}

.page-title{
    color:white;
    font-weight:700;
}

.form-control,
.form-select{
    border-radius:12px;
    border:1px solid #d1d5db;
}

.form-control:focus,
.form-select:focus{
    border-color:#6c4881;
    box-shadow:0 0 0 .2rem rgba(108,72,129,.25);
}

.btn-update{

    background:linear-gradient(
    135deg,
    #6c4881,
    #353355
    );

    border:none;

    color:white;

    border-radius:12px;

    padding:12px;

    font-weight:bold;

    transition:.3s;
}

.btn-update:hover{
    transform:translateY(-2px);
    color:white;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="text-center mb-4">

<h1 class="page-title">
<i class="bi bi-people-fill"></i>
Data Siswa PPDB
</h1>

<p class="text-light">
Daftar seluruh calon peserta didik
</p>

</div>

<div class="row mb-4">

<div class="col-md-4">

<div class="card stat-card shadow"
style="background:linear-gradient(135deg,#3b82f6,#2563eb)">

<div class="card-body text-center">

<h2><?= $total ?></h2>

<p class="mb-0">
Total Siswa
</p>

</div>

</div>

</div>

</div>

<div class="glass-card">

<div class="d-flex justify-content-between mb-4">

<a href="tambah.php"
class="btn btn-success">

<i class="bi bi-person-plus-fill"></i>
Tambah Siswa

</a>

<a href="dashboard.php"
class="btn btn-light">

<i class="bi bi-arrow-left"></i>
Kembali

</a>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>
<th>No</th>
<th>Nama</th>
<th>NISN</th>
<th>Asal Sekolah</th>
<th>Jurusan</th>
<th>Nilai</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no=1;
mysqli_data_seek($data,0);
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td>
<b><?= $d['nama'] ?></b>
</td>

<td><?= $d['nisn'] ?></td>

<td><?= $d['asal_sekolah'] ?></td>

<td>

<?php
if($d['jurusan']=="TKJ"){
    echo '<span class="badge bg-primary">TKJ</span>';
}
elseif($d['jurusan']=="TKR"){
    echo '<span class="badge bg-success">TKR</span>';
}
else{
    echo '<span class="badge bg-warning text-dark">'.$d['jurusan'].'</span>';
}
?>

</td>

<td>

<span class="badge bg-dark">
<?= $d['nilai'] ?>
</span>

</td>

<td>

<a href="edit.php?id=<?= $d['id'] ?>"
class="btn btn-warning btn-sm btn-action">

<i class="bi bi-pencil-square"></i>

</a>

<a href="hapus.php?id=<?= $d['id'] ?>"
class="btn btn-danger btn-sm btn-action">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>