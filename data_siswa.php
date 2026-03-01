<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}

// =========================
// Koneksi Database
// =========================
$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());

// =========================
// Query List Siswa
// =========================
$keyword = "";
if(isset($_GET['cari'])){
    $keyword = mysqli_real_escape_string($conn,$_GET['cari']);
}

$query_list = mysqli_query($conn,"
    SELECT * FROM user 
    WHERE role='siswa' 
    AND (username LIKE '%$keyword%' OR nis LIKE '%$keyword%' OR kelas LIKE '%$keyword%')
    ORDER BY username ASC
");

// =========================
// Query Detail (jika ada)
$detail = null;
if(isset($_GET['id'])){
    $id_detail = mysqli_real_escape_string($conn,$_GET['id']);
    $q_detail = mysqli_query($conn,"SELECT * FROM user WHERE id='$id_detail' AND role='siswa'");
    $detail = mysqli_fetch_assoc($q_detail);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa Admin</title>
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
    width:1100px;
    background: rgba(162, 136, 136, 0.04);
    backdrop-filter: blur(12px);
    border-radius:20px;
    padding: 70px 50px;
    width: 90%;
    /* text-align: center; */
    box-shadow: 0 30px 80px rgba(0,0,0,0.7);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    color:#9ca3af;
}
h1{
    text-align:center;
    margin-top:0;
    margin-bottom:35px;
    letter-spacing:2px;
    color:#6c63ff;
}
.search-box{
    display:flex;
    justify-content:space-between;
    margin-bottom:25px;
    gap:15px;
}
.search-box input{
    flex:1;
    padding:14px 18px;
    border-radius:12px;
    border:none;
    outline:none;
    background:#26263a;
    color:#fff;
    font-size:15px;
}
.search-box button,
.search-box a{
    padding:14px 24px;
    border-radius:12px;
    border:none;
    cursor:pointer;
    font-weight:600;
    text-decoration:none;
    transition:.25s;
}
.search-box button{
    background:#6c63ff;
    color:#fff;
}
.search-box button:hover{
    background:#5750ff;
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,.5);
}
.search-box a{
    background:#444;
    color:#fff;
}
.search-box a:hover{
    background:#555;
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,.5);
}
table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:16px;
    box-shadow:0 5px 25px rgba(0,0,0,.4);
}
th,td{
    padding:14px 12px;
    text-align:center;
}
th{
    background:#26263a;
    letter-spacing:1px;
}
tr:nth-child(even){
    background:#202030;
}
tr:hover{
    background:#2a2a44;
}
.detail-box{
    margin-top:35px;
    background:#26263a;
    padding:25px 30px;
    border-radius:18px;
}
.detail-box h3{
    margin-top:0;
    margin-bottom:18px;
}
.detail-box p{
    margin:10px 0;
}
.detail-box form{
    margin:10px 0;
    display:flex;
    flex-direction:column;
    gap:10px;
}
.detail-box input{
    width:100%;
    padding:10px;
    border-radius:12px;
    border:none;
    outline:none;
    background:#1f1f30;
    color:#fff;
}
.detail-box button{
    padding:12px 20px;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}
.update-btn{background:#3a86ff;color:#fff;}
.update-btn:hover{background:#2d6ce0;}
.delete-btn{background:#e74c3c;color:#fff;}
.delete-btn:hover{background:#ff5c5c;}
.back{
    display:inline-block;
    margin-top:15px;
    color:#3f6bff;
    text-decoration:none;
    font-weight:600;
}

.top-links{
    display:flex;
    gap:20px; /* jarak horizontal antar link */
    margin-bottom:20px; /* jarak ke elemen bawah */
    display:inline-block;
    margin-top:15px;
    color:#3f6bff;
    text-decoration:none;
    font-weight:600;
}
.action-btn{
    background:#6c63ff;
    color:#fff;
    padding:6px 12px;
    border-radius:8px;
    cursor:pointer;
    transition:.3s;
    border:none;
}
.action-btn:hover{background:#5750ff;}
</style>
</head>
<body>
<div class="container">
<h1>DATA SISWA ADMIN</h1>
<div class="top-links">
    <a href="dashboard_admin.php" class="back">← Kembali ke Dashboard</a>
    <a href="tambah_siswa.php" class="back">+ Tambah Siswa</a>
</div>

<form class="search-box" method="GET">
<input type="text" name="cari" placeholder="Cari Username / NIS / Kelas" value="<?= htmlspecialchars($keyword) ?>">
<button type="submit">Cari</button>
<?php if($keyword!=""): ?>
<a href="data_siswa.php">Reset</a>
<?php endif; ?>
</form>

<table>
<tr>
<th>No</th>
<th>Username</th>
<th>NIS</th>
<th>Kelas</th>
<th>Aksi</th>
</tr>
<?php $no=1; while($row=mysqli_fetch_assoc($query_list)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['nis'] ?></td>
<td><?= $row['kelas'] ?></td>
<td>
<form method="GET" action="data_siswa.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="action-btn">Detail</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php if($detail): ?>
<div class="detail-box" id="detail-box">
<h3>Detail Siswa</h3>

<!-- FORM EDIT -->
<form method="POST" action="proses_edit_siswa.php">
<input type="hidden" name="id" value="<?= $detail['id'] ?>">
<label>Username:</label>
<input type="text" name="username" value="<?= $detail['username'] ?>" required>
<label>NIS:</label>
<input type="text" name="nis" value="<?= $detail['nis'] ?>" required>
<label>Kelas:</label>
<input type="text" name="kelas" value="<?= $detail['kelas'] ?>" required>
<label>Password Baru: <small>(kosongkan jika tidak diganti)</small></label>
<input type="password" name="password">
<button type="submit" class="update-btn">Simpan Perubahan</button>
</form>

<!-- FORM DELETE -->
<form method="POST" action="proses_hapus_siswa.php" onsubmit="return confirm('Hapus siswa ini?')">
<input type="hidden" name="id" value="<?= $detail['id'] ?>">
<button type="submit" class="delete-btn">Hapus Siswa</button>
</form>

<a class="back" href="data_siswa.php">← Kembali</a>
</div>

<script>
// Scroll otomatis ke detail saat diklik
document.getElementById('detail-box').scrollIntoView({behavior:'smooth'});
</script>
<?php endif; ?>
</div>
</body>
</html>