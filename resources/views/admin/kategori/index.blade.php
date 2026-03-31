<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kategori Buku | BacaYuk</title>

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

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;
    width:240px;
    height:100vh;
    background:linear-gradient(180deg,#ff6a00,#ff8c33);
    padding:25px 20px;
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
    color:white;
    text-decoration:none;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.25);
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
}

.content h1{
    margin-bottom:25px;
    color:#2c3e50;
    font-size:26px;
    font-weight:600;
}

/* ===== CARD ===== */
.card{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

/* ===== FORM ===== */
.form-group{
    display:flex;
    gap:15px;
    margin-bottom:25px;
}

input{
    flex:1;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#ff6a00;
    box-shadow:0 0 10px rgba(255,106,0,0.2);
}

.btn{
    padding:12px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
    text-decoration:none;
    display:inline-block;
}

.btn-primary{
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    padding:14px;
    text-align:center;
}

th{
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
}

tr{
    border-bottom:1px solid #eee;
    transition:0.2s;
}

tr:hover{
    background:#fff4ec;
}

/* ===== DELETE BUTTON ===== */
.delete-btn{
    background:#e74c3c;
    color:white;
    padding:8px 14px;
    border:none;
    border-radius:6px;
    font-size:13px;
    cursor:pointer;
}

.delete-btn:hover{
    background:#c0392b;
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
    <h1>Kategori Buku</h1>

    <div class="card">

        <!-- FORM TAMBAH -->
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori..." required>
                <button type="submit" class="btn btn-primary">+ Tambah</button>
            </div>
        </form>

        <!-- TABLE -->
        <table>
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th>Nama Kategori</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $kategori)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>
                        <form action="{{ route('admin.kategori.delete', $kategori->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">Belum ada kategori</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

</body>
</html>