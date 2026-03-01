<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>

<style>
*{
    box-sizing:border-box;
}
body{
    margin:0;
    height:100vh;
    font-family:'Inter', Arial, sans-serif;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* CARD */
.reset-box{
    width:100%;
    max-width:380px;
    background: rgba(255,255,255,0.04);   /* lebih soft */
    padding:40px 35px;
    border-radius:20px;

    /* border halus */
    border:1px solid rgba(255,255,255,0.08);

    /* shadow lebih ringan */
    box-shadow:0 10px 30px rgba(0,0,0,0.4);

    /* efek blur modern */
    backdrop-filter: blur(10px);

    color:#9ca3af;
}

/* TITLE */
.reset-box h3{
    margin:0 0 6px;
    font-size:20px;
    font-weight:600;
    color:#fff;
}

.reset-box p{
    margin:0 0 24px;
    font-size:13px;
    color:#9ca3af;
}

/* INPUT */
.input{
    margin-bottom:16px;
}

.input input{
    width:100%;
    padding:14px 16px;
    border-radius:12px;
    border:1px solid #1f2937;
    background:#0f172a;
    color:#fff;
    font-size:14px;
    outline:none;
    transition:0.2s;
}

.input input:focus{
    border-color:#3b82f6;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#3b82f6;
    color:#fff;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#2563eb;
}

/* BACK */
.back{
    margin-top:18px;
}

.back a{
    font-size:13px;
    color:#9ca3af;
    text-decoration:none;
}

.back a:hover{
    color:#fff;
}
</style>
</head>

<body>

<div class="reset-box">
    <h3>Reset Password</h3>
    <p>Masukkan username dan password baru</p>

    <form action="proses_lupa_password.php" method="POST">
        <div class="input">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input">
            <input type="password" name="password_baru" placeholder="Password baru" required>
        </div>

        <button type="submit">Simpan Password</button>
    </form>

    <div class="back">
        <a href="login.php">← Kembali ke login</a>
    </div>
</div>

</body>
</html>