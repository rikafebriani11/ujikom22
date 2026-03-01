<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaduan Sarana Sekolah</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: radial-gradient(circle at top, #1b1e2b, #0b0d14);
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

/* Card utama */
.card {
    display: flex;
    gap: 50px;
    background: rgba(31, 34, 51, 0.85);
    backdrop-filter: blur(14px);
    border-radius: 32px;
    padding: 70px 65px;
    max-width: 1000px;
    width: 90%;
    box-shadow: 0 30px 90px rgba(0,0,0,0.75);
}

/* Konten kiri */
.content {
    flex: 2;
}

.content h1 {
    font-size: 40px;
    line-height: 1.2;
    margin-bottom: 25px;
    letter-spacing: 1px;
}

.content h1 span {
    color: #5b6cff;
}

.content p {
    font-size: 18px;
    line-height: 1.8;
    color: #c5c9f0;
    max-width: 520px;
}

/* Kolom kanan */
.action {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Tombol login */
.btn-login {
    padding: 20px 65px;
    font-size: 18px;
    font-weight: 600;
    border-radius: 20px;
    background: linear-gradient(135deg, #5b6cff, #7b5cff);
    color: #fff;
    text-decoration: none;
    box-shadow: 0 2px 15px rgba(91,108,255,0.45);
    transition: 0.3s ease;
}

.btn-login:hover {
    background: linear-gradient(135deg, #4c5dff, #6a4cff);
    box-shadow: 0 6px 18px rgba(91,108,255,0.6);
    transform: translateY(-3px);
}

/* Responsif */
@media (max-width: 768px) {
    .card {
        flex-direction: column;
        padding: 50px 30px;
        gap: 30px;
        text-align: center;
    }

    .content p {
        max-width: 100%;
    }

    .btn-login {
        width: 100%;
        text-align: center;
        padding: 16px 0;
    }
}
</style>
</head>
<body>

<div class="card">
    <div class="content">
        <h1>
            PENGADUAN SARANA SEKOLAH<br>
            <span>SMK MUTU CIKAMPEK</span>
        </h1>
        <p>
            Sistem resmi untuk menyampaikan aspirasi dan laporan terkait
            fasilitas serta sarana prasarana sekolah secara cepat,
            aman, dan transparan.
        </p>
    </div>

    <div class="action">
        <a href="login.php" class="btn-login">LOGIN</a>
    </div>
</div>

</body>
</html>