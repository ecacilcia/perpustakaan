<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Favorit | BacaYuk Library</title>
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
        }

        .alert-success{
            background:#d4edda;
            color:#155724;
            border-left:5px solid #28a745;
        }

        .alert-info{
            background:#d1ecf1;
            color:#0c5460;
            border-left:5px solid #17a2b8;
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
            position:relative;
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

        .favorite-badge{
            position:absolute;
            top:15px;
            right:15px;
            background:rgba(255,255,255,0.95);
            padding:10px;
            border-radius:50%;
            font-size:24px;
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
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

        .book-info{
            background:#f8f9fa;
            padding:15px;
            border-radius:10px;
            margin-bottom:15px;
        }

        .info-item{
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
            font-size:14px;
        }

        .info-item:last-child{
            margin-bottom:0;
        }

        .info-label{
            color:#7f8c8d;
            font-weight:500;
        }

        .info-value{
            color:#2c3e50;
            font-weight:600;
        }

        .btn-group{
            display:flex;
            gap:10px;
        }

        .btn{
            flex:1;
            padding:12px;
            border:none;
            border-radius:12px;
            font-weight:600;
            font-size:14px;
            cursor:pointer;
            transition:.3s;
            text-decoration:none;
            text-align:center;
            display:inline-block;
        }

        .btn-primary{
            background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color:white;
        }

        .btn-primary:hover{
            transform:translateY(-2px);
            box-shadow:0 5px 15px rgba(102,126,234,0.4);
        }

        .btn-danger{
            background:#e74c3c;
            color:white;
        }

        .btn-danger:hover{
            background:#c0392b;
            transform:translateY(-2px);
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

        .empty-state p{
            font-size:18px;
            margin-bottom:30px;
        }

        .btn-browse{
            display:inline-block;
            padding:15px 40px;
            background:white;
            color:#f97316;
            text-decoration:none;
            border-radius:25px;
            font-weight:600;
            transition:.3s;
        }

        .btn-browse:hover{
            transform:translateY(-3px);
            box-shadow:0 8px 20px rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 BacaYuk Library</div>
    <div class="nav-menu">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}">Katalog</a>
        <a href="{{ route('user.favorit') }}" class="active">Favorit</a>
        <a href="{{ route('user.bukudipinjam') }}">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>❤️ Buku Favorit Saya</h1>
        <p>Koleksi buku yang Anda sukai</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">ℹ️ {{ session('info') }}</div>
    @endif

    <div class="book-grid">
        @forelse($favorits as $favorit)
        <div class="book-card">
            <div class="book-cover">
                @if($favorit->buku->foto)
                    <img src="{{ asset('storage/'.$favorit->buku->foto) }}" alt="{{ $favorit->buku->judul }}">
                @else
                    <div class="no-cover">
                        📚
                        <span>No Cover</span>
                    </div>
                @endif
                <div class="favorite-badge">❤️</div>
            </div>

            <div class="book-details">
                <h3 class="book-title">{{ $favorit->buku->judul }}</h3>
                <p class="book-author">👤 {{ $favorit->buku->penulis }}</p>

                <div class="book-info">
                    <div class="info-item">
                        <span class="info-label">📖 Penerbit</span>
                        <span class="info-value">{{ $favorit->buku->penerbit }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">📅 Tahun</span>
                        <span class="info-value">{{ $favorit->buku->tahun_terbit }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">📦 Stok</span>
                        <span class="info-value">{{ $favorit->buku->stock }} Buku</span>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="{{ route('pinjam.form', $favorit->buku->id) }}" class="btn btn-primary">
                        📖 Pinjam
                    </a>
                    <form action="{{ route('user.favorit.delete', $favorit->id) }}" method="POST" style="flex:1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus dari favorit?')">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <h2>❤️</h2>
            <p>Belum ada buku favorit</p>
            <p style="opacity:0.8;">Tambahkan buku favorit Anda dari katalog!</p>
            <a href="{{ route('user.daftarbuku') }}" class="btn-browse">
                🔍 Jelajahi Katalog
            </a>
        </div>
        @endforelse
    </div>
</div>

</body>
</html>
