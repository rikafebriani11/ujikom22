<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}

// Koneksi database
$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());

// Ambil data dari form
$username = mysqli_real_escape_string($conn,$_POST['username']);
$password = mysqli_real_escape_string($conn,$_POST['password']);
$nis = mysqli_real_escape_string($conn,$_POST['nis']);
$kelas = mysqli_real_escape_string($conn,$_POST['kelas']);
$role = mysqli_real_escape_string($conn,$_POST['role']);

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Cek jika username atau NIS sudah ada
$cek = mysqli_query($conn,"SELECT * FROM user WHERE username='$username' OR nis='$nis'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Username atau NIS sudah ada!'); window.location='tambah_siswa.php';</script>";
    exit();
}

// =========================
// Generate ID manual
// =========================
// Ambil ID terakhir
$result = mysqli_query($conn,"SELECT MAX(id) as max_id FROM user");
$row = mysqli_fetch_assoc($result);
$last_id = $row['max_id'] ?? 0; // jika kosong, mulai dari 1
$new_id = $last_id + 1;

// Insert ke database dengan ID manual
mysqli_query($conn,"INSERT INTO user(id, username, password, role, nis, kelas) 
    VALUES('$new_id','$username','$hashed_password','$role','$nis','$kelas')");

// Redirect ke halaman data siswa
header("Location:data_siswa.php");
exit();
?>