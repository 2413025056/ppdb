<?php
$conn = mysqli_connect("localhost","root","1234567","ppdb_db");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>