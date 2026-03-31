<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'DejaVu Sans', 'Arial', sans-serif; 
            font-size: 10px;
            line-height: 1.5;
            color: #2d3748;
        }
        
        .container {
            padding: 15px;
        }
        
        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            border-radius: 8px;
            color: white;
        }
        
        .header h1 { 
            font-size: 24px;
            margin-bottom: 5px;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .header .subtitle {
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.95;
        }
        
        .header .date {
            font-size: 9px;
            margin-top: 5px;
            opacity: 0.85;
        }
        
        /* SUMMARY CARDS */
        .summary-section {
            margin-bottom: 20px;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
            margin-top: 10px;
            border-spacing: 8px;
        }
        
        .summary-row {
            display: table-row;
        }
        
        .summary-card {
            display: table-cell;
            width: 25%;
            padding: 15px 10px;
            background: linear-gradient(135deg, #fff5ec 0%, #ffedd5 100%);
            border: 2px solid #f97316;
            text-align: center;
            vertical-align: middle;
            border-radius: 6px;
        }
        
        .summary-label {
            font-size: 9px;
            color: #78350f;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        
        .summary-value {
            font-size: 26px;
            color: #f97316;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .summary-desc {
            font-size: 8px;
            color: #92400e;
            margin-top: 4px;
        }
        
        /* SECTION TITLE */
        .section-title {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            padding: 10px 15px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 12px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* TABLE */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 15px;
            font-size: 9px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        thead th { 
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            font-weight: bold;
            padding: 10px 8px;
            text-align: left;
            border: 1px solid #ea580c;
            font-size: 9px;
        }
        
        tbody td { 
            border: 1px solid #e5e7eb; 
            padding: 8px 6px;
            vertical-align: middle;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        tbody tr:hover {
            background-color: #fff5ec;
        }
        
        .text-center {
            text-align: center !important;
        }
        
        .text-right {
            text-align: right !important;
        }
        
        /* STATUS BADGE */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }
        
        .badge-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #f59e0b;
        }
        
        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }
        
        .badge-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #3b82f6;
        }
        
        /* INFO BOX */
        .info-box {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 12px;
            margin: 15px 0;
            font-size: 9px;
            border-radius: 4px;
        }
        
        .info-box strong {
            color: #1e40af;
        }
        
        /* STATS BOX */
        .stats-box {
            background: #f0fdf4;
            border: 2px solid #22c55e;
            padding: 12px;
            margin: 15px 0;
            border-radius: 6px;
            font-size: 9px;
        }
        
        .stats-box .stats-title {
            font-weight: bold;
            color: #166534;
            margin-bottom: 8px;
            font-size: 10px;
        }
        
        .stats-item {
            padding: 4px 0;
            border-bottom: 1px dashed #bbf7d0;
        }
        
        .stats-item:last-child {
            border-bottom: none;
        }
        
        /* HIGHLIGHT BOX */
        .highlight-box {
            background: #fff7ed;
            border: 2px solid #f97316;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            font-size: 9px;
            text-align: center;
        }
        
        .highlight-box strong {
            color: #ea580c;
            font-size: 10px;
        }
        
        /* FOOTER */
        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 3px solid #f97316;
            text-align: center;
            font-size: 8px;
            color: #6b7280;
        }
        
        .footer p {
            margin: 4px 0;
        }
        
        .footer .copyright {
            margin-top: 10px;
            color: #f97316;
            font-weight: bold;
            font-size: 9px;
        }
        
        /* PAGE BREAK */
        .page-break {
            page-break-after: always;
        }
        
        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 25px;
            color: #9ca3af;
            font-style: italic;
            background: #f9fafb;
            border-radius: 5px;
        }
        
        /* STOCK INDICATOR */
        .stock-high {
            color: #059669;
            font-weight: bold;
        }
        
        .stock-low {
            color: #dc2626;
            font-weight: bold;
        }
        
        .stock-medium {
            color: #f59e0b;
            font-weight: bold;
        }
        
        /* MINI STATS */
        .mini-stats {
            display: inline-block;
            background: #fef3c7;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 8px;
            color: #92400e;
            font-weight: bold;
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- HEADER -->
        <div class="header">
            <h1>📚 LAPORAN PERPUSTAKAAN</h1>
            <div class="subtitle">BacaYuk Library Management System</div>
            <div class="date">Periode: {{ date('d F Y, H:i') }} WIB</div>
        </div>

        <!-- SUMMARY STATISTICS -->
        <div class="summary-section">
            <div class="section-title">📊 RINGKASAN STATISTIK PERPUSTAKAAN</div>
            <div class="summary-grid">
                <div class="summary-row">
                    <div class="summary-card">
                        <div class="summary-label">Total Koleksi Buku</div>
                        <div class="summary-value">{{ $totalBuku }}</div>
                        <div class="summary-desc">Judul Buku</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Total Anggota</div>
                        <div class="summary-value">{{ $totalAnggota }}</div>
                        <div class="summary-desc">Terdaftar</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Sedang Dipinjam</div>
                        <div class="summary-value">{{ $totalBukuDipinjam }}</div>
                        <div class="summary-desc">Buku Aktif</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Stock Tersedia</div>
                        <div class="summary-value">{{ $sisaBuku }}</div>
                        <div class="summary-desc">Unit Buku</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- INFO BOX -->
        <div class="info-box">
            <strong>ℹ️ Informasi Laporan:</strong> Dokumen ini berisi data lengkap perpustakaan meliputi 
            peminjaman aktif (status: disetujui), koleksi buku dengan detail stock, dan daftar anggota 
            berdasarkan role. Laporan digenerate otomatis oleh sistem pada {{ date('d F Y, H:i:s') }} WIB.
        </div>

        <!-- PEMINJAMAN STATISTICS -->
        @if($peminjamans->count() > 0)
        <div class="stats-box">
            <div class="stats-title">📈 Statistik Peminjaman Aktif</div>
            <div class="stats-item">
                <strong>Total Peminjaman:</strong> {{ $peminjamans->count() }} transaksi aktif
            </div>
            <div class="stats-item">
                <strong>Peminjam Unik:</strong> {{ $peminjamByUser->count() }} anggota
            </div>
            <div class="stats-item">
                <strong>Rata-rata per Peminjam:</strong> {{ number_format($peminjamans->count() / max($peminjamByUser->count(), 1), 1) }} buku
            </div>
        </div>
        @endif

        <!-- DATA PEMINJAMAN -->
        <div class="section-title">📖 DATA PEMINJAMAN AKTIF (STATUS: DISETUJUI)</div>
        <table>
            <thead>
                <tr>
                    <th width="3%" class="text-center">No</th>
                    <th width="20%">Nama Peminjam</th>
                    <th width="25%">Judul Buku</th>
                    <th width="15%">Penulis</th>
                    <th width="10%">Kategori</th>
                    <th width="11%" class="text-center">Tgl Pinjam</th>
                    <th width="11%" class="text-center">Tgl Kembali</th>
                    <th width="5%" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($peminjamans as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $p->user->name ?? '-' }}</strong><br><small style="color: #6b7280;">{{ $p->user->email ?? '' }}</small></td>
                    <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                    <td>{{ $p->buku->penulis ?? '-' }}</td>
                    <td class="text-center">
                        <span class="badge badge-info">{{ $p->buku->kategoriRelasi->nama_kategori ?? '-' }}</span>
                    </td>
                    <td class="text-center">{{ date('d/m/Y', strtotime($p->tanggal_pinjam)) }}</td>
                    <td class="text-center">{{ date('d/m/Y', strtotime($p->tanggal_kembali)) }}</td>
                    <td class="text-center">
                        <span class="badge badge-success">Aktif</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        ✓ Tidak ada peminjaman aktif saat ini - Semua buku tersedia
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        @if($peminjamans->count() > 0)
        <div class="highlight-box">
            <strong>Total Peminjaman Aktif: {{ $peminjamans->count() }} buku</strong> | 
            Peminjam: {{ $peminjamByUser->count() }} anggota
        </div>
        @endif

        <!-- TOP BORROWERS -->
        @if($peminjamByUser->count() > 0)
        <div class="section-title">👥 ANGGOTA PEMINJAM PALING AKTIF</div>
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="35%">Nama Anggota</th>
                    <th width="45%">Email</th>
                    <th width="15%" class="text-center">Jumlah Pinjam</th>
                </tr>
            </thead>
            <tbody>
            @foreach($peminjamByUser->sortByDesc('count')->take(10) as $index => $data)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $data['user']->name }}</strong></td>
                    <td>{{ $data['user']->email }}</td>
                    <td class="text-center">
                        <span class="mini-stats">{{ $data['count'] }} buku</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif

        <!-- DETAIL PEMINJAM DAN BUKU -->
        @if($peminjamByUser->count() > 0)
        <div class="section-title">📋 DETAIL ANGGOTA DAN BUKU YANG DIPINJAM</div>
        
        @foreach($peminjamByUser->sortBy('user.name') as $index => $data)
        <div style="margin-bottom: 15px; background: #f9fafb; padding: 12px; border-left: 4px solid #f97316; border-radius: 5px;">
            <div style="margin-bottom: 8px;">
                <strong style="color: #f97316; font-size: 11px;">{{ $loop->iteration }}. {{ $data['user']->name }}</strong>
                <span style="color: #6b7280; font-size: 9px; margin-left: 10px;">({{ $data['user']->email }})</span>
                <span class="mini-stats" style="margin-left: 10px;">{{ $data['count'] }} buku</span>
            </div>
            <div style="font-size: 9px; color: #374151; padding-left: 15px;">
                <strong>Buku yang dipinjam:</strong>
                <ul style="margin: 5px 0 0 0; padding-left: 20px;">
                @foreach($data['books'] as $bookTitle)
                    <li style="margin: 3px 0;">{{ $bookTitle }}</li>
                @endforeach
                </ul>
            </div>
        </div>
        @endforeach
        
        <div class="highlight-box">
            <strong>Total Anggota Peminjam: {{ $peminjamByUser->count() }} orang</strong> | 
            Total Buku Dipinjam: {{ $peminjamans->count() }} buku
        </div>
        @endif

        <!-- PAGE BREAK -->
        <div class="page-break"></div>

        <!-- RIWAYAT PENGEMBALIAN -->
        <div class="section-title">📥 RIWAYAT PENGEMBALIAN BUKU</div>
        
        @if($pengembalians->count() > 0)
        <div class="info-box">
            <strong>ℹ️ Informasi:</strong> Berikut adalah daftar buku yang telah dikembalikan oleh anggota perpustakaan.
        </div>

        <table>
            <thead>
                <tr>
                    <th width="3%" class="text-center">No</th>
                    <th width="20%">Nama Anggota</th>
                    <th width="25%">Judul Buku</th>
                    <th width="15%">Penulis</th>
                    <th width="10%">Kategori</th>
                    <th width="11%" class="text-center">Tgl Pinjam</th>
                    <th width="11%" class="text-center">Tgl Kembali</th>
                    <th width="5%" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
            @foreach($pengembalians as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $p->user->name ?? '-' }}</strong><br><small style="color: #6b7280;">{{ $p->user->email ?? '' }}</small></td>
                    <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                    <td>{{ $p->buku->penulis ?? '-' }}</td>
                    <td class="text-center">
                        <span class="badge badge-info">{{ $p->buku->kategoriRelasi->nama_kategori ?? '-' }}</span>
                    </td>
                    <td class="text-center">{{ date('d/m/Y', strtotime($p->tanggal_pinjam)) }}</td>
                    <td class="text-center">{{ date('d/m/Y', strtotime($p->tanggal_kembali)) }}</td>
                    <td class="text-center">
                        <span class="badge badge-success">Kembali</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="highlight-box">
            <strong>Total Pengembalian: {{ $pengembalians->count() }} buku</strong> telah dikembalikan
        </div>

        <!-- DETAIL PENGEMBALIAN BY USER -->
        @if($pengembalianByUser->count() > 0)
        <div class="section-title">📋 DETAIL ANGGOTA DAN BUKU YANG DIKEMBALIKAN</div>
        
        @foreach($pengembalianByUser->sortBy('user.name') as $index => $data)
        <div style="margin-bottom: 15px; background: #f0fdf4; padding: 12px; border-left: 4px solid #22c55e; border-radius: 5px;">
            <div style="margin-bottom: 8px;">
                <strong style="color: #22c55e; font-size: 11px;">{{ $loop->iteration }}. {{ $data['user']->name }}</strong>
                <span style="color: #6b7280; font-size: 9px; margin-left: 10px;">({{ $data['user']->email }})</span>
                <span class="mini-stats" style="margin-left: 10px; background: #d1fae5; color: #065f46;">{{ $data['count'] }} buku</span>
            </div>
            <div style="font-size: 9px; color: #374151; padding-left: 15px;">
                <strong>Buku yang dikembalikan:</strong>
                <ul style="margin: 5px 0 0 0; padding-left: 20px;">
                @foreach($data['books'] as $bookTitle)
                    <li style="margin: 3px 0;">{{ $bookTitle }}</li>
                @endforeach
                </ul>
            </div>
        </div>
        @endforeach
        
        <div class="highlight-box" style="background: #f0fdf4; border-color: #22c55e;">
            <strong style="color: #22c55e;">Total Anggota yang Mengembalikan: {{ $pengembalianByUser->count() }} orang</strong> | 
            Total Buku Dikembalikan: {{ $pengembalians->count() }} buku
        </div>
        @endif
        @else
        <div class="empty-state">
            ℹ️ Belum ada riwayat pengembalian buku
        </div>
        @endif

        <!-- PAGE BREAK -->
        <div class="page-break"></div>

        <!-- DATA BUKU -->
        <div class="section-title">📚 DATA KOLEKSI BUKU PERPUSTAKAAN</div>
        
        <!-- BOOK STATISTICS BY CATEGORY -->
        @if($bukuByKategori->count() > 0)
        <div class="stats-box">
            <div class="stats-title">📊 Distribusi Buku per Kategori</div>
            @foreach($bukuByKategori->sortByDesc('count')->take(5) as $kategori => $data)
            <div class="stats-item">
                <strong>{{ $kategori ?: 'Tanpa Kategori' }}:</strong> 
                {{ $data['count'] }} judul ({{ $data['stock'] }} unit stock)
            </div>
            @endforeach
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th width="3%" class="text-center">No</th>
                    <th width="32%">Judul Buku</th>
                    <th width="18%">Penulis</th>
                    <th width="15%">Penerbit</th>
                    <th width="7%" class="text-center">Tahun</th>
                    <th width="7%" class="text-center">Stock</th>
                    <th width="10%">Kategori</th>
                    <th width="8%" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
            @foreach($bukus as $index => $buku)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $buku->judul }}</strong></td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->penerbit }}</td>
                    <td class="text-center">{{ $buku->tahun_terbit }}</td>
                    <td class="text-center">
                        <strong class="{{ $buku->stock > 5 ? 'stock-high' : ($buku->stock > 0 ? 'stock-medium' : 'stock-low') }}">
                            {{ $buku->stock }}
                        </strong>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $buku->kategoriRelasi->nama_kategori ?? '-' }}</span>
                    </td>
                    <td class="text-center">
                        @if($buku->stock > 5)
                            <span class="badge badge-success">Tersedia</span>
                        @elseif($buku->stock > 0)
                            <span class="badge badge-warning">Terbatas</span>
                        @else
                            <span class="badge badge-danger">Habis</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="highlight-box">
            <strong>Total Koleksi: {{ $bukus->count() }} judul buku</strong> | 
            Total Stock: {{ $bukus->sum('stock') }} unit | 
            Tersedia: {{ $sisaBuku }} unit
        </div>

        <!-- PAGE BREAK -->
        <div class="page-break"></div>

        <!-- DATA ANGGOTA -->
        <div class="section-title">👥 DATA ANGGOTA PERPUSTAKAAN</div>
        
        <div class="stats-box">
            <div class="stats-title">📊 Distribusi Anggota Berdasarkan Role</div>
            <div class="stats-item">
                <strong>Administrator:</strong> {{ $totalAdmin }} orang 
                <span class="badge badge-danger">Admin</span>
            </div>
            <div class="stats-item">
                <strong>Petugas Perpustakaan:</strong> {{ $totalPetugas }} orang 
                <span class="badge badge-warning">Petugas</span>
            </div>
            <div class="stats-item">
                <strong>Anggota/User:</strong> {{ $totalUser }} orang 
                <span class="badge badge-success">User</span>
            </div>
            <div class="stats-item" style="border-top: 2px solid #22c55e; margin-top: 8px; padding-top: 8px;">
                <strong>TOTAL ANGGOTA:</strong> {{ $totalAnggota }} orang terdaftar
            </div>
        </div>

        <!-- ADMIN TABLE -->
        @if($admins->count() > 0)
        <div style="margin-top: 15px; font-size: 10px; font-weight: bold; color: #dc2626;">
            🔐 Administrator ({{ $admins->count() }})
        </div>
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="40%">Nama Lengkap</th>
                    <th width="45%">Email</th>
                    <th width="10%" class="text-center">Role</th>
                </tr>
            </thead>
            <tbody>
            @foreach($admins as $index => $user)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">
                        <span class="badge badge-danger">Admin</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif

        <!-- PETUGAS TABLE -->
        @if($petugas->count() > 0)
        <div style="margin-top: 15px; font-size: 10px; font-weight: bold; color: #f59e0b;">
            👨‍💼 Petugas Perpustakaan ({{ $petugas->count() }})
        </div>
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="40%">Nama Lengkap</th>
                    <th width="45%">Email</th>
                    <th width="10%" class="text-center">Role</th>
                </tr>
            </thead>
            <tbody>
            @foreach($petugas as $index => $user)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">
                        <span class="badge badge-warning">Petugas</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif

        <!-- MEMBERS TABLE -->
        @if($users->count() > 0)
        <div style="margin-top: 15px; font-size: 10px; font-weight: bold; color: #059669;">
            📖 Anggota/User ({{ $users->count() }})
        </div>
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="40%">Nama Lengkap</th>
                    <th width="45%">Email</th>
                    <th width="10%" class="text-center">Role</th>
                </tr>
            </thead>
            <tbody>
            @foreach($users as $index => $user)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">
                        <span class="badge badge-success">User</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif

        <!-- FOOTER -->
        <div class="footer">
            <p><strong>BacaYuk Library Management System</strong></p>
            <p>Sistem Informasi Perpustakaan Digital</p>
            <p>Laporan ini digenerate secara otomatis oleh sistem</p>
            <p>Dicetak pada: {{ date('d F Y, H:i:s') }} WIB</p>
            <p class="copyright">© {{ date('Y') }} BacaYuk Library. All rights reserved.</p>
        </div>

    </div>
</body>
</html>
