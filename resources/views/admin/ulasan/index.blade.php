<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Ulasan | BacaYuk</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body{
    display:flex;
    background:linear-gradient(135deg,#fff5ec,#ffe4cc);
}

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;
    left:0;
    top:0;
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
    padding:12px 15px;
    margin-bottom:8px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:.3s;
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

.sidebar .logout{
    position:absolute;
    bottom:25px;
    left:20px;
    right:20px;
    background:white;
    color:#ff6a00;
    text-align:center;
    font-weight:600;
}

/* ===== CONTENT ===== */
.content{
    margin-left:240px;
    padding:40px;
    width:100%;
}

.content h1{
    margin-bottom:5px;
    color:#2c3e50;
    font-size:26px;
    font-weight:600;
}

/* ===== ALERT ===== */
.alert{
    background:#2ecc71;
    color:white;
    padding:12px 15px;
    border-radius:8px;
    margin:20px 0;
}

/* ===== SEARCH ===== */
.search-box{
    display:flex;
    gap:10px;
    margin:25px 0;
}

.search-box input{
    flex:1;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

.search-box input:focus{
    border-color:#ff6a00;
    box-shadow:0 0 8px rgba(255,106,0,0.3);
}

.search-box button{
    padding:12px 20px;
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.search-box button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(0,0,0,0.15);
}

/* ===== TABLE BOX ===== */
.table-box{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

th{
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
    font-weight:bold;
}

tr:hover{
    background:#fff4ec;
}

.empty{
    text-align:center;
    padding:20px;
    color:#999;
}

.rating{
    color:#ffc107;
    font-weight:600;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>BacaYuk</h2>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.databuku') }}">Data Buku</a>
    <a href="{{ route('admin.kategori') }}">Kategori Buku</a>
    <a href="{{ route('admin.petugas') }}">Data Petugas</a>
    <a href="{{ route('admin.user') }}">Data User</a>
    <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
    <a href="{{ route('admin.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('admin.ulasan') }}" class="active">Ulasan</a>
    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<div class="content">
    <h1>Data Ulasan</h1>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.ulasan') }}" class="search-box">
        <input type="text" name="search" placeholder="Cari nama user atau judul buku..." 
               value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Isi Ulasan</th>
                    <th>Rating</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasans as $ulasan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ulasan->user->name ?? '-' }}</td>
                    <td>{{ $ulasan->buku->judul ?? '-' }}</td>
                    <td style="text-align:left;">{{ $ulasan->isi }}</td>
                    <td>
                        <span class="rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $ulasan->rating)
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                        </span>
                    </td>
                    <td>{{ date('d M Y', strtotime($ulasan->created_at)) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty">Belum ada ulasan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>