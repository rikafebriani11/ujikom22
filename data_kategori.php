<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal");

// TAMBAH
if(isset($_POST['tambah'])){
    $ket_kategori = mysqli_real_escape_string($conn,$_POST['ket_kategori']);
    $cek = mysqli_query($conn,"SELECT * FROM kategori WHERE ket_kategori='$ket_kategori'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Kategori sudah ada');</script>";
    } else {
        $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT MAX(id_kategori) AS max_id FROM kategori"));
        $new_id = $row['max_id'] + 1;
        mysqli_query($conn,"INSERT INTO kategori VALUES('$new_id','$ket_kategori')");
    }
}

// UPDATE
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE kategori SET ket_kategori='$_POST[ket_kategori]' WHERE id_kategori='$_POST[id_kategori]'");
}

// DELETE
if(isset($_POST['delete'])){
    mysqli_query($conn,"DELETE FROM input_aspirasi WHERE id_kategori='$_POST[id_kategori]'");
    mysqli_query($conn,"DELETE FROM kategori WHERE id_kategori='$_POST[id_kategori]'");
}

$kategori_list = mysqli_query($conn,"SELECT * FROM kategori ORDER BY id_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Kategori Admin</title>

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
    max-width:1100px;
    width:90%;
    background:rgba(255,255,255,0.04);
    backdrop-filter:blur(12px);
    border-radius:20px;
    padding:70px 50px;
    box-shadow:0 30px 80px rgba(0,0,0,0.7);
    border:1px solid rgba(255,255,255,0.08);
    color:#9ca3af;
}

h1{
    text-align:center;
    margin:0 0 35px;
    letter-spacing:2px;
    color:#6c63ff;
}

/* TOP LINKS */
.top-links{
    display:flex;
    gap:20px;
    margin-bottom:25px;
}
.back{
    color:#3f6bff;
    text-decoration:none;
    font-weight:600;
}

/* FORM TAMBAH */
.form-add{
    display:flex;
    gap:15px;
    margin-bottom:30px;
}
.form-add input{
    flex:1;
    padding:14px 18px;
    border-radius:12px;
    border:none;
    background:#26263a;
    color:#fff;
}
.form-add button{
    padding:14px 24px;
    border-radius:12px;
    border:none;
    background:#6c63ff;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}
.form-add button:hover{
    background:#5750ff;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 5px 25px rgba(0,0,0,.4);
}
th,td{
    padding:14px;
    text-align:center;
}
th{
    background:#26263a;
    letter-spacing:1px;
}
tr:nth-child(even){background:#202030;}
tr:hover{background:#2a2a44;}

/* FORM DALAM TABLE */
.table-form{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}
.table-form input{
    padding:10px 14px;
    border-radius:10px;
    border:none;
    background:#1f1f30;
    color:#fff;
    width:260px;
}

.action-btn{
    background:#6c63ff;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
    transition:.3s;
    border:none;
}
.action-btn:hover{background:#5750ff;}

.delete-btn{
    background:#e74c3c;
}
.delete-btn:hover{
    background:#ff5c5c;
}

@media(max-width:700px){
    .table-form{
        flex-direction:column;
    }
    .table-form input{
        width:100%;
    }
}
</style>
</head>

<body>
<div class="container">

<h1>DATA KATEGORI ADMIN</h1>

<div class="top-links">
    <a href="dashboard_admin.php" class="back">← Kembali ke Dashboard</a>
</div>

<form method="POST" class="form-add">
    <input type="text" name="ket_kategori" placeholder="Nama Kategori" required>
    <button name="tambah">Tambah</button>
</form>

<table>
<tr>
    <th>No</th>
    <th>Kategori</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($kategori_list)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['ket_kategori'] ?></td>
<td>
<form method="POST" class="table-form">
    <input type="hidden" name="id_kategori" value="<?= $row['id_kategori'] ?>">
    <input type="text" name="ket_kategori" value="<?= $row['ket_kategori'] ?>" required>
    <button name="update" class="action-btn">Simpan</button>
    <button name="delete" class="action-btn delete-btn"
        onclick="return confirm('Hapus kategori & aspirasi terkait?')">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; ?>

</table>

</div>
</body>
</html>