
<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit();
}

// Koneksi Database
$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");
if(!$conn) die("Koneksi gagal: ".mysqli_connect_error());

// Ambil data dari form
$id = mysqli_real_escape_string($conn,$_POST['id']);

if(isset($_POST['update'])){
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $nis = mysqli_real_escape_string($conn,$_POST['nis']);
    $kelas = mysqli_real_escape_string($conn,$_POST['kelas']);
    $password = $_POST['password']; // password bisa kosong

    // Cek username/NIS unik (kecuali id ini)
    $cek = mysqli_query($conn,"SELECT * FROM user WHERE (username='$username' OR nis='$nis') AND id!='$id'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username atau NIS sudah digunakan!'); window.location='data_siswa.php?id=$id';</script>";
        exit();
    }

    // Update query
    if(!empty($password)){
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE user SET username='$username', nis='$nis', kelas='$kelas', password='$hashed_password' WHERE id='$id'";
    }else{
        $query = "UPDATE user SET username='$username', nis='$nis', kelas='$kelas' WHERE id='$id'";
    }

    mysqli_query($conn,$query);
    header("Location:data_siswa.php?id=$id");
    exit();
}

if(isset($_POST['delete'])){
    mysqli_query($conn,"DELETE FROM user WHERE id='$id'");
    header("Location:data_siswa.php");
    exit();
}
?>