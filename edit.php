<?php
include "koneksi.php";

$id=$_GET['id'];

$d=mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM siswa WHERE id=$id")
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data Siswa</title>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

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
<i class="bi bi-pencil-square"></i>
Edit Data Siswa
</h1>

<p class="text-light">
Perbarui informasi siswa
</p>

</div>

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="form-card">

<form method="POST" action="update.php">

<input
type="hidden"
name="id"
value="<?= $d['id'] ?>">

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $d['nama'] ?>"
required>

</div>

<div class="mb-3">

<label>NISN</label>

<input
type="text"
name="nisn"
class="form-control"
value="<?= $d['nisn'] ?>"
required>

</div>

<div class="mb-3">

<label>Asal Sekolah</label>

<input
type="text"
name="asal"
class="form-control"
value="<?= $d['asal_sekolah'] ?>"
required>

</div>

<div class="mb-3">

<label>Jurusan</label>

<select
name="jurusan"
class="form-select">

<option
<?= $d['jurusan']=='TKJ'?'selected':'' ?>>
TKJ
</option>

<option
<?= $d['jurusan']=='TKR'?'selected':'' ?>>
TKR
</option>

<option
<?= $d['jurusan']=='Akuntansi'?'selected':'' ?>>
Akuntansi
</option>

</select>

</div>

<div class="mb-4">

<label>Nilai</label>

<input
type="number"
name="nilai"
class="form-control"
value="<?= $d['nilai'] ?>"
required>

</div>

<button
type="submit"
class="btn btn-update w-100">

<i class="bi bi-save-fill"></i>
Update Data

</button>

</form>

<a href="data.php"
class="btn btn-light w-100 mt-3">

<i class="bi bi-arrow-left"></i>
Kembali

</a>

</div>

</div>

</div>

</div>

</body>
</html>