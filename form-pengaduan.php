<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// =========================
// Koneksi Database
// =========================
$conn = mysqli_connect("localhost", "root", "", "ujikom_12rpl2_rikaaa");
if (!$conn) {
    die("KONEKSI GAGAL: " . mysqli_connect_error());
}

// =========================
// PROSES FORM
// =========================
$errors = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nis         = mysqli_real_escape_string($conn,$_POST['nis']);
    $id_kategori = mysqli_real_escape_string($conn,$_POST['id_kategori']);
    $lokasi      = mysqli_real_escape_string($conn,$_POST['lokasi']);
    $keterangan  = mysqli_real_escape_string($conn,$_POST['keterangan']);
    $tanggal     = mysqli_real_escape_string($conn,$_POST['tanggal']);

    $status   = 'Menunggu'; // default status
    $feedback = NULL;        // awalnya kosong

    $query = "INSERT INTO input_aspirasi
    (nis, id_kategori, lokasi, keterangan, status, feedback, tanggal)
    VALUES
    ('$nis','$id_kategori','$lokasi','$keterangan','$status','$feedback','$tanggal')";

    if (mysqli_query($conn, $query)) {
        header("Location: berhasil.php");
        exit;
    } else {
        $errors = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}

// =========================
// Ambil kategori dari DB
// =========================
$kat_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori ASC");
$kategori_list = [];
while($kat = mysqli_fetch_assoc($kat_query)){
    $kategori_list[] = $kat;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Aspirasi</title>
<style>
*{box-sizing:border-box;}
body{
  margin:0;
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#0f172a;
  font-family:'Segoe UI',sans-serif;
  color:#fff;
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
.header{
  text-align:center;
  margin-bottom:45px;
}
.header h2{
  margin:0;
  font-size:34px;
  letter-spacing:3px;
}
.header p{
  margin-top:10px;
  font-size:15px;
  color:#b5b5e0;
}
.form-group{margin-bottom:22px;}
.form-group label{display:block;margin-bottom:8px;font-size:15px;color:#cfd3ff;font-weight:600;}
.form-group input,.form-group select{width:100%;padding:16px 18px;border-radius:16px;border:2px solid #2f2f46;background:#242438;color:#fff;font-size:15px;outline:none;transition:0.25s;}
.form-group input:focus,.form-group select:focus{border-color:#6c63ff;box-shadow:0 0 0 3px rgba(108,99,255,0.3);}
.btn-area{display:flex;justify-content:flex-end;gap:20px;margin-top:40px;}
.btn{padding:16px 50px;border-radius:18px;border:none;font-size:16px;font-weight:600;cursor:pointer;transition:0.3s;color:#fff;}
.simpan{background:linear-gradient(135deg,#6c63ff,#8f89ff);}
.batal{background:linear-gradient(135deg,#b33939,#e55050);}
.btn:hover{transform:translateY(-4px);box-shadow:0 15px 40px rgba(0,0,0,0.7);}
.error{background:#b33939;padding:10px 15px;border-radius:12px;margin-bottom:20px;color:#fff;}
</style>
</head>
<body>

<div class="container">

  <div class="header">
    <h2>INPUT ASPIRASI</h2>
    <p>Form Pengaduan Sarana Sekolah</p>
  </div>

  <?php if($errors): ?>
    <div class="error"><?= $errors ?></div>
  <?php endif; ?>

  <form method="POST">

    <div class="form-group">
      <label>Tanggal</label>
      <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
    </div>

    <div class="form-group">
      <label>NIS</label>
      <input type="text" name="nis" required>
    </div>

    <div class="form-group">
      <label>Kategori</label>
      <select name="id_kategori" required>
        <option value="">Pilih kategori</option>
        <?php foreach($kategori_list as $kat): ?>
          <option value="<?= $kat['id_kategori'] ?>"><?= $kat['ket_kategori'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label>Lokasi</label>
      <input type="text" name="lokasi" required>
    </div>

    <div class="form-group">
      <label>Keterangan</label>
      <input type="text" name="keterangan" required>
    </div>

    <div class="btn-area">
      <button type="reset" class="btn batal" onclick="location.href='index2.php'">BATAL</button>
      <button type="submit" class="btn simpan">SIMPAN</button>
    </div>

  </form>

</div>

</body>
</html>