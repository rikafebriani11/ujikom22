<?php
session_start();

// Proteksi halaman (harus login & role admin)
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Halaman Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #0f172a;
    color: #fff;
}

.card {
    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(12px);
    border-radius:20px;
    padding: 70px 50px;
    max-width: 700px;
    width: 90%;
    text-align: center;
    box-shadow: 0 30px 80px rgba(0,0,0,0.7);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    color:#9ca3af;
}

.card h1 {
    font-size: 36px;
    margin-bottom: 15px;
}

.card h1 span {
    color: #4c6fff;
}

.card p {
    font-size: 18px;
    color: #c0c3e6;
    margin-bottom: 40px;
    line-height: 1.7;
}

.btn {
    display: inline-block;
    padding: 16px 50px;
    font-size: 17px;
    font-weight: 600;
    border-radius: 18px;
    background: linear-gradient(135deg, #4c6fff, #3b5bff);
    color: #fff;
    text-decoration: none;
    box-shadow: 0 2px 15px rgba(76,111,255,0.5);
    transition: 0.3s;
}

.btn:hover {
    background: linear-gradient(135deg, #3b5bff, #2e46ff);
}

.logout {
    display: block;
    margin-top: 25px;
    font-size: 14px;
    color: #aaa;
    text-decoration: none;
}

.logout:hover {
    color: #fff;
}

@media(max-width:768px){
    .card {
        padding: 50px 25px;
    }
    .card h1 {
        font-size: 28px;
    }
}
</style>
</head>
<body>

<div class="card">
    <h1>Selamat Datang Admin, <span><?php echo htmlspecialchars($username); ?></span></h1>
    <p>
        Anda telah berhasil masuk sebagai administrator sistem pengaduan sarana sekolah.
        Silakan lanjutkan ke dashboard untuk mengelola data aspirasi dan pengguna.
    </p>

    <a href="dashboard_admin.php" class="btn">Masuk ke Dashboard Admin</a>

    <a href="logout_admin.php" class="logout">Logout</a>
</div>

</body>
</html>