<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pinjam | BacaYuk Library</title>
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
            max-width:700px;
            margin:0 auto;
            padding:40px 20px;
        }

        .page-header{
            text-align:center;
            color:white;
            margin-bottom:40px;
        }

        .page-header h1{
            font-size:42px;
            font-weight:700;
            margin-bottom:10px;
            text-shadow:2px 2px 4px rgba(0,0,0,0.2);
        }

        .page-header p{
            font-size:16px;
            opacity:0.9;
        }

        /* CARD */
        .card{
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        /* BOOK PREVIEW */
        .book-preview{
            text-align:center;
            margin-bottom:30px;
        }

        .book-preview img{
            width:200px;
            height:280px;
            object-fit:cover;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .no-image{
            width:200px;
            height:280px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            background:linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            border-radius:15px;
            color:white;
            margin:0 auto;
            font-size:60px;
        }

        .no-image span{
            font-size:16px;
            margin-top:10px;
        }

        /* BOOK INFO */
        .book-info{
            background:#f8f9fa;
            padding:20px;
            border-radius:12px;
            margin-bottom:25px;
        }

        .info-item{
            display:flex;
            justify-content:space-between;
            padding:10px 0;
            border-bottom:1px solid #e9ecef;
        }

        .info-item:last-child{
            border-bottom:none;
        }

        .info-label{
            font-weight:600;
            color:#7f8c8d;
        }

        .info-value{
            font-weight:600;
            color:#2c3e50;
        }

        /* FORM */
        .form-group{
            margin-bottom:20px;
        }

        .form-group label{
            display:block;
            font-weight:600;
            color:#2c3e50;
            margin-bottom:8px;
            font-size:15px;
        }

        input[type="date"]{
            width:100%;
            padding:12px 15px;
            border:2px solid #e9ecef;
            border-radius:10px;
            font-size:15px;
            font-family:'Poppins', sans-serif;
            transition:.3s;
        }

        input[type="date"]:focus{
            outline:none;
            border-color:#f97316;
            box-shadow:0 0 0 3px rgba(249, 115, 22, 0.1);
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
            font-family:'Poppins', sans-serif;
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
            text-decoration:none;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .btn-secondary:hover{
            background:#bdc3c7;
        }

        /* ALERT */
        .alert{
            padding:15px 20px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:14px;
        }

        .alert-info{
            background:#d1ecf1;
            color:#0c5460;
            border-left:4px solid #17a2b8;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 BacaYuk Library</div>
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

<div class="container">
    <div class="page-header">
        <h1>📚 Konfirmasi Peminjaman</h1>
        <p>Lengkapi data peminjaman buku Anda</p>
    </div>

    <div class="card">
        <!-- FOTO BUKU -->
        <div class="book-preview">
            @if($buku->foto)
                <img src="{{ asset('storage/'.$buku->foto) }}" alt="{{ $buku->judul }}">
            @else
                <div class="no-image">
                    📚
                    <span>No Cover</span>
                </div>
            @endif
        </div>

        <!-- INFO BUKU -->
        <div class="book-info">
            <div class="info-item">
                <span class="info-label">📖 Judul Buku</span>
                <span class="info-value">{{ $buku->judul }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">✍️ Penulis</span>
                <span class="info-value">{{ $buku->penulis }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">🏷️ Kategori</span>
                <span class="info-value">{{ $buku->kategoriRelasi->nama_kategori ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">📦 Stok Tersedia</span>
                <span class="info-value">{{ $buku->stock }} Buku</span>
            </div>
        </div>

        <div class="alert alert-info">
            ℹ️ Durasi peminjaman standar adalah 7 hari. Anda dapat mengubah tanggal sesuai kebutuhan.
        </div>

        <!-- FORM -->
        <form action="{{ route('pinjam.store', $buku->id) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="tanggal_pinjam">📅 Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                       value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_kembali">📅 Tanggal Pengembalian</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                       value="{{ date('Y-m-d', strtotime('+7 days')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    ✓ Konfirmasi Pinjam
                </button>
                <a href="{{ route('user.daftarbuku') }}" class="btn btn-secondary">
                    ← Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const tanggalPinjam = document.getElementById('tanggal_pinjam');
    const tanggalKembali = document.getElementById('tanggal_kembali');

    tanggalPinjam.addEventListener('change', function() {
        let date = new Date(this.value);
        date.setDate(date.getDate() + 7);

        let yyyy = date.getFullYear();
        let mm = String(date.getMonth() + 1).padStart(2, '0');
        let dd = String(date.getDate()).padStart(2, '0');

        tanggalKembali.value = `${yyyy}-${mm}-${dd}`;
    });
</script>

</body>
</html>


<script>
    const tanggalPinjam = document.getElementById('tanggal_pinjam');
    const tanggalKembali = document.getElementById('tanggal_kembali');

    // Auto update tanggal kembali ketika tanggal pinjam berubah
    tanggalPinjam.addEventListener('change', function() {
        let date = new Date(this.value);
        date.setDate(date.getDate() + 7);

        let yyyy = date.getFullYear();
        let mm = String(date.getMonth() + 1).padStart(2, '0');
        let dd = String(date.getDate()).padStart(2, '0');

        tanggalKembali.value = `${yyyy}-${mm}-${dd}`;
        tanggalKembali.min = this.value;
    });

    // Set min date untuk tanggal kembali saat load
    tanggalKembali.min = tanggalPinjam.value;
</script>

</body>
</html>
