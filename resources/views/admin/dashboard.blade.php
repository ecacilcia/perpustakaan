<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Perpustakaan</title>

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
    font-weight:600;
}

.sidebar a{
    display:block;
    padding:12px 15px;
    margin-bottom:8px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:.3s;
    font-size:14px;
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
}

.page-header{
    margin-bottom:30px;
}

.page-header h1{
    font-size:26px;
    font-weight:600;
    color:#2c3e50;
}

.subtitle{
    color:#6c757d;
    margin-top:5px;
}

/* ===== BUTTON ===== */
.btn-laporan{
    display:inline-block;
    padding:12px 22px;
    background:linear-gradient(135deg,#2ecc71,#27ae60);
    color:white;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    margin:25px 0;
    box-shadow:0 6px 15px rgba(39,174,96,0.3);
    transition:.3s;
}

.btn-laporan:hover{
    transform:translateY(-3px);
}

/* ===== CARDS ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:25px;
}

.card{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:.3s;
    position:relative;
    overflow:hidden;
}

.card:hover{
    transform:translateY(-5px);
}

.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
}

/* Warna tiap card */
.card:nth-child(1)::before{ background:#e67e22; }
.card:nth-child(2)::before{ background:#3498db; }
.card:nth-child(3)::before{ background:#9b59b6; }
.card:nth-child(4)::before{ background:#2ecc71; }

.card h3{
    font-size:14px;
    color:#777;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:700;
    color:#2c3e50;
}

</style>
</head>
<body>

<div class="sidebar">
    <h2>BacaYuk</h2>

    <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
    <a href="{{ route('admin.databuku') }}">Data Buku</a>
    <a href="{{ route('admin.kategori') }}">Kategori Buku</a>
    <a href="{{ route('admin.petugas') }}">Data Petugas</a>
    <a href="{{ route('admin.user') }}">Data User</a>
    <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
    <a href="{{ route('admin.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('admin.ulasan') }}">Ulasan</a>

    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<div class="content">

    <div class="page-header">
        <h1>Dashboard</h1>
        <p class="subtitle">Selamat datang di Dashboard Perpustakaan</p>
    </div>

    <a href="{{ route('generate_laporan') }}" class="btn-laporan">
        Generate Laporan
    </a>

    <div class="cards">
        <div class="card">
            <h3>Total Buku</h3>
            <p>{{ $totalBuku ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Total Anggota</h3>
            <p>{{ $totalAnggota ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Total Peminjaman</h3>
            <p>{{ $totalPeminjaman ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Buku Tersedia</h3>
            <p>{{ $bukuTersedia ?? 0 }}</p>
        </div>
    </div>

</div>

</body>
</html>