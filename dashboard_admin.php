<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<style>
*{box-sizing:border-box;}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: #0f172a;
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    min-height:100vh;
}
h1{
    color:#cfcfff;
    margin-bottom:60px;
    font-size:40px;
    font-weight:600;
    text-align:center;
}
.container{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:50px;
    width:90%;
    max-width:1300px;
}
.card{
    background:rgba(255,255,255,0.04);
    border-radius:30px;
    height:200px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:#fff;
    text-decoration:none;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    transition:.4s;
    position:relative;
    overflow:hidden;
    padding:20px;
}
.card:hover{
    transform:translateY(-8px) scale(1.08);
    box-shadow:10px 10px 30px rgba(0,0,0,0.6),
               -10px -10px 30px rgba(70,70,100,0.3);
}
.card h2{
    margin:0;
    font-size:24px;
    font-weight:600;
}
.card p{
    margin:8px 0 0;
    font-size:16px;
    color:#bbb;
}
.logout{
    margin-top:60px;
    background:#e74c3c;
    color:#fff;
    padding:18px 40px;
    border-radius:20px;
    font-weight:600;
    text-decoration:none;
    transition:.3s;
}
.logout:hover{
    background:#ff5c5c;
}
</style>
</head>
<body>

<h1>Dashboard Admin</h1>

<div class="container">
    <a href="data_aspirasi_admin.php" class="card">
        <h2>Data Aspirasi</h2>
        <p>Lihat semua laporan</p>
    </a>
    <a href="tambah_siswa.php" class="card">
        <h2>Tambah Siswa</h2>
        <p>Tambah siswa baru</p>
    </a>
    <a href="data_kategori.php" class="card">
        <h2>Tambah Kategori</h2>
        <p>Tambah kategori aspirasi</p>
    </a>
    <a href="data_siswa.php" class="card">
        <h2>Data Siswa</h2>
        <p>Lihat semua siswa</p>
    </a>
</div>

<a href="welcome_admin.php" class="logout">Kembali</a>

</body>
</html>