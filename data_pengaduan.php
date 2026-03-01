<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// =========================
// KONEKSI DATABASE
// =========================
$conn = mysqli_connect("localhost", "root", "", "ujikom_12rpl2_rikaaa");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// =========================
// LOGIKA DETAIL (USER POV - read-only)
// =========================
$detail = null;
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $q = mysqli_query($conn, "
        SELECT ia.*, k.ket_kategori
        FROM input_aspirasi ia
        LEFT JOIN kategori k ON ia.id_kategori = k.id_kategori
        WHERE ia.id_pelaporan = '$id'
    ");
    $detail = mysqli_fetch_assoc($q);
}

// =========================
// LOGIKA CARI
// =========================
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
}

// =========================
// QUERY DATA
// =========================
$query_list = mysqli_query($conn, "
    SELECT ia.*, k.ket_kategori
    FROM input_aspirasi ia
    LEFT JOIN kategori k ON ia.id_kategori = k.id_kategori
    WHERE 
        ia.id_pelaporan LIKE '%$keyword%' OR
        ia.nis LIKE '%$keyword%' OR
        k.ket_kategori LIKE '%$keyword%'
    ORDER BY ia.tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Aspirasi</title>
<style>
*{box-sizing:border-box;}
body{
    margin:0;
    min-height:100vh;
   background: #0f172a;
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
.badge{
    padding:6px 16px;
    border-radius:20px;
    font-size:13px;
    font-weight:700;
    display:inline-block;
    text-transform:uppercase;
    letter-spacing:0.5px;
    box-shadow:0 2px 8px rgba(0,0,0,.4);
}
.pending{background:#ffb703;color:#000;}
.proses{background:#3a86ff;color:#fff;}
.selesai{background:#2ecc71;color:#000;}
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
.back{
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
    text-decoration:none;
    font-weight:600;
}
.action-btn:hover{
    background:#5750ff;
}
</style>
</head>
<body>
<div class="container">
<h1>DATA ASPIRASI</h1>
<a href="index2.php" class="back" style="margin-bottom:15px; display:inline-block;">← Kembali ke Menu</a>

<form class="search-box" method="GET">
<input type="text" name="cari" placeholder="Cari ID / NIS / Kategori" value="<?= htmlspecialchars($keyword) ?>">
<button type="submit">Cari</button>
<?php if($keyword!=""): ?>
<a href="data_pengaduan.php">Reset</a>
<?php endif; ?>
</form>

<table>
<tr>
<th>No</th>
<th>ID Laporan</th>
<th>NIS</th>
<th>Kategori</th>
<th>Status</th>
<th>Aksi</th>
</tr>
<?php $no=1; while($row=mysqli_fetch_assoc($query_list)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['id_pelaporan'] ?></td>
<td><?= $row['nis'] ?></td>
<td><?= $row['ket_kategori'] ?></td>
<td>
<span class="badge <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span>
</td>
<td>
<a href="?id=<?= $row['id_pelaporan'] ?>&cari=<?= htmlspecialchars($keyword) ?>" class="action-btn">Detail</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php if($detail): ?>
<div class="detail-box" id="detail-box">
<h3>Detail Aspirasi</h3>
<p><b>ID:</b> <?= $detail['id_pelaporan'] ?></p>
<p><b>Tanggal:</b> <?= date('d-m-Y', strtotime($detail['tanggal'])) ?></p>
<p><b>NIS:</b> <?= $detail['nis'] ?></p>
<p><b>Kategori:</b> <?= $detail['ket_kategori'] ?></p>
<p><b>Lokasi:</b> <?= $detail['lokasi'] ?></p>
<p><b>Keterangan:</b> <?= $detail['keterangan'] ?></p>
<p><b>Status:</b> <span class="badge <?= strtolower($detail['status']) ?>"><?= $detail['status'] ?></span></p>
<p><b>Feedback:</b> <?= $detail['feedback'] ?></p>
<a class="back" href="data_pengaduan.php">← Kembali</a>
</div>

<script>
document.getElementById('detail-box').scrollIntoView({behavior:'smooth'});
</script>
<?php endif; ?>
</div>
</body>
</html>