<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "ujikom_12rpl2_rikaaa");

if (!$conn) {
    die("KONEKSI GAGAL: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_pelaporan = $_POST['id_pelaporan'];
    $nis          = $_POST['nis'];
    $id_kategori  = $_POST['id_kategori'];
    $lokasi       = $_POST['lokasi'];
    $keterangan   = $_POST['keterangan'];
    $status       = 'menunggu';
    $feedback     = NULL;
    $tanggal      = $_POST['tanggal'];

    $query = "INSERT INTO input_aspirasi
    (id_pelaporan, nis, id_kategori, lokasi, keterangan, status, feedback, tanggal)
    VALUES
    ('$id_pelaporan', '$nis', '$id_kategori', '$lokasi', '$keterangan', '$status', NULL, '$tanggal')";

    if (mysqli_query($conn, $query)) {
        header("Location: berhasil.php");
        exit;
    } else {
        echo "ERROR SQL: " . mysqli_error($conn);
    }
}