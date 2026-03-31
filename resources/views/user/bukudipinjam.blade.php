<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Dipinjam | BacaYuk Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins', sans-serif;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            min-height:100vh;
        }

        /* NAVBAR */
        .navbar{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 20px rgba(0,0,0,0.1);
            position:sticky;
            top:0;
            z-index:100;
        }

        .logo{
            font-size:28px;
            font-weight:700;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .nav-menu{
            display:flex;
            gap:30px;
            align-items:center;
        }

        .nav-menu a{
            color:#333;
            text-decoration:none;
            font-weight:500;
            transition:.3s;
            padding:8px 16px;
            border-radius:8px;
        }

        .nav-menu a:hover{
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color:white;
        }

        .nav-menu a.active{
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color:white;
        }

        .logout-btn{
            background:#ff4757;
            color:white !important;
            padding:10px 20px !important;
            border-radius:25px;
            font-weight:600;
        }

        /* CONTAINER */
        .container{
            max-width:1400px;
            margin:0 auto;
            padding:40px 20px;
        }

        .page-header{
            text-align:center;
            color:white;
            margin-bottom:40px;
        }

        .page-header h1{
            font-size:48px;
            font-weight:700;
            margin-bottom:10px;
            text-shadow:2px 2px 4px rgba(0,0,0,0.2);
        }

        .page-header p{
            font-size:18px;
            opacity:0.9;
        }

        .alert{
            max-width:600px;
            margin:0 auto 30px;
            padding:15px 25px;
            border-radius:15px;
            font-weight:500;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            background:#d4edda;
            color:#155724;
            border-left:5px solid #28a745;
        }

        .book-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));
            gap:30px;
        }

        .book-card{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            transition:.3s;
        }

        .book-card:hover{
            transform:translateY(-10px);
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
        }

        .book-cover{
            height:350px;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            overflow:hidden;
            position:relative;
        }

        .book-cover img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .no-cover{
            height:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            color:white;
            font-size:60px;
        }

        .no-cover span{
            font-size:16px;
            margin-top:10px;
        }

        .book-details{
            padding:25px;
        }

        .book-title{
            font-size:20px;
            font-weight:600;
            color:#2c3e50;
            margin-bottom:8px;
        }

        .book-author{
            color:#7f8c8d;
            font-size:14px;
            margin-bottom:15px;
        }

        .book-dates{
            background:#f8f9fa;
            padding:15px;
            border-radius:10px;
            margin-bottom:15px;
        }

        .date-item{
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
            font-size:14px;
        }

        .date-item:last-child{
            margin-bottom:0;
        }

        .date-label{
            color:#7f8c8d;
            font-weight:500;
        }

        .date-value{
            color:#2c3e50;
            font-weight:600;
        }

        .btn-return{
            width:100%;
            padding:15px;
            background:linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color:white;
            border:none;
            border-radius:12px;
            font-weight:600;
            font-size:16px;
            cursor:pointer;
            transition:.3s;
        }

        .btn-return:hover{
            transform:translateY(-2px);
            box-shadow:0 5px 15px rgba(46, 204, 113, 0.4);
        }

        .empty-state{
            text-align:center;
            padding:80px 20px;
            color:white;
            grid-column:1 / -1;
        }

        .empty-state h2{
            font-size:48px;
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 BacaYuk Library</div>
    <div class="nav-menu">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}">Katalog</a>
        <a href="{{ route('user.favorit') }}">Favorit</a>
        <a href="{{ route('user.bukudipinjam') }}" class="active">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>📖 Buku yang Sedang Dipinjam</h1>
        <p>Kelola buku yang sedang Anda pinjam</p>
    </div>

    @if(session('success'))
        <div class="alert">✓ {{ session('success') }}</div>
    @endif

    <div class="book-grid">
        @forelse($peminjamans as $peminjaman)
        <div class="book-card">
            <div class="book-cover">
                @if($peminjaman->buku->foto)
                    <img src="{{ asset('storage/'.$peminjaman->buku->foto) }}" alt="{{ $peminjaman->buku->judul }}">
                @else
                    <div class="no-cover">
                        📚
                        <span>No Cover</span>
                    </div>
                @endif
            </div>

            <div class="book-details">
                <h3 class="book-title">{{ $peminjaman->buku->judul }}</h3>
                <p class="book-author">👤 {{ $peminjaman->buku->penulis }}</p>

                <div class="book-dates">
                    <div class="date-item">
                        <span class="date-label">📅 Tanggal Pinjam</span>
                        <span class="date-value">{{ date('d M Y', strtotime($peminjaman->tanggal_pinjam)) }}</span>
                    </div>
                    <div class="date-item">
                        <span class="date-label">📅 Tanggal Kembali</span>
                        <span class="date-value">{{ date('d M Y', strtotime($peminjaman->tanggal_kembali)) }}</span>
                    </div>
                </div>

                <form action="{{ route('user.kembalikan', $peminjaman->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                    @csrf
                    <button type="submit" class="btn-return">
                        ↩️ Kembalikan Buku
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <h2>📚</h2>
            <p>Belum ada buku yang dipinjam</p>
            <p style="margin-top:10px; opacity:0.8;">Mulai pinjam buku dari katalog!</p>
        </div>
        @endforelse
    </div>
</div>

</body>
</html>
