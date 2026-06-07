<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");

    if(mysqli_num_rows($q)>0){
        $_SESSION['login']=true;

        echo "
        <script>
        alert('Login Berhasil');
        window.location='dashboard.php';
        </script>
        ";
    }else{
        echo "
        <script>
        alert('Username atau Password Salah!');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login PPDB</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(
    135deg,
    #c4cad8,
    #6c4881,
    #353355
    );
    overflow:hidden;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    font-family:'Segoe UI',sans-serif;

    background:
    radial-gradient(
        rgba(255,255,255,0.06) 2px,
        transparent 2px
    ),
    linear-gradient(
        135deg,
        #a173eb,
        #442557,
        #5c5988
    );

    background-size:
    28px 28px,
    cover;

    overflow:hidden;
}

.login-card{
    width:100%;
    max-width:450px;

    background:rgba(255,255,255,0.1);

    backdrop-filter:blur(15px);

    border:1px solid rgba(255,255,255,0.2);

    border-radius:25px;

    padding:35px;

    color:white;

    box-shadow:0 8px 32px rgba(0,0,0,0.4);

    position:relative;
    z-index:10;
}

.logo{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid white;
}

.title{
    font-weight:bold;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.input-group-text{
    border-radius:12px 0 0 12px;
}

.btn-login{
    background:linear-gradient(
    135deg,
    #3b83f610,
    #2564eb02
    );

    color:white;

    border:none;

    border-radius:12px;

    padding:12px;

    font-weight:bold;

    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    color:white;
}

.footer{
    margin-top:20px;
    font-size:14px;
    opacity:.8;
}

</style>

</head>

<body>

<div class="login-card">

<div class="text-center">

<img src="foto sekolah.png" class="logo mb-3">

<h3 class="title">
PPDB SMKN 1 CANDIPURO
</h3>

<p>
Tahun Ajaran 2026 / 2027
</p>

</div>

<form method="POST">

<div class="mb-3">

<label class="mb-2">
Username
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-person-fill"></i>
</span>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan Username"
required>

</div>

</div>

<div class="mb-4">

<label class="mb-2">
Password
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-lock-fill"></i>
</span>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

</div>

</div>

<button
name="login"
class="btn btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>
Login

</button>

</form>

<div class="footer text-center">

<hr>

Sistem Informasi PPDB<br>
SMKN 1 Candipuro

</div>

</div>

</body>
</html>