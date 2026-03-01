<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Pengaduan Sarana Sekolah</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
    box-sizing:border-box;
}
body{
    margin:0;
    min-height:100vh;
    font-family:'Inter', Arial, sans-serif;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ===== WRAPPER ===== */
.wrapper{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ===== LOGIN CARD ===== */
.login-card{
    width:100%;
    max-width:380px;
    background:rgba(255,255,255,0.04);
    padding:40px 35px;
    border-radius:20px;
    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    backdrop-filter:blur(10px);
    color:#9ca3af;
}

/* ===== AVATAR ===== */
.avatar{
    width:90px;
    height:90px;
    margin:-85px auto 20px;
    background:linear-gradient(135deg,#4c6fff,#3b5bff);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    box-shadow:none; /* ❌ NO GLOW */
}

.avatar i{
    color:#e5e7eb;
}

/* ===== TITLE ===== */
.login-card h2{
    text-align:center;
    margin-bottom:30px;
    font-size:20px;
    font-weight:600;
    letter-spacing:1px;
    color:#e5e7eb;
    text-shadow:none; /* ❌ NO GLOW */
}

/* ===== INPUT ===== */
.input-group{
    display:flex;
    align-items:center;
    background:#2a2d44;
    border-radius:12px;
    margin-bottom:16px;
    border:1px solid #33365a;
    transition:.3s;
}

.input-group:focus-within{
    border-color:#4c6fff;
}

.input-group i{
    padding:14px;
    color:#9ca3af;
}

.input-group input{
    flex:1;
    background:transparent;
    border:none;
    outline:none;
    padding:14px;
    color:#fff;
    font-size:14px;
}

.input-group input::placeholder{
    color:#7c829a;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    color:#fff;
    background:linear-gradient(135deg,#4c6fff,#3b5bff);
    cursor:pointer;
    margin-top:10px;
    transition:.3s;
    box-shadow:none; /* ❌ NO GLOW */
}

button:hover{
    transform:translateY(-2px);
    opacity:.95;
}

/* ===== FORGOT ===== */
.forgot{
    text-align:center;
    margin-top:16px;
}

.forgot a{
    font-size:13px;
    color:#aab0ff;
    text-decoration:none;
}

.forgot a:hover{
    color:#fff;
}
</style>
</head>

<body>

<div class="wrapper">
    <div class="login-card">

        <div class="avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <h2>LOGIN</h2>

        <form action="proses_login.php" method="POST">
            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <div class="forgot">
            <a href="lupa_password.php">Lupa password?</a>
        </div>

    </div>
</div>

</body>
</html>