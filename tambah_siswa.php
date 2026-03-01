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
<title>Tambah Siswa</title>
<style>
*{box-sizing:border-box;}
body{
    margin:0;
    min-height:100vh;
    background:#0f172a;
    font-family:'Segoe UI',sans-serif;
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
    margin-bottom:35px;
    letter-spacing:2px;
    color:#6c63ff;
}
form{
    display:flex;
    flex-direction:column;
    gap:15px;
}
label{
    font-weight:600;
}
input, select{
    padding:12px 15px;
    border-radius:12px;
    border:none;
    outline:none;
    background:#26263a;
    color:#fff;
    font-size:15px;
}
button{
    padding:12px 20px;
    border:none;
    border-radius:12px;
    background:#3a86ff;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}
button:hover{
    background:#2d6ce0;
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
<h1>Tambah Siswa</h1>
<form action="proses_tambah_siswa.php" method="POST">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>NIS</label>
    <input type="text" name="nis" required>

    <label>Kelas</label>
    <input type="text" name="kelas" required>

    <label>Role</label>
    <select name="role" required>
        <option value="siswa">Siswa</option>
        <option value="admin">Admin</option>
    </select>

    <button type="submit">Tambah Siswa</button>
</form>
<a href="dashboard_admin.php" class="back">← Kembali ke Dashboard</a>
</div>
</body>
</html>