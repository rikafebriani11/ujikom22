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
// Proses Hapus Siswa
if(isset($_POST['id'])){
    $id_siswa = mysqli_real_escape_string($conn,$_POST['id']);

    // Ambil NIS siswa (digunakan di input_aspirasi)
    $result = mysqli_query($conn,"SELECT nis FROM user WHERE id='$id_siswa' AND role='siswa'");
    if($row = mysqli_fetch_assoc($result)){
        $nis_siswa = $row['nis'];

        // Hapus semua aspirasi siswa
        mysqli_query($conn,"DELETE FROM input_aspirasi WHERE nis='$nis_siswa'");

        // Hapus siswa
        mysqli_query($conn,"DELETE FROM user WHERE id='$id_siswa' AND role='siswa'");

        echo "<script>alert('Siswa dan semua aspirasi terkait berhasil dihapus!'); window.location='data_siswa.php';</script>";
        exit;
    } else {
        echo "<script>alert('Siswa tidak ditemukan!'); window.location='data_siswa.php';</script>";
        exit;
    }
} else {
    header("Location: data_siswa.php");
    exit;
}
?>