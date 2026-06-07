<?php
include "koneksi.php";

mysqli_query($conn,"UPDATE siswa SET
nama='$_POST[nama]',
nisn='$_POST[nisn]',
asal_sekolah='$_POST[asal]',
jurusan='$_POST[jurusan]',
nilai='$_POST[nilai]'
WHERE id='$_POST[id]'");

header("Location: data.php");