<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengembalian | BacaYuk Library</title>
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
        .badge-waiting{background:#fff3cd;color:#856404;}
        .badge-returned{background:#d4edda;color:#155724;}
        .btn-ulasan{padding:8px 16px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:.3s;text-decoration:none;display:inline-block;}
        .btn-ulasan:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(102,126,234,0.4);}
        .btn-ulasan:disabled{opacity:0.5;cursor:not-allowed;}
        .btn-delete{padding:8px 16px;background:#e74c3c;color:white;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:.3s;margin-left:5px;}
        .btn-delete:hover{background:#c0392b;transform:translateY(-2px);}
        .action-buttons{display:flex;gap:5px;align-items:center;justify-content:center;}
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
        <a href="{{ route('user.statuspeminjaman') }}">Status</a>
        <a href="{{ route('user.riwayatpengembalian') }}" class="active">Riwayat</a>
        <a href="{{ route('user.editprofil') }}">Profil</a>
        <a href="{{ route('index') }}" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>📋 Riwayat Pengembalian</h1>
        <p>Lihat riwayat buku yang sudah Anda kembalikan</p>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:15px 25px;border-radius:15px;margin-bottom:30px;text-align:center;font-weight:500;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:15px 25px;border-radius:15px;margin-bottom:30px;text-align:center;font-weight:500;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            ✗ {{ session('error') }}
        </div>
    @endif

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
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalians as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ $p->buku->penulis ?? '-' }}</td>
                    <td>{{ date('d M Y', strtotime($p->tanggal_pinjam)) }}</td>
                    <td>{{ date('d M Y', strtotime($p->tanggal_kembali)) }}</td>
                    <td>
                        @if($p->status == 'menunggu_konfirmasi')
                            <span class="status-badge badge-waiting">⏳ Menunggu Konfirmasi</span>
                        @else
                            <span class="status-badge badge-returned">✓ Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status == 'dikembalikan')
                            <div class="action-buttons">
                                <button onclick="printReceipt({{ $p->id }})" class="btn-ulasan" style="background:linear-gradient(135deg,#16a085 0%,#0e8c73 100%);">
                                    🖨️ Cetak
                                </button>
                                @if(isset($ulasanUser[$p->buku_id]))
                                    <form action="{{ route('user.ulasan.delete', $ulasanUser[$p->buku_id]->id) }}" method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus ulasan ini? Anda bisa memberikan ulasan baru setelah dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">🗑️</button>
                                    </form>
                                @else
                                    <a href="{{ route('user.ulasan.create') }}?buku_id={{ $p->buku_id }}" class="btn-ulasan">
                                        ⭐ Ulasan
                                    </a>
                                @endif
                            </div>
                        @else
                            <button class="btn-ulasan" disabled>⏳ Menunggu</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state"><h3>📦</h3><p>Belum ada riwayat pengembalian</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- STRUK PRINT untuk setiap peminjaman -->
@foreach($pengembalians as $p)
<div class="print-struk" id="struk-{{ $p->id }}" style="display:none;">
    <div class="struk-header">
        <div class="check-icon">✓</div>
        <h1>📚 BACAYUK LIBRARY</h1>
        <p>Bukti Pengembalian Buku</p>
    </div>
    
    <div class="struk-body">
        <div class="transaction-badge">
            <div class="badge-label">NO. TRANSAKSI</div>
            <div class="badge-number">#{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        
        <div class="info-box-print">
            <div class="info-item">
                <div class="info-icon">📅</div>
                <div class="info-content">
                    <div class="info-label">Tanggal Dikembalikan</div>
                    <div class="info-value">{{ date('d F Y', strtotime($p->updated_at)) }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">🕐</div>
                <div class="info-content">
                    <div class="info-label">Waktu</div>
                    <div class="info-value">{{ date('H:i', strtotime($p->updated_at)) }} WIB</div>
                </div>
            </div>
        </div>
        
        <div class="detail-section">
            <div class="section-header">
                <span class="section-icon">👤</span>
                <span class="section-title">PEMINJAM</span>
            </div>
            <div class="section-content">
                <div class="content-main">{{ $p->user->name }}</div>
                <div class="content-sub">{{ $p->user->email }}</div>
            </div>
        </div>
        
        <div class="detail-section">
            <div class="section-header">
                <span class="section-icon">📖</span>
                <span class="section-title">DETAIL BUKU</span>
            </div>
            <div class="section-content">
                <div class="book-title">{{ $p->buku->judul }}</div>
                <table class="detail-table">
                    <tr>
                        <td class="table-label">Penulis</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ $p->buku->penulis }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Kategori</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ $p->buku->kategoriRelasi->nama_kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Tahun</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">2024</td>
                    </tr>
                </table>
            </div>
        </div>
        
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
                        <td class="table-value">{{ date('d F Y', strtotime($p->tanggal_pinjam)) }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Tanggal Kembali</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ date('d F Y', strtotime($p->tanggal_kembali)) }}</td>
                    </tr>
                    <tr>
                        <td class="table-label">Durasi</td>
                        <td class="table-dots">:</td>
                        <td class="table-value">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($p->tanggal_kembali)) }} Hari</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="status-badge" style="background:#d4edda;border-color:#28a745;">
            <span class="status-label">Status:</span>
            <span class="status-value" style="background:#28a745;color:white;">✓ DIKEMBALIKAN</span>
        </div>
        
        <div class="struk-footer">
            <div class="footer-divider"></div>
            <div class="footer-icon">✨</div>
            <p class="footer-title">Terima Kasih</p>
            <p class="footer-text">Buku telah berhasil dikembalikan</p>
            <p class="footer-text">Sampai jumpa lagi!</p>
            <div class="footer-divider"></div>
            <div class="print-info">
                <span>🖨️ Dicetak: {{ date('d/m/Y H:i') }}</span>
            </div>
            <div class="footer-brand">BacaYuk Library © 2024</div>
        </div>
    </div>
</div>
@endforeach

<script>
function printReceipt(id) {
    const printWindow = window.open('', '', 'height=800,width=600');
    const printContents = document.getElementById('struk-' + id).innerHTML;
    
    printWindow.document.write('<html><head><title>Bukti Pengembalian</title>');
    printWindow.document.write('<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">');
    printWindow.document.write('<style>');
    printWindow.document.write(`
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background: white; }
        .print-struk { width: 400px; margin: 0 auto; background: white; }
        .struk-header { background: linear-gradient(135deg, #16a085 0%, #0e8c73 100%); color: white; text-align: center; padding: 30px 25px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .check-icon { font-size: 50px; margin-bottom: 8px; font-weight: 300; }
        .struk-header h1 { font-size: 24px; font-weight: 700; margin: 8px 0 5px 0; letter-spacing: 2px; }
        .struk-header p { font-size: 13px; font-weight: 400; margin: 0; opacity: 0.95; }
        .struk-body { padding: 20px; color: #333; }
        .transaction-badge { text-align: center; padding: 12px; background: #f8f9fa; border-radius: 8px; margin-bottom: 15px; border: 2px dashed #16a085; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .badge-label { font-size: 9px; color: #999; font-weight: 600; letter-spacing: 1.5px; margin-bottom: 5px; }
        .badge-number { font-size: 24px; font-weight: 800; color: #16a085; letter-spacing: 2px; }
        .info-box-print { display: flex; gap: 8px; margin-bottom: 15px; }
        .info-item { flex: 1; background: #f8f9fa; padding: 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .info-icon { font-size: 18px; }
        .info-content { flex: 1; }
        .info-label { font-size: 8px; color: #999; margin-bottom: 2px; font-weight: 500; }
        .info-value { font-size: 11px; color: #333; font-weight: 600; }
        .detail-section { margin-bottom: 15px; border-left: 3px solid #16a085; padding-left: 12px; }
        .section-header { display: flex; align-items: center; gap: 6px; margin-bottom: 8px; }
        .section-icon { font-size: 14px; }
        .section-title { font-size: 9px; color: #16a085; font-weight: 700; letter-spacing: 1px; }
        .section-content { padding-left: 20px; }
        .content-main { font-size: 14px; font-weight: 700; color: #2c3e50; margin-bottom: 3px; }
        .content-sub { font-size: 11px; color: #7f8c8d; }
        .book-title { font-size: 13px; font-weight: 700; color: #2c3e50; margin-bottom: 8px; line-height: 1.3; }
        .detail-table { width: 100%; border-collapse: collapse; }
        .detail-table tr { line-height: 1.6; }
        .table-label { font-size: 10px; color: #7f8c8d; width: 35%; }
        .table-dots { font-size: 10px; color: #7f8c8d; width: 5%; text-align: center; }
        .table-value { font-size: 10px; color: #2c3e50; font-weight: 600; width: 60%; }
        .status-badge { text-align: center; padding: 10px; background: #d4edda; border-radius: 8px; margin-bottom: 15px; border: 2px solid #28a745; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .status-label { font-size: 10px; color: #155724; margin-right: 5px; }
        .status-value { font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 15px; background: #28a745; color: white; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .struk-footer { text-align: center; margin-top: 15px; padding-top: 15px; border-top: 2px dashed #e9ecef; }
        .footer-divider { height: 1px; background: #ddd; margin: 10px 0; }
        .footer-icon { font-size: 24px; margin-bottom: 8px; }
        .footer-title { font-size: 13px; font-weight: 700; color: #16a085; margin: 5px 0; }
        .footer-text { font-size: 10px; color: #7f8c8d; margin: 2px 0; line-height: 1.4; }
        .print-info { font-size: 9px; color: #999; margin-top: 10px; }
        .footer-brand { font-size: 8px; color: #bbb; margin-top: 8px; font-weight: 600; letter-spacing: 1px; }
    `);
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<div class="print-struk">');
    printWindow.document.write(printContents);
    printWindow.document.write('</div>');
    printWindow.document.write('</body></html>');
    
    printWindow.document.close();
    printWindow.focus();
    
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}
</script>

</body>
</html>
