<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ulasan | BacaYuk Library</title>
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
        .container{max-width:700px;margin:0 auto;padding:40px 20px;}
        .page-header{text-align:center;color:white;margin-bottom:40px;}
        .page-header h1{font-size:48px;font-weight:700;margin-bottom:10px;text-shadow:2px 2px 4px rgba(0,0,0,0.2);}
        .page-header p{font-size:18px;opacity:0.9;}
        .form-card{background:white;padding:40px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.15);}
        .alert{padding:15px 20px;border-radius:10px;margin-bottom:25px;background:#f8d7da;color:#721c24;border-left:5px solid #dc3545;}
        .form-group{margin-bottom:25px;}
        label{display:block;margin-bottom:10px;color:#2c3e50;font-weight:600;font-size:15px;}
        select,textarea{width:100%;padding:15px;border:2px solid #ecf0f1;border-radius:12px;font-size:15px;font-family:'Poppins',sans-serif;transition:.3s;}
        select:focus,textarea:focus{outline:none;border-color:#667eea;box-shadow:0 0 10px rgba(102,126,234,0.2);}
        textarea{resize:vertical;min-height:150px;}
        .rating-input{display:flex;gap:10px;flex-direction:row-reverse;justify-content:flex-end;align-items:center;}
        .rating-input input{display:none;}
        .rating-input label{font-size:50px;cursor:pointer;color:#ddd;transition:.2s;line-height:1;}
        .rating-input label:hover{transform:scale(1.1);}
        .rating-input input:checked ~ label{color:#ffc107;}
        .rating-input:not(:hover) input:checked ~ label{color:#ffc107;}
        .rating-input:hover label:hover,
        .rating-input:hover label:hover ~ label{color:#ffc107;}
        .rating-text{margin-left:15px;font-size:18px;font-weight:600;color:#2c3e50;min-width:120px;}
        .btn-group{display:flex;gap:15px;margin-top:30px;}
        .btn{flex:1;padding:15px;border:none;border-radius:12px;font-weight:600;font-size:16px;cursor:pointer;transition:.3s;text-decoration:none;text-align:center;}
        .btn-primary{background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);color:white;}
        .btn-primary:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4);}
        .btn-secondary{background:#95a5a6;color:white;}
        .btn-secondary:hover{background:#7f8c8d;}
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
        <h1>✏️ Tambah Ulasan</h1>
        <p>Berikan ulasan untuk buku yang sudah Anda baca</p>
    </div>

    <div class="form-card">
        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    • {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('user.ulasan.store') }}" method="POST">
            @csrf

            @if($bukus->isEmpty())
                <div style="text-align:center;padding:40px 20px;color:#7f8c8d;">
                    <div style="font-size:60px;margin-bottom:20px;">📚</div>
                    <h3 style="color:#2c3e50;margin-bottom:10px;">Tidak Ada Buku untuk Diulas</h3>
                    <p>Anda sudah memberikan ulasan untuk semua buku yang pernah dipinjam.</p>
                    <a href="{{ route('user.riwayatpengembalian') }}" class="btn btn-primary" style="display:inline-block;margin-top:20px;text-decoration:none;">
                        Kembali ke Riwayat
                    </a>
                </div>
            @else
            <div class="form-group">
                <label for="buku_id">📚 Pilih Buku</label>
                <select id="buku_id" name="buku_id" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->id }}" 
                            {{ (old('buku_id') == $buku->id || request('buku_id') == $buku->id) ? 'selected' : '' }}>
                            {{ $buku->judul }} - {{ $buku->penulis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>⭐ Rating</label>
                <div style="display:flex;align-items:center;">
                    <div class="rating-input" id="rating-stars">
                        <input type="radio" id="star5" name="rating" value="5" {{ old('rating') == 5 ? 'checked' : '' }} required>
                        <label for="star5" title="5 Bintang">⭐</label>
                        
                        <input type="radio" id="star4" name="rating" value="4" {{ old('rating') == 4 ? 'checked' : '' }}>
                        <label for="star4" title="4 Bintang">⭐</label>
                        
                        <input type="radio" id="star3" name="rating" value="3" {{ old('rating') == 3 ? 'checked' : '' }}>
                        <label for="star3" title="3 Bintang">⭐</label>
                        
                        <input type="radio" id="star2" name="rating" value="2" {{ old('rating') == 2 ? 'checked' : '' }}>
                        <label for="star2" title="2 Bintang">⭐</label>
                        
                        <input type="radio" id="star1" name="rating" value="1" {{ old('rating') == 1 ? 'checked' : '' }}>
                        <label for="star1" title="1 Bintang">⭐</label>
                    </div>
                    <span class="rating-text" id="rating-text">Pilih rating</span>
                </div>
            </div>

            <div class="form-group">
                <label for="isi_ulasan">📝 Ulasan</label>
                <textarea id="isi_ulasan" name="isi_ulasan" placeholder="Tulis ulasan Anda tentang buku ini..." required>{{ old('isi_ulasan') }}</textarea>
            </div>

            <div class="btn-group">
                <a href="{{ route('user.riwayatpengembalian') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Ulasan</button>
            </div>
            @endif
        </form>
    </div>
</div>

<script>
    // Rating stars interaction
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const ratingText = document.getElementById('rating-text');
    
    const ratingLabels = {
        1: '⭐ Sangat Buruk',
        2: '⭐⭐ Buruk',
        3: '⭐⭐⭐ Cukup',
        4: '⭐⭐⭐⭐ Bagus',
        5: '⭐⭐⭐⭐⭐ Sangat Bagus'
    };
    
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            ratingText.textContent = ratingLabels[this.value];
            ratingText.style.color = '#ffc107';
        });
    });
    
    // Set initial text if rating already selected (from old input)
    const checkedRating = document.querySelector('input[name="rating"]:checked');
    if (checkedRating) {
        ratingText.textContent = ratingLabels[checkedRating.value];
        ratingText.style.color = '#ffc107';
    }
</script>

</body>
</html>
