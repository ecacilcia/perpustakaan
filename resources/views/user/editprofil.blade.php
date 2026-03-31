<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil | BacaYuk Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);min-height:100vh;}
        .navbar{background:rgba(255,255,255,0.95);backdrop-filter:blur(10px);padding:15px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 20px rgba(0,0,0,0.1);position:sticky;top:0;z-index:100;}
        .logo{font-size:28px;font-weight:700;background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
        .nav-menu{display:flex;gap:30px;align-items:center;}
        .nav-menu a{color:#333;text-decoration:none;font-weight:500;transition:.3s;padding:8px 16px;border-radius:8px;}
        .nav-menu a:hover,.nav-menu a.active{background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);color:white;}
        .logout-btn{background:#ff4757;color:white!important;padding:10px 20px!important;border-radius:25px;font-weight:600;}
        .container{max-width:700px;margin:0 auto;padding:40px 20px;}
        .page-header{text-align:center;color:white;margin-bottom:40px;}
        .page-header h1{font-size:48px;font-weight:700;margin-bottom:10px;text-shadow:2px 2px 4px rgba(0,0,0,0.2);}
        .page-header p{font-size:18px;opacity:0.9;}
        .profile-info{background:white;padding:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.15);margin-bottom:30px;text-align:center;}
        .profile-icon{font-size:80px;margin-bottom:15px;}
        .profile-name{font-size:28px;font-weight:700;color:#2c3e50;margin-bottom:5px;}
        .profile-email{color:#7f8c8d;font-size:16px;}
        .form-card{background:white;padding:40px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.15);}
        .alert{padding:15px 20px;border-radius:10px;margin-bottom:25px;}
        .alert-success{background:#d4edda;color:#155724;border-left:5px solid #28a745;}
        .alert-error{background:#f8d7da;color:#721c24;border-left:5px solid #dc3545;}
        .form-group{margin-bottom:25px;}
        label{display:block;margin-bottom:10px;color:#2c3e50;font-weight:600;font-size:15px;}
        input{width:100%;padding:15px;border:2px solid #ecf0f1;border-radius:12px;font-size:15px;font-family:'Poppins',sans-serif;transition:.3s;}
        input:focus{outline:none;border-color:#667eea;box-shadow:0 0 10px rgba(102,126,234,0.2);}
        .note{font-size:13px;color:#95a5a6;margin-top:5px;}
        .btn-group{display:flex;gap:15px;margin-top:30px;}
        .btn{flex:1;padding:15px;border:none;border-radius:12px;font-weight:600;font-size:16px;cursor:pointer;transition:.3s;}
        .btn-primary{background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);color:white;}
        .btn-primary:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4);}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 BacaYuk Library</div>
    <div class="nav-menu">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}">Katalog</a>
        <a href="{{ route('user.favorit') }}">Favorit</a>
        <a href="{{ route('user.bukudipinjam') }}">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}">Riwayat</a>
        <a href="{{ route('user.editprofil') }}" class="active">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>👤 Edit Profil</h1>
        <p>Perbarui informasi profil Anda</p>
    </div>

    <div class="profile-info">
        <div class="profile-icon">👤</div>
        <div class="profile-name">{{ Auth::user()->name }}</div>
        <div class="profile-email">{{ Auth::user()->email }}</div>
    </div>

    <div class="form-card">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    • {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('user.updateprofil') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">📝 Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">📧 Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">🔒 Password Baru</label>
                <input type="password" id="password" name="password">
                <p class="note">Kosongkan jika tidak ingin mengubah password</p>
            </div>

            <div class="form-group">
                <label for="password_confirmation">🔒 Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
