<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php"); 
    exit();
}

$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal");

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn,$_GET['id']);
}else{
    die("ID tidak ditemukan");
}

/* ================= DELETE ================= */
if(isset($_POST['delete'])){
    mysqli_query($conn,"DELETE FROM input_aspirasi WHERE id_pelaporan='$id'");
    header("Location:data_aspirasi_admin.php");
    exit();
}

/* ================= UPDATE STATUS & FEEDBACK ================= */
if(isset($_POST['update'])){
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $feedback = mysqli_real_escape_string($conn,$_POST['feedback']);

    mysqli_query($conn,"UPDATE input_aspirasi 
                        SET status='$status', feedback='$feedback' 
                        WHERE id_pelaporan='$id'");

    header("Location:proses_detail_admin.php?id=$id");
    exit();
}

/* ================= AMBIL DATA ================= */
$q = mysqli_query($conn,"
    SELECT ia.*, k.ket_kategori 
    FROM input_aspirasi ia 
    LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori 
    WHERE ia.id_pelaporan='$id'
");
$detail = mysqli_fetch_assoc($q);
if(!$detail) die("Data tidak ditemukan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Aspirasi</title>
<style>
<style>
/* ===== Body & Container ===== */
body{
    margin:0;
    min-height:100vh;
    background:#0f0f17;
    font-family:'Segoe UI',sans-serif;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:50px 20px;
}
.container{
    width:600px;
    background:#1a1a26;
    border-radius:22px;
    padding:35px 40px;
    box-shadow:0 25px 80px rgba(0,0,0,.6);
}

/* ===== Heading ===== */
h1{
    text-align:center;
    color:#6c63ff;
    margin-bottom:25px;
}

/* ===== Form Elements ===== */
label{
    display:block;
    margin-top:15px;
    font-weight:600;
}
select, textarea{
    width:100%;
    padding:12px 15px;
    margin-top:8px;
    border-radius:12px;
    border:none;
    background:#26263a;
    color:#fff;
    font-size:14px;
    outline:none;
}
textarea{
    resize:none;
}

/* ===== Buttons ===== */
button{
    margin-top:20px;
    padding:12px 25px;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}
.update-btn{
    background:#6c63ff;
    color:#fff;
}
.update-btn:hover{
    background:#5750ff;
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,.5);
}
.delete-btn{
    background:#e74c3c;
    color:#fff;
}
.delete-btn:hover{
    background:#ff5c5c;
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,.5);
}

/* ===== Back Link ===== */
.back{
    display:inline-block;
    margin-top:25px;
    color:#3f6bff;
    text-decoration:none;
    font-weight:600;
    transition:.25s;
}
.back:hover{
    color:#6c63ff;
}

/* ===== Info Paragraphs ===== */
p{
    margin:8px 0;
    padding:8px 12px;
    background:#202030;
    border-radius:12px;
}

</style>
</head>
<body>

<div class="container">
<h1>Detail Aspirasi</h1>

<p><b>ID:</b> <?= $detail['id_pelaporan'] ?></p>
<p><b>Tanggal:</b> <?= $detail['tanggal'] ?></p>
<p><b>NIS:</b> <?= $detail['nis'] ?></p>
<p><b>Kategori:</b> <?= $detail['ket_kategori'] ?></p>
<p><b>Lokasi:</b> <?= $detail['lokasi'] ?></p>
<p><b>Keterangan:</b> <?= $detail['keterangan'] ?></p>
<p><b>Status Saat Ini:</b> <?= $detail['status'] ?></p>
<p><b>Feedback:</b> <?= $detail['feedback'] ?></p>

<form method="POST">
<label>Status:</label>
<select name="status" required>
<option value="menunggu" <?= $detail['status']=='menunggu'?'selected':'' ?>>Menunggu</option>
<option value="proses" <?= $detail['status']=='proses'?'selected':'' ?>>Proses</option>
<option value="selesai" <?= $detail['status']=='selesai'?'selected':'' ?>>Selesai</option>
</select>

<label>Feedback:</label>
<textarea name="feedback" rows="4"><?= $detail['feedback'] ?></textarea>

<button type="submit" name="update" class="update-btn">Simpan Perubahan</button>
</form>

<form method="POST" onsubmit="return confirm('Hapus laporan ini?')">
<button type="submit" name="delete" class="delete-btn">Hapus Laporan</button>
</form>

<a class="back" href="data_aspirasi_admin.php">← Kembali</a>
</div>

</body>
</html>