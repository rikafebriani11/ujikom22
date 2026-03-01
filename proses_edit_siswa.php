<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());

$id = mysqli_real_escape_string($conn,$_POST['id']);
$username = mysqli_real_escape_string($conn,$_POST['username']);
$nis = mysqli_real_escape_string($conn,$_POST['nis']);
$kelas = mysqli_real_escape_string($conn,$_POST['kelas']);
$password = $_POST['password'];

// cek username & nis unik
$cek = mysqli_query($conn,"SELECT * FROM user WHERE (username='$username' OR nis='$nis') AND id != '$id'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Username atau NIS sudah dipakai siswa lain!'); window.location='data_siswa.php?id=$id';</script>";
    exit();
}

if(!empty($password)){
    $hashed = password_hash($password,PASSWORD_DEFAULT);
    mysqli_query($conn,"UPDATE user SET username='$username', nis='$nis', kelas='$kelas', password='$hashed' WHERE id='$id'");
} else {
    mysqli_query($conn,"UPDATE user SET username='$username', nis='$nis', kelas='$kelas' WHERE id='$id'");
}

header("Location:data_siswa.php?id=$id");
exit();
?>