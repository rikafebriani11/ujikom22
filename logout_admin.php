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
            background-color: #121217;
            color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .logout-card {
            background-color: #1e1e28;
            padding: 50px 60px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
            text-align: center;
            max-width: 400px;
            width: 90%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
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
        <p>Apakah Anda yakin ingin keluar dari Admin?</p>
        <button class="cancel" onclick="window.location.href='welcome_admin.php'">Batal</button>
        <button id="logoutBtn">Logout</button>
    </div>

    <script>
        document.getElementById('logoutBtn').addEventListener('click', function() {
            // Hapus session/local storage
            localStorage.clear();
            sessionStorage.clear();

            // Redirect ke halaman login
            window.location.href = "../index.php";
        });
    </script>
</body>
</html>