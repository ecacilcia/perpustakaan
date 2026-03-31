<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Petugas | BacaYuk</title>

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
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}

.page-header h1{
    font-size:26px;
    font-weight:600;
    color:#2c3e50;
}

/* ===== ALERT ===== */
.alert{
    padding:14px 18px;
    border-radius:10px;
    margin-bottom:25px;
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
}

/* ===== BUTTON ===== */
.btn-add{
    display:inline-block;
    padding:12px 24px;
    background:linear-gradient(135deg,#27ae60,#2ecc71);
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.btn-add:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(39,174,96,0.4);
}

/* ===== CARD SECTION ===== */
.section{
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    background:white;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
}

th{
    text-align:left;
    padding:14px;
    font-size:13px;
    color:#555;
    background:#f8f9fa;
    border-bottom:2px solid #eee;
}

td{
    padding:14px;
    border-bottom:1px solid #f2f2f2;
    font-size:14px;
}

tr:hover{
    background:#fafafa;
}

.empty{
    text-align:center;
    padding:40px;
    color:#999;
}

/* ===== ACTION BUTTONS ===== */
.btn-action{
    display:inline-block;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
    margin-right:5px;
    transition:.3s;
}

.btn-edit{
    background:#3498db;
    color:white;
}

.btn-edit:hover{
    background:#2980b9;
}

.btn-delete{
    background:#e74c3c;
    color:white;
    border:none;
    cursor:pointer;
}

.btn-delete:hover{
    background:#c0392b;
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

    <div class="page-header">
        <h1>👥 Data Petugas</h1>
        <a href="{{ route('admin.petugas.create') }}" class="btn-add">+ Tambah Petugas</a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Terdaftar</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ date('d M Y', strtotime($p->created_at)) }}</td>
                    <td>
                        <a href="{{ route('admin.petugas.edit', $p->id) }}" class="btn-action btn-edit">Edit</a>
                        <form action="{{ route('admin.petugas.delete', $p->id) }}" 
                              method="POST" 
                              style="display:inline;"
                              onsubmit="return confirm('Yakin hapus petugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty">Belum ada data petugas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
