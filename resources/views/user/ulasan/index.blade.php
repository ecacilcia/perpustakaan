<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Saya | BacaYuk Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);min-height:100vh;}
        .navbar{background:rgba(255,255,255,0.95);backdrop-filter:blur(10px);padding:15px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 20px rgba(0,0,0,0.1);position:sticky;top:0;z-index:100;}
        .logo{font-size:28px;font-weight:700;background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
        .nav-menu{display:flex;gap:30px;align-items:center;}
        .nav-menu a{color:#333;text-decoration:none;font-weight:500;transition:.3s;padding:8px 16px;border-radius:8px;}
        .nav-menu a:hover,.nav-menu a.active{background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);color:white;}
        .logout-btn{background:#ff4757;color:white!important;padding:10px 20px!important;border-radius:25px;font-weight:600;}
        .container{max-width:1400px;margin:0 auto;padding:40px 20px;}
        .page-header{text-align:center;color:white;margin-bottom:40px;}
        .page-header h1{font-size:48px;font-weight:700;margin-bottom:10px;text-shadow:2px 2px 4px rgba(0,0,0,0.2);}
        .page-header p{font-size:18px;opacity:0.9;}
        .alert{max-width:600px;margin:0 auto 30px;padding:15px 25px;border-radius:15px;font-weight:500;box-shadow:0 5px 15px rgba(0,0,0,0.1);background:#d4edda;color:#155724;border-left:5px solid #28a745;}
        .btn-add{display:inline-block;padding:15px 30px;background:linear-gradient(135deg,#2ecc71 0%,#27ae60 100%);color:white;text-decoration:none;border-radius:25px;font-weight:600;margin-bottom:30px;transition:.3s;box-shadow:0 5px 15px rgba(46,204,113,0.3);}
        .btn-add:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(46,204,113,0.4);}
        .review-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:25px;}
        .review-card{background:white;padding:25px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.15);transition:.3s;}
        .review-card:hover{transform:translateY(-5px);box-shadow:0 15px 40px rgba(0,0,0,0.25);}
        .book-title{font-size:20px;font-weight:600;color:#2c3e50;margin-bottom:10px;}
        .rating{font-size:24px;margin-bottom:15px;}
        .review-text{color:#7f8c8d;line-height:1.6;margin-bottom:15px;font-size:15px;}
        .review-footer{display:flex;justify-content:space-between;align-items:center;padding-top:15px;border-top:1px solid #ecf0f1;}
        .date{font-size:13px;color:#95a5a6;}
        .btn-delete{background:#e74c3c;color:white;border:none;padding:10px 20px;border-radius:10px;cursor:pointer;font-weight:600;transition:.3s;}
        .btn-delete:hover{background:#c0392b;transform:scale(1.05);}
        .empty-state{text-align:center;padding:80px 20px;color:white;grid-column:1/-1;}
        .empty-state h2{font-size:48px;margin-bottom:20px;}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 BacaYuk Library</div>
    <div class="nav-menu">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}">Katalog</a>
        <a href="{{ route('user.bukudipinjam') }}">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}" class="active">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>⭐ Ulasan Saya</h1>
        <p>Kelola ulasan buku yang pernah Anda baca</p>
    </div>

    @if(session('success'))
        <div class="alert">✓ {{ session('success') }}</div>
    @endif

    <div style="text-align:center;">
        <a href="{{ route('user.ulasan.create') }}" class="btn-add">+ Tambah Ulasan</a>
    </div>

    <div class="review-grid">
        @forelse($ulasans as $ulasan)
        <div class="review-card">
            <div class="book-title">{{ $ulasan->buku->judul ?? '-' }}</div>
            <div class="rating">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $ulasan->rating)
                        <span style="color:#ff6a00;">⭐</span>
                    @else
                        <span style="color:#ddd;">⭐</span>
                    @endif
                @endfor
            </div>
            <div class="review-text">"{{ $ulasan->isi }}"</div>
            <div class="review-footer">
                <div class="date">📅 {{ date('d M Y', strtotime($ulasan->created_at)) }}</div>
                <form action="{{ route('user.ulasan.delete', $ulasan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus ulasan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">🗑️ Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <h2>📝</h2>
            <p>Belum ada ulasan</p>
            <p style="margin-top:10px;opacity:0.8;">Tambahkan ulasan untuk buku yang sudah Anda baca!</p>
        </div>
        @endforelse
    </div>
</div>

</body>
</html>
