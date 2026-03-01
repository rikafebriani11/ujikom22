<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color:#0f172a;
            color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .logout-card {
           background: rgba(255,255,255,0.04);
    backdrop-filter: blur(12px);
    border-radius:20px;
    padding: 50px 60px;
    max-width: 400px;
    width: 90%;
    text-align: center;
    box-shadow: 0 30px 80px rgba(0,0,0,0.7);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    color:#9ca3af;
        }

        .logout-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.6);
        }

        .logout-card h1 {
            font-size: 26px;
            color: #4da6ff;
            margin-bottom: 20px;
        }

        .logout-card p {
            font-size: 16px;
            color: #cfcfcf;
            margin-bottom: 35px;
        }

        .logout-card button {
            background-color: #4da6ff;
            color: #fff;
            border: none;
            padding: 14px 40px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .logout-card button:hover {
            background-color: #3b8cd1;
            transform: scale(1.05);
        }

        .logout-card button.cancel {
            background-color: #555;
            margin-right: 15px;
        }

        .logout-card button.cancel:hover {
            background-color: #444;
        }

    </style>
</head>
<body>
    <div class="logout-card">
        <h1>Konfirmasi Logout</h1>
        <p>Apakah Anda yakin ingin keluar dari akun Anda?</p>
        <button class="cancel" onclick="window.location.href='welcome_siswa.php'">Batal</button>
        <button id="logoutBtn">Logout</button>
    </div>

    <script>
        document.getElementById('logoutBtn').addEventListener('click', function() {
            // Hapus session/local storage
            localStorage.clear();
            sessionStorage.clear();

            // Redirect ke halaman login
            window.location.href = "index.php";
        });
    </script>
</body>
</html>