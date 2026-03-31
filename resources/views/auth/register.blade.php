<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | BacaYuk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(to bottom, #f6c57a, #fff4e5);
        }

        /* ===== Navbar ===== */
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

        .btn-nav {
            padding: 8px 18px;
            border-radius: 20px;
            border: 2px solid #ff6a00;
            background-color: white;
            color: #ff6a00;
            text-decoration: none;
            font-weight: bold;
        }

        /* ===== Register Card ===== */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 80px);
        }

        .card {
            background-color: white;
            width: 400px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .card h2 {
            text-align: center;
            color: #ff6a00;
            margin-bottom: 8px;
        }

        .card p {
            text-align: center;
            font-size: 14px;
            color: #555;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 14px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        input:focus {
            outline: none;
            border-color: #ff6a00;
        }

        .btn-register {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 20px;
            background-color: #ff6a00;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-register:hover {
            background-color: #e65f00;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link a {
            color: #ff6a00;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            text-align: center;
            font-size: 13px;
            color: #666;
            padding: 15px 0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">
            <img src="/img/logo.png" alt="BacaYuk Logo">
        </div>
        
       
    </div>

    <!-- Register -->
    <div class="container">
        <div class="card">
            <h2>Register</h2>
            <p>Buat akun baru untuk mulai membaca</p>

            <form method="POST" action="{{route ('register')}}">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" requir   ed>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn-register">Daftar</button>
            </form>

            <div class="login-link">
                Sudah punya akun?
                <a href="{{route('login')}}">Login</a>
            </div>
        </div>
    </div>

    <footer>
        © 2026 BacaYuk • Perpustakaan Digital
    </footer>

</body>
</html>
