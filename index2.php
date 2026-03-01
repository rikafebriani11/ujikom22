<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .menu-container {
            width: 550px;
            padding: 50px 45px;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(12px);
            border-radius:20px;
            text-align: center;
            box-shadow: 0 30px 80px rgba(0,0,0,0.7);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            color:white;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 600;
            font-size: 26px;
            letter-spacing: 1px;
        }

        .menu-btn {
            width: 100%;
            padding: 18px;
            margin-bottom: 18px;
            border: none;
            border-radius: 14px;
            background: #26263a;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .menu-btn i {
            font-size: 18px;
        }

        .menu-btn:hover {
            background: #343450;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }

        /* Tombol kembali */
        .back {
            background: #4c6fff;
        }

        .back:hover {
            background: #3b5bff;
        }
    </style>
</head>
<body>

<div class="menu-container">
    <h2>Menu Utama</h2>

    <button class="menu-btn" onclick="location.href='form-pengaduan.php'">
        <i class="fa-solid fa-pen"></i> Input Aspirasi
    </button>

    <button class="menu-btn" onclick="location.href='data_pengaduan.php'">
        <i class="fa-solid fa-folder-open"></i> Detail Aspirasi
    </button>

    <!-- TOMBOL KEMBALI -->
    <button class="menu-btn back" onclick="location.href='welcome_siswa.php'">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </button>
</div>

</body>
</html>