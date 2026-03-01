<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaduan Berhasil</title>

<style>
*{
    box-sizing:border-box;
}
body{
    margin:0;
    height:100vh;
    font-family:'Inter', 'Segoe UI', sans-serif;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
}

/* CARD */
.card{
    width:100%;
    max-width:460px;
    background:#111827;
    padding:40px 36px;
    border-radius:20px;
    text-align:center;
    border:1px solid #1f2937;
    box-shadow:0 30px 60px rgba(0,0,0,0.65);
}

/* ICON */
.icon{
    width:72px;
    height:72px;
    margin:0 auto 22px;
    border-radius:50%;
    background:#22c55e;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    font-weight:700;
    color:#0f172a;
}

/* TEXT */
h2{
    margin:0 0 10px;
    font-size:22px;
    font-weight:600;
}

p{
    margin:0;
    font-size:14px;
    color:#9ca3af;
    line-height:1.6;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:26px;
    padding:14px 32px;
    border-radius:12px;
    background:#3b82f6;
    color:#fff;
    font-weight:600;
    font-size:14px;
    text-decoration:none;
    transition:0.2s;
}

.btn:hover{
    background:#2563eb;
    transform:translateY(-2px);
}
</style>
</head>
<body>

<div class="card">
    <div class="icon">✓</div>

    <h2>Pengaduan Terkirim</h2>
    <p>
        Terima kasih. Aspirasi kamu telah diterima<br>
        dan akan segera ditindaklanjuti.
    </p>

    <a href="index2.php" class="btn">Kembali ke Menu</a>
</div>

</body>
</html>