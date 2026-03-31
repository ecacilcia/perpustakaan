<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Peminjaman | BacaYuk Library</title>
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
            padding-bottom:50px;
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
            max-width:1000px;
            margin:0 auto;
            padding:40px 20px;
        }

        /* STATUS HEADER */
        .status-header{
            background:white;
            padding:40px;
            border-radius:20px;
            text-align:center;
            margin-bottom:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        .status-icon{
            font-size:80px;
            margin-bottom:20px;
            animation:pulse 2s infinite;
        }

        @keyframes pulse{
            0%, 100%{transform:scale(1);}
            50%{transform:scale(1.1);}
        }

        .status-title{
            font-size:32px;
            font-weight:700;
            color:#f97316;
            margin-bottom:10px;
        }

        .status-subtitle{
            font-size:16px;
            color:#7f8c8d;
        }

        /* DETAIL CARD */
        .detail-card{
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            margin-bottom:30px;
        }

        .card-title{
            font-size:24px;
            font-weight:700;
            color:#2c3e50;
            margin-bottom:30px;
            padding-bottom:15px;
            border-bottom:3px solid #f97316;
        }

        .detail-row{
            display:flex;
            justify-content:space-between;
            padding:15px 0;
            border-bottom:1px solid #f2f2f2;
        }

        .detail-row:last-child{
            border-bottom:none;
        }

        .detail-label{
            font-weight:600;
            color:#7f8c8d;
            font-size:15px;
        }

        .detail-value{
            font-weight:600;
            color:#2c3e50;
            font-size:15px;
            text-align:right;
        }

        /* LAPORAN SECTION */
        .laporan-section{
            background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding:40px;
            border-radius:20px;
            color:white;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            margin-bottom:30px;
        }

        .laporan-title{
            font-size:24px;
            font-weight:700;
            margin-bottom:20px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .laporan-content{
            background:rgba(255,255,255,0.1);
            padding:25px;
            border-radius:15px;
            backdrop-filter:blur(10px);
        }

        .laporan-item{
            display:flex;
            justify-content:space-between;
            padding:12px 0;
            border-bottom:1px solid rgba(255,255,255,0.2);
        }

        .laporan-item:last-child{
            border-bottom:none;
        }

        .laporan-label{
            font-weight:500;
            opacity:0.9;
        }

        .laporan-value{
            font-weight:700;
        }

        /* BUTTONS */
        .button-group{
            display:flex;
            gap:15px;
            margin-top:30px;
        }

        .btn{
            flex:1;
            padding:15px;
            border:none;
            border-radius:12px;
            font-weight:600;
            font-size:16px;
            cursor:pointer;
            transition:.3s;
            text-decoration:none;
            display:inline-block;
            text-align:center;
        }

        .btn-primary{
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color:white;
        }

        .btn-primary:hover{
            transform:translateY(-2px);
            box-shadow:0 5px 15px rgba(249, 115, 22, 0.4);
        }

        .btn-secondary{
            background:#ecf0f1;
            color:#2c3e50;
        }

        .btn-secondary:hover{
            background:#bdc3c7;
        }

        /* INFO BOX */
        .info-box{
            background:#fff3cd;
            border-left:5px solid #ffc107;
            padding:20px;
            border-radius:10px;
            margin-top:30px;
        }

        .info-box p{
            color:#856404;
            font-size:14px;
            line-height:1.6;
        }

        .info-box strong{
            display:block;
            margin-bottom:10px;
            font-size:16px;
        }
        
        /* STRUK PRINT - Hidden by default */
        .print-struk {
            display: none;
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
        <a href="{{ route('user.bukudipinjam') }}">Dipinjam</a>
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <!-- STATUS HEADER -->
    <div class="status-header">
        <div class="status-icon">⏳</div>
        <h1 class="status-title">Menunggu Persetujuan Admin</h1>
        <p class="status-subtitle">Permintaan peminjaman Anda sedang diproses oleh admin</p>
    </div>

    <!-- DETAIL PEMINJAMAN -->
    <div class="detail-card">
        <h2 class="card-title">📋 Detail Peminjaman</h2>
        
        <div class="detail-row">
            <span class="detail-label">👤 Nama Peminjam</span>
            <span class="detail-value">{{ $peminjaman->user->name }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">📚 Judul Buku</span>
            <span class="detail-value">{{ $peminjaman->buku->judul }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">✍️ Penulis</span>
            <span class="detail-value">{{ $peminjaman->buku->penulis }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">🏷️ Kategori</span>
            <span class="detail-value">{{ $peminjaman->buku->kategoriRelasi->nama_kategori ?? '-' }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">📅 Tanggal Pinjam</span>
            <span class="detail-value">{{ date('d F Y', strtotime($peminjaman->tanggal_pinjam)) }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">📅 Tanggal Pengembalian</span>
            <span class="detail-value">{{ date('d F Y', strtotime($peminjaman->tanggal_kembali)) }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">⏱️ Durasi Peminjaman</span>
            <span class="detail-value">
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($peminjaman->tanggal_kembali)) }} Hari
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">📊 Status</span>
            <span class="detail-value" style="color:#f39c12;">⏳ Pending</span>
        </div>
    </div>

    <!-- LAPORAN PEMINJAMAN -->
    <div class="laporan-section">
        <h2 class="laporan-title">
            <span>📊</span>
            <span>Laporan Peminjaman</span>
        </h2>
        
        <div class="laporan-content">
            <div class="laporan-item">
                <span class="laporan-label">ID Peminjaman</span>
                <span class="laporan-value">#{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="laporan-item">
                <span class="laporan-label">Tanggal Pengajuan</span>
                <span class="laporan-value">{{ date('d F Y, H:i', strtotime($peminjaman->created_at)) }}</span>
            </div>

            <div class="laporan-item">
                <span class="laporan-label">Peminjam</span>
                <span class="laporan-value">{{ $peminjaman->user->name }}</span>
            </div>

            <div class="laporan-item">
                <span class="laporan-label">Email</span>
                <span class="laporan-value">{{ $peminjaman->user->email }}</span>
            </div>

            <div class="laporan-item">
                <span class="laporan-label">Buku</span>
                <span class="laporan-value">{{ $peminjaman->buku->judul }}</span>
            </div>

            <div class="laporan-item">
                <span class="laporan-label">Periode Pinjam</span>
                <span class="laporan-value">
                    {{ date('d/m/Y', strtotime($peminjaman->tanggal_pinjam)) }} - 
                    {{ date('d/m/Y', strtotime($peminjaman->tanggal_kembali)) }}
                </span>
            </div>
        </div>
    </div>

    <!-- INFO BOX -->
    <div class="info-box">
        <strong>ℹ️ Informasi Penting:</strong>
        <p>
            • Permintaan peminjaman Anda akan diproses oleh admin dalam waktu 1x24 jam<br>
            • Anda akan menerima notifikasi melalui email jika peminjaman disetujui atau ditolak<br>
            • Pantau status peminjaman Anda di menu "Status Peminjaman"<br>
            • Jika disetujui, buku dapat diambil di perpustakaan dengan menunjukkan ID peminjaman
        </p>
    </div>

    <!-- BUTTONS -->
    <div class="button-group">
        <a href="{{ route('user.statuspeminjaman') }}" class="btn btn-primary">
            📊 Lihat Status Peminjaman
        </a>
        <a href="{{ route('user.daftarbuku') }}" class="btn btn-secondary">
            📚 Kembali ke Katalog
        </a>
        <button onclick="window.print()" class="btn btn-primary" style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            🖨️ Cetak Laporan
        </button>
    </div>
</div>

<!-- STRUK PRINT -->
<div class="print-struk">
    <!-- Header dengan Gradient -->
    <div class="struk-header">
        <div class="check-icon">✓</div>
        <h1>📚 BACAYUK LIBRARY</h1>
        <p>Bukti Peminjaman Buku</p>
    </div>
    
    <div class="struk-body">
        <!-- ID Transaksi dengan Badge -->
        <div class="transaction-badge">
            <div class="badge-label">NO. TRANSAKSI</div>
            <div class="badge-number">#{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        
        <!-- Info Box dengan Icon -->
        <div class="info-box-print">
            <div class="info-item">
                <div class="info-icon">📅</div>
                <div class="info-content">
                    <div class="info-label">Tanggal Kembali</div>
                    <div class="info-value">{{ date('d M Y', strtotime($peminjaman->tanggal_kembali)) }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">🕐</div>
                <div class="info-content">
                    <div class="info-label">Waktu Pengajuan</div>
                    <div class="info-value">{{ date('H:i', strtotime($peminjaman->created_at)) }} WIB</div>
                </div>
            </div>
        </div>
        
        <!-- Peminjam Section -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-icon">👤</span>
                <span class="section-title">PEMINJAM</span>
            </div>
            <div class="section-content">
                <div class="content-main">{{ $peminjaman->user->name }}</div>
                <div class="content-sub">{{ $peminjaman->user->email }}</div>
            </div>
        </div>
        
        <!-- Detail Buku Section -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-icon">📖</span>
                <span class="section-title">DETAIL BUKU</span>
            </div>
            <div class="section-content">
                <div class="book-title">{{ $peminjaman->buku->judul }}</div>
                <table class="detail-table">
                    <tr>
                        <td class="table-label">Penulis</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ $peminjaman->buku->penulis }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Kategori</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ $peminjaman->buku->kategoriRelasi->nama_kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Tahun</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">2024</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Periode Peminjaman -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-icon">📆</span>
                <span class="section-title">PERIODE PEMINJAMAN</span>
            </div>
            <div class="section-content">
                <table class="detail-table">
                    <tr>
                        <td class="table-label">Tanggal Pinjam</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ date('d M Y', strtotime($peminjaman->tanggal_pinjam)) }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Tanggal Kembali</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ date('d M Y', strtotime($peminjaman->tanggal_kembali)) }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Durasi</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($peminjaman->tanggal_kembali)) }} Hari</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Status Badge -->
        <div class="status-badge">
            <span class="status-label">Status:</span>
            <span class="status-value pending">⏳ DIKEMBALIKAN</span>
        </div>
        
        <!-- Footer -->
        <div class="struk-footer">
            <p class="footer-title">Terima Kasih</p>
            <p class="footer-text">Harap simpan bukti ini sebagai tanda peminjaman yang sah</p>
            <div class="print-info">🖨️ Dicetak: {{ date('d/m/Y H:i') }}</div>
        </div>
    </div>
</div>

<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }
        
        /* Sembunyikan semua kecuali struk */
        body * {
            visibility: hidden;
        }
        
        .print-struk, .print-struk * {
            visibility: visible;
        }
        
        body {
            margin: 0;
            padding: 0;
        }
        
        .print-struk {
            display: block;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 210mm;
            margin: 0;
            background: white;
            font-family: 'Poppins', Arial, sans-serif;
        }
        
        /* Header dengan background gradient */
        .struk-header {
            background: linear-gradient(135deg, #16a085 0%, #0e8c73 100%);
            color: white;
            text-align: center;
            padding: 40px 30px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .check-icon {
            font-size: 60px;
            margin-bottom: 10px;
            font-weight: 300;
        }
        
        .struk-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin: 10px 0 8px 0;
            letter-spacing: 2px;
        }
        
        .struk-header p {
            font-size: 15px;
            font-weight: 400;
            margin: 0;
            opacity: 0.95;
        }
        
        /* Body struk */
        .struk-body {
            padding: 30px 40px;
            color: #333;
        }
        
        /* Transaction Badge */
        .transaction-badge {
            text-align: center;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px dashed #16a085;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .badge-label {
            font-size: 11px;
            color: #999;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        
        .badge-number {
            font-size: 32px;
            font-weight: 800;
            color: #16a085;
            letter-spacing: 2px;
        }
        
        /* Info Box Print */
        .info-box-print {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .info-item {
            flex: 1;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .info-icon {
            font-size: 24px;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-label {
            font-size: 10px;
            color: #999;
            margin-bottom: 4px;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 13px;
            color: #333;
            font-weight: 600;
        }
        
        /* Detail Section */
        .detail-section {
            margin-bottom: 20px;
            border-left: 4px solid #16a085;
            padding-left: 15px;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        
        .section-icon {
            font-size: 18px;
        }
        
        .section-title {
            font-size: 11px;
            color: #16a085;
            font-weight: 700;
            letter-spacing: 1.5px;
        }
        
        .section-content {
            padding-left: 26px;
        }
        
        .content-main {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 4px;
        }
        
        .content-sub {
            font-size: 13px;
            color: #7f8c8d;
        }
        
        .book-title {
            font-size: 15px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        /* Detail Table */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .detail-table tr {
            line-height: 2;
        }
        
        .table-label {
            font-size: 12px;
            color: #7f8c8d;
            width: 35%;
        }
        
        .table-dots {
            font-size: 12px;
            color: #7f8c8d;
            width: 5%;
            text-align: center;
        }
        
        .table-value {
            font-size: 12px;
            color: #2c3e50;
            font-weight: 600;
            width: 60%;
        }
        
        /* Status Badge */
        .status-badge {
            text-align: center;
            padding: 15px;
            background: #fff3cd;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px solid #ffc107;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .status-label {
            font-size: 12px;
            color: #856404;
            margin-right: 8px;
        }
        
        .status-value {
            font-size: 13px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 20px;
        }
        
        .status-value.pending {
            background: #ffc107;
            color: #856404;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        /* Footer */
        .struk-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px dashed #e9ecef;
        }
        
        .footer-title {
            font-size: 15px;
            font-weight: 700;
            color: #16a085;
            margin: 8px 0;
        }
        
        .footer-text {
            font-size: 12px;
            color: #7f8c8d;
            margin: 4px 0;
            line-height: 1.5;
        }
        
        .print-info {
            font-size: 11px;
            color: #999;
            margin-top: 15px;
        }
    }
</style>

</body>
</html>
