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
$ket_kategori = mysqli_real_escape_string($conn, $_POST['ket_kategori']);

// Cek jika kategori sudah ada
$cek = mysqli_query($conn, "SELECT * FROM kategori WHERE ket_kategori='$ket_kategori'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Kategori sudah ada!'); window.location='tambah_kategori.php';</script>";
    exit();
}

// Ambil id terakhir dan tambahkan 1
$result = mysqli_query($conn, "SELECT MAX(id_kategori) AS max_id FROM kategori");
$row = mysqli_fetch_assoc($result);
$new_id = $row['max_id'] + 1;

// Insert ke database dengan id manual
mysqli_query($conn, "INSERT INTO kategori(id_kategori, ket_kategori) VALUES('$new_id', '$ket_kategori')");

// Redirect ke dashboard atau list kategori
header("Location: dashboard_admin.php");
exit();
?>bgd