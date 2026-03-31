<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Peminjaman | BacaYuk Library</title>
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
        .table-container{background:white;padding:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.15);overflow-x:auto;}
        table{width:100%;border-collapse:collapse;}
        th{background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);color:white;padding:15px;text-align:left;font-weight:600;}
        td{padding:15px;border-bottom:1px solid #f2f2f2;}
        tr:hover{background:#f8f9fa;}
        .status-badge{padding:6px 12px;border-radius:15px;font-size:12px;font-weight:600;}
        .badge-pending{background:#fff3cd;color:#856404;}
        .badge-approved{background:#d4edda;color:#155724;}
        .badge-rejected{background:#f8d7da;color:#721c24;}
        .empty-state{text-align:center;padding:60px;color:#95a5a6;}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 BacaYuk Library</div>
    <div class="nav-menu">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('user.daftarbuku') }}">Katalog</a>
        <a href="{{ route('user.favorit') }}">Favorit</a>
        <a href="{{ route('user.bukudipinjam') }}">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}" class="active">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>📊 Status Peminjaman</h1>
        <p>Pantau status permintaan peminjaman buku Anda</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th width="15%">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ $p->buku->penulis ?? '-' }}</td>
                    <td>{{ date('d M Y', strtotime($p->tanggal_pinjam)) }}</td>
                    <td>{{ date('d M Y', strtotime($p->tanggal_kembali)) }}</td>
                    <td>
                        @if($p->status == 'pending')
                            <span class="status-badge badge-pending">⏳ Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="status-badge badge-approved">✓ Disetujui</span>
                        @else
                            <span class="status-badge badge-rejected">✗ Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6"><div class="empty-state"><h3>📋</h3><p>Belum ada permintaan peminjaman</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
