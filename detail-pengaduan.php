<!-- <?php
$koneksi = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$data = mysqli_query($koneksi,"
    SELECT ia.*, k.ket_kategori 
    FROM input_aspirasi ia
    LEFT JOIN kategori k ON ia.id_kategori = k.id_kategori
    WHERE ia.id_pelaporan = '$id'
");

$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "Data tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Aspirasi</title>
<style>
body{
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#ffffff;
  font-family:"Comic Sans MS", Arial, sans-serif;
}

.container{
  width:600px;
  background:#d8ccc4;
  border:4px solid #222;
  border-radius:30px;
  padding:25px 35px;
}

.title{
  text-align:center;
  font-size:28px;
  margin-bottom:25px;
}

.form-group{
  margin-bottom:12px;
  display:flex;
  align-items:center;
}

.form-group label{
  width:130px;
  font-weight:bold;
}

.form-group input{
  border:2px solid #222;
  border-radius:8px;
  padding:5px 8px;
  background:#eee;
  width:220px;
}

.status{
  padding:4px 12px;
  border-radius:8px;
  border:2px solid #222;
  font-size:14px;
}

.proses{
  background:#ffe082;
}

.selesai{
  background:#a5d6a7;
}

.feedback textarea{
  width:100%;
  height:100px;
  border:3px solid #222;
  border-radius:15px;
  padding:10px;
  resize:none;
  background:#eee;
}
</style>
</head>
<body>

<div class="container">

<div class="title">DETAIL ASPIRASI</div>

<div class="form-group">
<label>ID :</label>
<input type="text" value="<?= $row['id_pelaporan'] ?>" readonly>
</div>

<div class="form-group">
<label>Tanggal :</label>
<input type="text" value="<?= date('d-m-Y', strtotime($row['tanggal'])) ?>" readonly>
</div>

<div class="form-group">
<label>NIS :</label>
<input type="text" value="<?= $row['nis'] ?>" readonly>
</div>

<div class="form-group">
<label>Kategori :</label>
<input type="text" value="<?= $row['ket_kategori'] ?>" readonly>
</div>

<div class="form-group">
<label>Lokasi :</label>
<input type="text" value="<?= $row['lokasi'] ?>" readonly>
</div>

<div class="form-group">
<label>Keterangan :</label>
<input type="text" value="<?= $row['keterangan'] ?>" readonly>
</div>

<div class="form-group">
<label>Status :</label>

<?php if($row['status'] == 'proses'){ ?>
    <span class="status proses">Proses</span>
<?php } elseif($row['status'] == 'selesai'){ ?>
    <span class="status selesai">Selesai</span>
<?php } ?>

</div>

<div class="form-group">
<label>Feedback :</label>
</div>

<div class="feedback">
<textarea readonly><?= $row['feedback'] ?? '' ?></textarea>
</div>

</div>

</body>
</html> -->