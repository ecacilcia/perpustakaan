<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku | BacaYuk</title>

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

        .header h1{
            margin-bottom:5px;
            color:#2c3e50;
            font-size:26px;
            font-weight:600;
        }

        /* ===== TOOLBAR ===== */
        .toolbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin:25px 0;
        }

        .search-box{
            flex:1;
            display:flex;
        }

        .search-box input{
            width:100%;
            padding:12px 15px;
            border-radius:8px;
            border:1px solid #ddd;
            outline:none;
            font-size:14px;
            transition:.3s;
        }

        .search-box input:focus{
            border-color:#ff6a00;
            box-shadow:0 0 8px rgba(255,106,0,0.3);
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
            table-layout:fixed;
        }

        th,td{
            padding:14px;
            border-bottom:1px solid #eee;
            text-align:center;
        }

        th{
            background:linear-gradient(135deg,#ff6a00,#ff944d);
            color:white;
            font-weight:bold;
        }

        tr:hover{
            background:#fff4ec;
            transition:.3s;
        }

        /* ===== FOTO ===== */
        .book-cover{
            width:90px;
            height:130px;
            border-radius:10px;
            overflow:hidden;
            background:#eee;
            margin:auto;
            box-shadow:0 6px 15px rgba(0,0,0,0.2);
            transition:.3s;
        }

        .book-cover:hover{
            transform:scale(1.05);
        }

        .book-cover img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .book-cover.empty{
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#ff6a00,#ff944d);
            color:white;
            font-size:12px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>BacaYuk</h2>

    <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
    <a href="{{ route('petugas.databuku') }}" class="active">Data Buku</a>
    <a href="{{ route('petugas.peminjaman') }}">Peminjaman</a>
    <a href="{{ route('petugas.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('petugas.ulasan') }}">Ulasan</a>
    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<div class="content">
    <div class="header">
        <h1>Data Buku</h1>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('petugas.databuku') }}" class="search-box">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis buku...">
        </form>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="book-cover">
                            @if ($buku->foto)
                                <img src="{{ asset('storage/' . $buku->foto) }}">
                            @else
                                <div class="book-cover empty">No Image</div>
                            @endif
                        </div>
                    </td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->kategoriRelasi->nama_kategori ?? '-' }}</td>
                    <td>{{ $buku->stock }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">Data buku belum ada</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
