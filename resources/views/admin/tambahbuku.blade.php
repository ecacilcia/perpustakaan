<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | BacaYuk</title>

    <style>
        :root {
            --primary: #ff6a00;
            --bg: #f4f4f4;
            --text: #333;
            --muted: #777;
            --card: #ffffff;
            --radius: 14px;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, Helvetica, sans-serif; }
        body { background-color: var(--bg); color: var(--text); }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed; left:0; top:0; width:240px; height:100vh; background-color: var(--primary); padding:20px;
        }
        .sidebar h2 { color:white; text-align:center; margin-bottom:30px; }
        .sidebar a { display:block; padding:12px 15px; margin-bottom:10px; color:white; text-decoration:none; border-radius:10px; transition:.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.25); font-weight:bold; }
        .sidebar .logout { position:absolute; bottom:20px; left:20px; right:20px; background:white; color: var(--primary); text-align:center; font-weight:bold; }

        /* ===== CONTENT ===== */
        .content { margin-left:240px; padding:32px; }
        .header { margin-bottom:24px; }
        .header h1 { font-size:26px; }

        /* ===== FORM CARD ===== */
        .form-box { background-color: var(--card); padding:28px; border-radius: var(--radius); box-shadow:0 10px 25px rgba(0,0,0,0.08); max-width:820px; animation:fade 0.4s ease; }
        @keyframes fade { from{opacity:0; transform:translateY(8px);} to{opacity:1; transform:translateY(0);} }

        .form-grid { display:grid; grid-template-columns: repeat(2,1fr); gap:18px; }
        .form-group { display:flex; flex-direction:column; }
        .form-group.full { grid-column: span 2; }
        label { font-weight:bold; margin-bottom:6px; font-size:14px; }
        input, select { padding:12px 14px; border-radius:10px; border:1px solid #ddd
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | BacaYuk</title>

    <style>
        :root {
            --primary: #ff6a00;
            --bg: #f4f4f4;
            --text: #333;
            --muted: #777;
            --card: #ffffff;
            --radius: 14px;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, Helvetica, sans-serif; }
        body { background-color: var(--bg); color: var(--text); }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed; left:0; top:0; width:240px; height:100vh; background-color: var(--primary); padding:20px;
        }
        .sidebar h2 { color:white; text-align:center; margin-bottom:30px; }
        .sidebar a { display:block; padding:12px 15px; margin-bottom:10px; color:white; text-decoration:none; border-radius:10px; transition:.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.25); font-weight:bold; }
        .sidebar .logout { position:absolute; bottom:20px; left:20px; right:20px; background:white; color: var(--primary); text-align:center; font-weight:bold; }

        /* ===== CONTENT ===== */
        .content { margin-left:240px; padding:32px; }
        .header { margin-bottom:24px; }
        .header h1 { font-size:26px; }

        /* ===== FORM CARD ===== */
        .form-box { background-color: var(--card); padding:28px; border-radius: var(--radius); box-shadow:0 10px 25px rgba(0,0,0,0.08); max-width:820px; animation:fade 0.4s ease; }
        @keyframes fade { from{opacity:0; transform:translateY(8px);} to{opacity:1; transform:translateY(0);} }

        .form-grid { display:grid; grid-template-columns: repeat(2,1fr); gap:18px; }
        .form-group { display:flex; flex-direction:column; }
        .form-group.full { grid-column: span 2; }
        label { font-weight:bold; margin-bottom:6px; font-size:14px; }
        input, select { padding:12px 14px; border-radius:10px; border:1px solid #ddd; font-size:14px; transition:.2s; }
        input:focus, select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,106,0,0.2); }
        input[type="file"] { padding:9px; }

        /* ===== BUTTON ===== */
        .actions { margin-top:24px; display:flex; gap:12px; }
        .btn { background-color: var(--primary); color:white; padding:12px 22px; border:none; border-radius:10px; cursor:pointer; font-weight:bold; text-decoration:none; transition:.2s; }
        .btn:hover { transform: translateY(-1px); box-shadow:0 6px 14px rgba(255,106,0,0.35); }
        .btn-back { background-color:#e0e0e0; color:#333; }

        /* ===== ERROR ===== */
        .error { background:#ffecec; color:#b30000; padding:14px; border-radius:10px; margin-bottom:18px; font-size:14px; }
        .error ul { padding-left:18px; }

        @media (max-width:900px) {
            .form-grid { grid-template-columns:1fr; }
            .form-group.full { grid-column: span 1; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>BacaYuk</h2>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.databuku') }}" class="active">Data Buku</a>
    <a href="{{ route('admin.kategori') }}">Kategori Buku</a>
    <a href="{{ route('admin.petugas') }}">Data Petugas</a>
    <a href="{{ route('admin.user') }}">Data User</a>
    <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
    <a href="{{ route('admin.pengembalian') }}">Pengembalian</a>
    <a href="{{ route('admin.ulasan') }}">Ulasan</a>
    <a href="{{ route('index') }}" class="logout">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="header">
        <h1>Tambah Buku</h1>
    </div>

    <div class="form-box">

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.tambahbuku') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" placeholder="Masukkan judul buku" required>
                </div>

                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" name="penulis" placeholder="Masukkan nama penulis" required>
                </div>

                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" placeholder="Masukkan nama penerbit" required>
                </div>

                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" placeholder="Misal: 2023" min="1000" max="2099" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Stock / Jumlah Buku</label>
                    <input type="number" name="stock" placeholder="Jumlah buku tersedia" min="0" required>
                </div>

                <div class="form-group full">
                    <label>Foto Buku</label>
                    <input type="file" name="foto" accept="image/*">
                </div>
            </div>

           <div class="actions">
               <button type="submit" class="btn">💾 Simpan Buku</button>
               <a href="{{ route('admin.databuku') }}" class="btn btn-back">← Kembali</a>
           </div>

        </form>
    </div>

</div>

</body>
</html>
