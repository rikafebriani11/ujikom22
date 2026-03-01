<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}

// Koneksi database
$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Kategori</title>
<style>
*{box-sizing:border-box;}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#0f172a;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:50px 20px;
}
.container{
    background: rgba(255,255,255,0.04);
  backdrop-filter: blur(12px);
  border-radius:20px;
  padding: 70px 50px;
  max-width: 750px;
  width: 90%;
  box-shadow: 0 30px 80px rgba(0,0,0,0.7);
  border:1px solid rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);
  color:white;
}
h1{
    text-align:center;
    margin-top:0;
    margin-bottom:30px;
    font-size:28px;
    color:#6c63ff;
}
form{
    display:flex;
    flex-direction:column;
    gap:20px;
}
input{
    padding:14px 18px;
    border-radius:12px;
    border:none;
    outline:none;
    background:#26263a;
    color:#fff;
    font-size:16px;
}
button{
    padding:14px;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    background:#6c63ff;
    color:#fff;
    transition:.3s;
}
button:hover{
    background:#5750ff;
}
.back{
    display:inline-block;
    margin-top:15px;
    color:#3f6bff;
    text-decoration:none;
    font-weight:600;
}
</style>
</head>
<body>

<div class="container">
<h1>Tambah Kategori</h1>

<form action="proses_tambah_kategori.php" method="POST">
    <input type="text" name="ket_kategori" placeholder="Nama Kategori" required>
    <button type="submit" name="submit">Simpan Kategori</button>
</form>

<a href="dashboard_admin.php" class="back">← Kembali ke Dashboard</a>
</div>

</body>
</html>