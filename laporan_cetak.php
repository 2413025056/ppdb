<?php
include "koneksi.php";

$jurusan = $_GET['jurusan'];

$data = mysqli_query(
$conn,
"SELECT * FROM siswa
WHERE jurusan='$jurusan'"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Cetak Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    padding:40px;
}

@media print{

    .btn{
        display:none;
    }

}

</style>

</head>

<body>

<div class="text-center mb-4">

<h2>SMKN 1 CANDIPURO</h2>

<h4>LAPORAN DATA PPDB</h4>

<h5>Jurusan <?= $jurusan ?></h5>

<hr>

</div>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama</th>
<th>NISN</th>
<th>Asal Sekolah</th>
<th>Nilai</th>
</tr>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['nisn'] ?></td>
<td><?= $d['asal_sekolah'] ?></td>
<td><?= $d['nilai'] ?></td>

</tr>

<?php } ?>

</table>

<button
onclick="window.print()"
class="btn btn-primary">

Cetak

</button>

<a href="laporan.php"
class="btn btn-secondary">

Kembali

</a>

</body>
</html>