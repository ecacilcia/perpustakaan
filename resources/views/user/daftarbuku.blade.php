<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | BacaYuk Library</title>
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
            display:flex;
            align-items:center;
            gap:10px;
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

        .logout-btn:hover{
            background:#ee5a6f !important;
            transform:translateY(-2px);
        }

        /* CONTAINER */
        .container{
            max-width:1400px;
            margin:0 auto;
            padding:40px 20px;
        }

        /* HEADER */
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

        /* SEARCH BAR */
        .search-container{
            max-width:600px;
            margin:0 auto 40px;
        }

        .search-box{
            display:flex;
            background:white;
            border-radius:50px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .search-box input{
            flex:1;
            padding:15px 25px;
            border:none;
            outline:none;
            font-size:16px;
            font-family:'Poppins', sans-serif;
        }

        .search-box button{
            padding:15px 30px;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color:white;
            border:none;
            cursor:pointer;
            font-weight:600;
            transition:.3s;
        }

        .search-box button:hover{
            background:linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        /* ALERTS */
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

        .alert-error{
            background:#f8d7da;
            color:#721c24;
            border-left:5px solid #dc3545;
        }

        /* BOOK GRID */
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
            transition:all 0.3s ease;
            display:flex;
            flex-direction:column;
        }

        .book-card:hover{
            transform:translateY(-10px);
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
        }

        .book-cover{
            position:relative;
            height:350px;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            overflow:hidden;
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
            opacity:0.8;
        }

        .stock-badge{
            position:absolute;
            top:15px;
            right:15px;
            padding:8px 15px;
            border-radius:25px;
            font-weight:600;
            font-size:12px;
            backdrop-filter:blur(10px);
        }

        .stock-available{
            background:rgba(40, 167, 69, 0.9);
            color:white;
        }

        .stock-empty{
            background:rgba(220, 53, 69, 0.9);
            color:white;
        }

        .book-details{
            padding:25px;
            flex-grow:1;
            display:flex;
            flex-direction:column;
        }

        .book-title{
            font-size:20px;
            font-weight:600;
            color:#2c3e50;
            margin-bottom:8px;
            line-height:1.3;
            display:-webkit-box;
            -webkit-line-clamp:2;
            -webkit-box-orient:vertical;
            overflow:hidden;
        }

        .book-author{
            color:#7f8c8d;
            font-size:14px;
            margin-bottom:5px;
        }

        .book-year{
            color:#95a5a6;
            font-size:13px;
            margin-bottom:15px;
        }

        .book-meta{
            display:flex;
            gap:15px;
            margin-top:auto;
            padding-top:15px;
            border-top:1px solid #ecf0f1;
        }

        .meta-item{
            display:flex;
            align-items:center;
            gap:5px;
            font-size:13px;
            color:#7f8c8d;
        }

        .btn-borrow{
            width:100%;
            padding:15px;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color:white;
            border:none;
            border-radius:12px;
            font-weight:600;
            font-size:16px;
            cursor:pointer;
            transition:all 0.3s ease;
            text-decoration:none;
            display:block;
            text-align:center;
            margin-top:15px;
        }

        .btn-borrow:hover{
            transform:translateY(-2px);
            box-shadow:0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-disabled{
            background:#95a5a6;
            cursor:not-allowed;
        }

        .btn-disabled:hover{
            transform:none;
            box-shadow:none;
        }

        .btn-favorite{
            padding:15px 20px;
            background:white;
            border:2px solid #e74c3c;
            border-radius:12px;
            font-size:20px;
            cursor:pointer;
            transition:all 0.3s ease;
            margin-top:15px;
        }

        .btn-favorite:hover{
            transform:scale(1.1);
            box-shadow:0 4px 12px rgba(231,76,60,0.3);
        }

        .btn-favorited{
            background:#e74c3c;
            border-color:#e74c3c;
        }

        .empty-state{
            text-align:center;
            padding:80px 20px;
            color:white;
        }

        .empty-state h2{
            font-size:48px;
            margin-bottom:20px;
        }

        .empty-state p{
            font-size:18px;
            opacity:0.8;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">
        📚 BacaYuk Library
    </div>
    <div class="nav-menu">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}" class="active">Katalog</a>
         <a href="{{ route('user.favorit') }}">Favorit</a>
        <a href="{{ route('user.bukudipinjam') }}">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<!-- CONTAINER -->
<div class="container">
    
    <!-- HEADER -->
    <div class="page-header">
        <h1>📖 Katalog Buku</h1>
        <p>Temukan buku favoritmu dan mulai petualangan membaca</p>
    </div>

    <!-- SEARCH BAR -->
    <div class="search-container">
        <form class="search-box" method="GET" action="{{ route('user.daftarbuku') }}">
            <input type="text" name="search" placeholder="Cari judul buku atau penulis..." value="{{ request('search') }}">
            <button type="submit">🔍 Cari</button>
        </form>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ✗ {{ session('error') }}
        </div>
    @endif

    <!-- BOOK GRID -->
    <div class="book-grid">
        @forelse ($bukus as $buku)
        <div class="book-card">
            
            <div class="book-cover">
                @if($buku->foto)
                    <img src="{{ asset('storage/'.$buku->foto) }}" alt="{{ $buku->judul }}">
                @else
                    <div class="no-cover">
                        📚
                        <span>No Cover</span>
                    </div>
                @endif
                
                <div class="stock-badge {{ $buku->stock > 0 ? 'stock-available' : 'stock-empty' }}">
                    {{ $buku->stock > 0 ? '✓ Tersedia' : '✗ Habis' }}
                </div>
            </div>

            <div class="book-details">
                <h3 class="book-title">{{ $buku->judul }}</h3>
                <p class="book-author">👤 {{ $buku->penulis }}</p>
                <p class="book-year">📅 Tahun {{ $buku->tahun_terbit }}</p>
                
                <div class="book-meta">
                    <div class="meta-item">
                        <span>📦</span>
                        <span>Stock: {{ $buku->stock }}</span>
                    </div>
                    @if($buku->kategoriRelasi)
                    <div class="meta-item">
                        <span>🏷️</span>
                        <span>{{ $buku->kategoriRelasi->nama_kategori ?? '-' }}</span>
                    </div>
                    @endif
                </div>

                @if ($buku->stock > 0)
                    <div style="display:flex;gap:10px;">
                        <a href="{{ route('pinjam.form', $buku->id) }}" class="btn-borrow" style="flex:1;">
                            📖 Pinjam
                        </a>
                        @if(in_array($buku->id, $favoritUser))
                            @php
                                $favoritId = \App\Models\Favorit::where('user_id', auth()->id())
                                    ->where('buku_id', $buku->id)
                                    ->value('id');
                            @endphp
                            <form action="{{ route('user.favorit.delete', $favoritId) }}" method="POST" style="flex:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-favorite btn-favorited" title="Hapus dari favorit">
                                    ❤️
                                </button>
                            </form>
                        @else
                            <form action="{{ route('user.favorit.store') }}" method="POST" style="flex:0;">
                                @csrf
                                <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                <button type="submit" class="btn-favorite" title="Tambah ke favorit">
                                    🤍
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <button class="btn-borrow btn-disabled" disabled>
                        Stock Habis
                    </button>
                @endif
            </div>

        </div>
        @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <h2>📚</h2>
            <p>Belum ada buku tersedia</p>
        </div>
        @endforelse
    </div>

</div>

</body>
</html>
