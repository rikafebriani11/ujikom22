<?php
session_start();
$koneksi = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if ($password == $data['password']) {

            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = $data['role']; // 🔥 PENTING

            if ($data['role'] == 'admin') {
                header("Location: ADMIN/welcome_admin.php");
            } else {
                header("Location: welcome_siswa.php");
            }
            exit();
        } else {
            echo "Password salah";
        }
    } else {
        echo "Username tidak ditemukan";
    }
}
?>