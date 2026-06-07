<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO siswa
    (nama, nisn, asal_sekolah, jurusan, nilai)
    VALUES (
        '$_POST[nama]',
        '$_POST[nisn]',
        '$_POST[asal]',
        '$_POST[jurusan]',
        '$_POST[nilai]'
    )");

    echo "
    <script>
    alert('Data berhasil disimpan');
    window.location='data.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Siswa</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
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
    min-height:100vh;
    background:linear-gradient(
    135deg,
    #c4cad8,
    #6c4881,
    #353355
    );
    font-family:'Segoe UI',sans-serif;
}

.form-card{
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(15px);
    border-radius:25px;
    padding:35px;
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    color:white;
}

.form-control,
.form-select{
    border-radius:12px;
}

.page-title{
    color:white;
    font-weight:bold;
}

.btn-save{
    background:linear-gradient(
    135deg,
    #22c55e,
    #16a34a
    );
    color:white;
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:bold;
}

.btn-save:hover{
    color:white;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="text-center mb-4">

<h1 class="page-title">
<i class="bi bi-person-plus-fill"></i>
Input Data Siswa
</h1>

<p class="text-light">
Tambah calon peserta didik baru
</p>

</div>

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="form-card">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Nama Lengkap
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-person-fill"></i>
</span>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">
NISN
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-card-text"></i>
</span>

<input
type="text"
name="nisn"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">
Asal Sekolah
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-building"></i>
</span>

<input
type="text"
name="asal"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">
Pilih Jurusan
</label>

<select
name="jurusan"
class="form-select">

<option value="TKJ">TKJ</option>
<option value="TKR">TKR</option>
<option value="Akuntansi">Akuntansi</option>

</select>

</div>

<div class="mb-4">

<label class="form-label">
Nilai
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-award-fill"></i>
</span>

<input
type="number"
name="nilai"
class="form-control"
required>

</div>

</div>

<button
type="submit"
name="simpan"
class="btn btn-save w-100">

<i class="bi bi-save-fill"></i>
Simpan Data

</button>

</form>

<a href="dashboard.php"
class="btn btn-light mt-3 w-100">

<i class="bi bi-arrow-left"></i>
Kembali ke Dashboard

</a>

</div>

</div>

</div>

</div>

</body>
</html>