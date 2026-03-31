<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Petugas | BacaYuk</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    display:flex;
    background:linear-gradient(135deg,#fff5ec,#ffe4cc);
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    height:100vh;
    background:linear-gradient(180deg,#ff6a00,#ff8c33);
    padding:25px 20px;
    position:fixed;
    box-shadow:4px 0 20px rgba(0,0,0,0.08);
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:35px;
    font-size:22px;
}

.sidebar a{
    display:block;
    padding:12px 15px;
    margin-bottom:8px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.25);
    transform:translateX(5px);
}

.sidebar .active{
    background:white;
    color:#ff6a00;
    font-weight:600;
}

.logout{
    position:absolute;
    bottom:25px;
    left:20px;
    right:20px;
    background:white;
    color:#ff6a00 !important;
    text-align:center;
    font-weight:600;
}

/* ===== CONTENT ===== */
.content{
    margin-left:240px;
    padding:40px;
    width:100%;
    display:flex;
    justify-content:center;
}

.card{
    background:white;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    width:100%;
    max-width:600px;
}

h1{
    font-size:24px;
    font-weight:600;
    color:#2c3e50;
    margin-bottom:10px;
}

.subtitle{
    color:#7f8c8d;
    margin-bottom:30px;
    font-size:14px;
}

/* ===== ALERT ===== */
.alert{
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:20px;
    background:#f8d7da;
    color:#721c24;
    border:1px solid #f5c6cb;
}

.error-list{
    list-style:none;
    padding:0;
}

.error-list li{
    padding:3px 0;
}

/* ===== FORM ===== */
.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    color:#2c3e50;
    font-weight:600;
    font-size:14px;
}

input{
    width:100%;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:14px;
    transition:.3s;
}

input:focus{
    outline:none;
    border-color:#ff6a00;
    box-shadow:0 0 8px rgba(255,106,0,0.3);
}

.note{
    font-size:12px;
    color:#7f8c8d;
    margin-top:5px;
}

/* ===== BUTTONS ===== */
.btn-group{
    display:flex;
    gap:10px;
    margin-top:30px;
}

.btn{
    flex:1;
    padding:12px 20px;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    text-decoration:none;
    text-align:center;
}

.btn-primary{
    background:linear-gradient(135deg,#3498db,#5dade2);
    color:white;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(52,152,219,0.4);
}

.btn-secondary{
    background:#e0e0e0;
    color:#333;
}

.btn-secondary:hover{
    background:#d0d0d0;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>BacaYuk</h2>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.databuku') }}">Data Buku</a>
    <a href="{{ route('admin.kategori') }}">Kategori Buku</a>
    <a href="{{ route('admin.petugas') }}" class="active">Data Petugas</a>
    <a href="{{ route('admin.user') }}">Data User</a>
    <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
    <a href="{{ route('admin.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('admin.ulasan') }}">Ulasan</a>
    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<div class="content">
    <div class="card">
        <h1>✏️ Edit Petugas</h1>
        <p class="subtitle">Update data petugas</p>

        @if($errors->any())
            <div class="alert">
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $petugas->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $petugas->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password">
                <p class="note">Kosongkan jika tidak ingin mengubah password</p>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>

            <div class="btn-group">
                <a href="{{ route('admin.petugas') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
