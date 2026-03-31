<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BacaYuk Library</title>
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

        /* WELCOME */
        .welcome-section{
            text-align:center;
            color:white;
            margin-bottom:50px;
        }

        .welcome-section h1{
            font-size:48px;
            font-weight:700;
            margin-bottom:10px;
            text-shadow:2px 2px 4px rgba(0,0,0,0.2);
        }

        .welcome-section p{
            font-size:20px;
            opacity:0.9;
        }

        /* STATS GRID */
        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
            gap:25px;
            margin-bottom:40px;
        }

        .stat-card{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            transition:.3s;
        }

        .stat-card:hover{
            transform:translateY(-5px);
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
        }

        .stat-icon{
            font-size:48px;
            margin-bottom:15px;
        }

        .stat-number{
            font-size:36px;
            font-weight:700;
            color:#2c3e50;
            margin-bottom:5px;
        }

        .stat-label{
            color:#7f8c8d;
            font-size:14px;
            font-weight:500;
        }

        /* QUICK ACTIONS */
        .quick-actions{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));
            gap:20px;
            margin-bottom:40px;
        }

        .action-btn{
            background:white;
            padding:25px;
            border-radius:15px;
            text-align:center;
            text-decoration:none;
            color:#2c3e50;
            transition:.3s;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .action-btn:hover{
            transform:translateY(-5px);
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color:white;
        }

        .action-btn .icon{
            font-size:40px;
            margin-bottom:10px;
        }

        .action-btn .label{
            font-weight:600;
            font-size:16px;
        }

        /* RECENT ACTIVITY */
        .activity-section{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        .activity-section h2{
            font-size:24px;
            margin-bottom:20px;
            color:#2c3e50;
        }

        .activity-table{
            width:100%;
            border-collapse:collapse;
        }

        .activity-table th{
            background:#f8f9fa;
            padding:15px;
            text-align:left;
            font-weight:600;
            color:#495057;
            border-bottom:2px solid #dee2e6;
        }

        .activity-table td{
            padding:15px;
            border-bottom:1px solid #dee2e6;
        }

        .activity-table tr:hover{
            background:#f8f9fa;
        }

        .status-badge{
            padding:5px 12px;
            border-radius:15px;
            font-size:12px;
            font-weight:600;
        }

        .badge-pending{
            background:#fff3cd;
            color:#856404;
        }

        .badge-approved{
            background:#d4edda;
            color:#155724;
        }

        .badge-rejected{
            background:#f8d7da;
            color:#721c24;
        }

        .empty-state{
            text-align:center;
            padding:40px;
            color:#95a5a6;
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
        <a href="{{ route('user.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}">Katalog</a>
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
    
    <!-- WELCOME -->
    <div class="welcome-section">
        <h1>👋 Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p>Selamat datang di BacaYuk Library - Perpustakaan Digital Anda</p>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-number">{{ $totalBuku }}</div>
            <div class="stat-label">Total Buku Tersedia</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📖</div>
            <div class="stat-number">{{ $bukuDipinjam }}</div>
            <div class="stat-label">Buku Sedang Dipinjam</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-number">{{ $menungguPersetujuan }}</div>
            <div class="stat-label">Menunggu Persetujuan</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <div class="stat-number">{{ $totalDikembalikan }}</div>
            <div class="stat-label">Buku Dikembalikan</div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-actions">
        <a href="{{ route('user.daftarbuku') }}" class="action-btn">
            <div class="icon">🔍</div>
            <div class="label">Cari Buku</div>
        </a>
        <a href="{{ route('user.bukudipinjam') }}" class="action-btn">
            <div class="icon">📖</div>
            <div class="label">Buku Dipinjam</div>
        </a>
        <a href="{{ route('user.statuspeminjaman') }}" class="action-btn">
            <div class="icon">📊</div>
            <div class="label">Status Peminjaman</div>
        </a>
        <a href="{{ route('user.riwayatpengembalian') }}" class="action-btn">
            <div class="icon">📋</div>
            <div class="label">Riwayat</div>
        </a>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="activity-section">
        <h2>📋 Aktivitas Terbaru</h2>
        <table class="activity-table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentActivity as $activity)
                <tr>
                    <td>{{ $activity->buku->judul ?? '-' }}</td>
                    <td>{{ date('d M Y', strtotime($activity->tanggal_pinjam)) }}</td>
                    <td>{{ date('d M Y', strtotime($activity->tanggal_kembali)) }}</td>
                    <td>
                        @if($activity->status == 'pending')
                            <span class="status-badge badge-pending">⏳ Pending</span>
                        @elseif($activity->status == 'disetujui')
                            <span class="status-badge badge-approved">✓ Disetujui</span>
                        @elseif($activity->status == 'ditolak')
                            <span class="status-badge badge-rejected">✗ Ditolak</span>
                        @elseif($activity->status == 'menunggu_konfirmasi')
                            <span class="status-badge badge-pending">⏳ Menunggu Konfirmasi</span>
                        @else
                            <span class="status-badge badge-approved">✓ Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <p>Belum ada aktivitas</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
