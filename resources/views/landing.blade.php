<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'BacaYuk') }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(to bottom, #f6af4b, #ffffff);
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            background: #f1c68a;
            box-shadow: 0 1px 10px rgba(0,0,0,0.05);
            max-height: 140px;
        }

        .logo img {
            height: 200px; /* LOGO GEDE TAPI NAVBAR RAPI */
            width: auto;
        }

        .nav-buttons a {
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 25px;
            margin-left: 10px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .login-btn {
            border: 2px solid #f97316;
            color: #f97316;
            background: white;
        }

        .login-btn:hover {
            background: #fff7ed;
        }

        .register-btn-top {
            background: #f97316;
            color: white;
        }

        .register-btn-top:hover {
            background: #ea580c;
        }

        /* Content */
        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .content-box {
            background: white;
            padding: 50px;
            border-radius: 20px;
            max-width: 750px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .content-box h1 {
            font-size: 36px;
            color: #ea580c;
            margin-bottom: 18px;
        }

        .content-box p {
            font-size: 16px;
            color: #444;
            line-height: 1.7;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">
            <img src="/img/logo.png" alt="BacaYuk Logo">
        </div>

        <div class="nav-buttons">
            <a href="login" class="login-btn">Login</a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="content-box">
            <h1>Selamat Datang di BacaYuk!</h1>
            <p>
                <strong>BacaYuk</strong> adalah perpustakaan digital yang menyediakan berbagai
                koleksi buku, jurnal, dan referensi berkualitas untuk menemani perjalanan
                belajarmu secara mudah, cepat, dan modern.
            </p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © {{ date('Y') }} BacaYuk • Perpustakaan Digital
    </footer>

</body>
</html>
