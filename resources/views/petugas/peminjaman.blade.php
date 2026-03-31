<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Peminjaman | BacaYuk</title>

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

.content h1{
    margin-bottom:5px;
    color:#2c3e50;
    font-size:26px;
    font-weight:600;
}

/* ===== ALERT ===== */
.alert{
    background:#2ecc71;
    color:white;
    padding:12px 15px;
    border-radius:8px;
    margin:20px 0;
}

/* ===== SEARCH ===== */
.search-box{
    display:flex;
    gap:10px;
    margin:25px 0;
}

.search-box input{
    flex:1;
    padding:12px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

.search-box input:focus{
    border-color:#ff6a00;
    box-shadow:0 0 8px rgba(255,106,0,0.3);
}

.search-box button{
    padding:12px 20px;
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.search-box button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(0,0,0,0.15);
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
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

th{
    background:linear-gradient(135deg,#ff6a00,#ff944d);
    color:white;
    font-weight:bold;
}

tr:hover{
    background:#fff4ec;
}

/* ===== STATUS BADGE ===== */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    display:inline-block;
}

.status.pending{
    background:#fff3cd;
    color:#856404;
}

.status.disetujui{
    background:#d4edda;
    color:#155724;
}

.status.ditolak{
    background:#f8d7da;
    color:#721c24;
}

/* ===== ACTION BUTTONS ===== */
.action{
    display:flex;
    gap:6px;
    justify-content:center;
    flex-wrap:wrap;
}

.setuju-btn{
    background:#2ecc71;
    color:white;
    border:none;
    padding:7px 12px;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    font-size:12px;
    transition:0.3s;
}

.setuju-btn:hover{
    background:#27ae60;
    transform:scale(1.05);
}

.tolak-btn{
    background:#f39c12;
    color:white;
    border:none;
    padding:7px 12px;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    font-size:12px;
    transition:0.3s;
}

.tolak-btn:hover{
    background:#e67e22;
    transform:scale(1.05);
}

.delete-btn{
    background:#e74c3c;
    color:white;
    border:none;
    padding:7px 12px;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    font-size:12px;
    transition:0.3s;
}

.delete-btn:hover{
    background:#c0392b;
    transform:scale(1.05);
}

.empty{
    text-align:center;
    padding:20px;
    color:#999;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>BacaYuk</h2>
    <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
    <a href="{{ route('petugas.databuku') }}">Data Buku</a>
    <a href="{{ route('petugas.peminjaman') }}" class="active">Peminjaman</a>
    <a href="{{ route('petugas.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('petugas.ulasan') }}">Ulasan</a>
    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<div class="content">
    <h1>Data Peminjaman</h1>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('petugas.peminjaman') }}" class="search-box">
        <input type="text" name="search" placeholder="Cari nama user atau judul buku..." 
               value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Status</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $peminjaman)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $peminjaman->user->name ?? '-' }}</td>
                    <td>{{ $peminjaman->buku->judul ?? '-' }}</td>
                    <td>{{ date('d/m/Y', strtotime($peminjaman->tanggal_pinjam)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($peminjaman->tanggal_kembali)) }}</td>
                    <td>
                        @php
                            $statusPeminjaman = $peminjaman->status ?? 'pending';
                            
                            if ($statusPeminjaman == 'disetujui') {
                                $statusClass = 'disetujui';
                                $statusText = 'Disetujui';
                            } elseif ($statusPeminjaman == 'ditolak') {
                                $statusClass = 'ditolak';
                                $statusText = 'Ditolak';
                            } else {
                                $statusClass = 'pending';
                                $statusText = 'Pending';
                            }
                        @endphp
                        <span class="status {{ $statusClass }}">{{ $statusText }}</span>
                    </td>
                    <td>
                        <div class="action">
                            @if($peminjaman->status == 'pending' || $peminjaman->status == 'dipinjam' || !$peminjaman->status)
                                <form action="{{ route('petugas.peminjaman.setuju', $peminjaman->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    <button type="submit" class="setuju-btn">Setuju</button>
                                </form>
                                
                                <form action="{{ route('petugas.peminjaman.tolak', $peminjaman->id) }}" 
                                      method="POST" 
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin tolak peminjaman ini?')">
                                    @csrf
                                    <button type="submit" class="tolak-btn">Tolak</button>
                                </form>
                            @endif
                            
                            <form action="{{ route('petugas.peminjaman.delete', $peminjaman->id) }}" 
                                  method="POST" 
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin hapus data peminjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty">Belum ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
