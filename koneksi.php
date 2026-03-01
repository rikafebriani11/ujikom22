<?php
// koneksi.php
 $conn = mysqli_connect("localhost", "root", "", "ujikom_12rpl2_rikaaa");

if (!$conn) {
    die("KONEKSI GAGAL: " . mysqli_connect_error());
}
?>