<?php
include "koneksi.php";

$data = mysqli_query(
$conn,
"SELECT jurusan, COUNT(*) as jumlah
FROM siswa
GROUP BY jurusan"
);

$jurusan = [];
$jumlah = [];

while($d=mysqli_fetch_assoc($data)){
    $jurusan[] = $d['jurusan'];
    $jumlah[] = $d['jumlah'];
}

$total=mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as total FROM siswa")
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan PPDB</title>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

.glass-card{
    background:rgba(255,255,255,.1);
    backdrop-filter:blur(15px);
    border-radius:25px;
    padding:30px;
    box-shadow:0 8px 32px rgba(0,0,0,.3);
}

.title{
    color:white;
}

.stat-card{
    border:none;
    border-radius:20px;
    color:white;
}

.table{
    background:white;
    border-radius:15px;
    overflow:hidden;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="text-center mb-5">

<h1 class="title">
<i class="bi bi-bar-chart-fill"></i>
Laporan PPDB
</h1>

<p class="text-light">
Statistik pendaftar berdasarkan jurusan
</p>

</div>

<div class="row mb-4">

<div class="col-md-4">

<div class="card stat-card shadow"
style="background:linear-gradient(135deg,#2563eb,#3b82f6)">

<div class="card-body text-center">

<h2><?= $total['total'] ?></h2>

<p class="mb-0">
Total Pendaftar
</p>

</div>

</div>

</div>

</div>

<div class="glass-card mb-4">

<canvas id="grafik"></canvas>

</div>

<div class="glass-card">

<table class="table table-bordered text-center">

<thead class="table-primary">

<tr>
<th>Jurusan</th>
<th>Jumlah Siswa</th>
</tr>

</thead>

<tbody>

<?php
for($i=0;$i<count($jurusan);$i++){
?>

<tr>

<td><?= $jurusan[$i] ?></td>
<td><?= $jumlah[$i] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<div class="row mt-4">

<div class="col-md-4 mb-2">

<a href="laporan_cetak.php?jurusan=TKJ"
target="_blank"
class="btn btn-primary w-100">

🖨 Cetak TKJ

</a>

</div>

<div class="col-md-4 mb-2">

<a href="laporan_cetak.php?jurusan=TKR"
target="_blank"
class="btn btn-success w-100">

🖨 Cetak TKR

</a>

</div>

<div class="col-md-4 mb-2">

<a href="laporan_cetak.php?jurusan=Akuntansi"
target="_blank"
class="btn btn-warning w-100">

🖨 Cetak Akuntansi

</a>

</div>

</div>

<div class="mt-3">

<a href="dashboard.php"
class="btn btn-light">

<i class="bi bi-arrow-left"></i>
Kembali

</a>

</div>

</a>

</div>

</div>

<script>

new Chart(
document.getElementById('grafik'),
{
type:'bar',

data:{
labels:
<?= json_encode($jurusan); ?>,

datasets:[{

label:'Jumlah Siswa',

data:
<?= json_encode($jumlah); ?>,

backgroundColor:[
'#3b82f6',
'#22c55e',
'#f59e0b',
'#ef4444',
'#8b5cf6'
]

}]
},

options:{
responsive:true
}

});

</script>

</body>
</html>