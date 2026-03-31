<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Kategori | BacaYuk</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body{
    background:linear-gradient(135deg,#fff5ec,#ffe4cc);
}

.sidebar{
    position:fixed;
    width:240px;
    height:100vh;
    background:linear-gradient(180deg,#ff6a00,#ff8c33);
    padding:25px 20px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
    transition:.3s;
}

.sidebar a:hover,
.sidebar .active{
    background:rgba(255,255,255,.25);
}

.content{
    margin-left:240px;
    padding:50px;
}

.card{
    background:white;
    padding:40px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    max-width:500px;
}

.card h1{
    margin-bottom:25px;
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

input{
    width:100%;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    transition:.3s;
}

input:focus{
    border-color:#ff6a00;
    box-shadow:0 0 8px rgba(255,106,0,.2);
}

button{
    padding:12px 20px;
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.error{
    color:#e74c3c;
    font-size:14px;
    margin-top:5px;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>BacaYuk</h2>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.databuku') }}">Data Buku</a>
    <a href="{{ route('admin.kategori') }}" class="active">Kategori Buku</a>
    <a href="{{ route('admin.petugas') }}">Data Petugas</a>
    <a href="{{ route('admin.user') }}">Data User</a>
    <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
    <a href="{{ route('admin.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('admin.ulasan') }}">Ulasan</a>
    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<div class="content">
    <div class="card">
        <h1>Tambah Kategori</h1>

        <form method="GET" action="{{ route('admin.kategori') }}" style="margin-bottom:20px;">
    <div class="form-group">
        <input type="text" name="search" placeholder="Cari kategori..."
               value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
</form>

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}">
                @error('nama_kategori')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>