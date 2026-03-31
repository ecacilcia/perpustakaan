<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AdminPetugasController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserPinjamController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AdminUlasanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UlasanController;

// ================= LANDING =================
Route::get('/', function () {
    return view('landing');
})->name('index');

// ================= LOGIN =================
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        if (Auth::user()->role == 'admin') {
            return redirect('/admin');
        } elseif (Auth::user()->role == 'petugas') {
            return redirect('/petugas');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah'
    ]);
})->name('login.process');

// ================= REGISTER =================
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user'
    ]);

    Auth::login($user);

    return redirect()->route('user.dashboard');
});



// ================= USER =================
Route::middleware('auth')->group(function () {

    // dashboard user
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])
        ->name('user.dashboard');

    // 📚 daftar buku
    Route::get('/user/daftarbuku', [UserPinjamController::class, 'index'])
        ->name('user.daftarbuku');

    // 📌 halaman konfirmasi pinjam
    Route::get('/user/pinjam/{id}', [UserPinjamController::class, 'formPinjam'])
        ->name('pinjam.form');

    // 📌 simpan pinjaman
    Route::post('/user/pinjam/{id}', [UserPinjamController::class, 'store'])
        ->name('pinjam.store');

    // 📌 halaman konfirmasi peminjaman
    Route::get('/user/konfirmasi/{id}', [UserPinjamController::class, 'konfirmasi'])
        ->name('user.konfirmasi');

    // 📚 buku yang sedang dipinjam
    Route::get('/user/bukudipinjam', [UserPinjamController::class, 'bukuDipinjam'])
        ->name('user.bukudipinjam');

    // 📋 status peminjaman
    Route::get('/user/statuspeminjaman', [UserPinjamController::class, 'statusPeminjaman'])
        ->name('user.statuspeminjaman');

    // 📋 riwayat pengembalian
    Route::get('/user/riwayatpengembalian', [UserPinjamController::class, 'riwayatPengembalian'])
        ->name('user.riwayatpengembalian');

    // 👤 edit profil
    Route::get('/user/editprofil', [UserController::class, 'editProfil'])
        ->name('user.editprofil');

    Route::put('/user/editprofil', [UserController::class, 'updateProfil'])
        ->name('user.updateprofil');

    // ⭐ ulasan
    Route::get('/user/ulasan', [UlasanController::class, 'index'])
        ->name('user.ulasan');

    Route::get('/user/ulasan/create', [UlasanController::class, 'create'])
        ->name('user.ulasan.create');

    Route::post('/user/ulasan', [UlasanController::class, 'store'])
        ->name('user.ulasan.store');

    Route::delete('/user/ulasan/{id}', [UlasanController::class, 'destroy'])
        ->name('user.ulasan.delete');

    // 🔁 kembalikan buku
    Route::post('/user/kembalikan/{id}', [UserPinjamController::class, 'kembalikan'])
        ->name('user.kembalikan');

    // ❤️ favorit
    Route::get('/user/favorit', [App\Http\Controllers\FavoritController::class, 'index'])
        ->name('user.favorit');

    Route::post('/user/favorit', [App\Http\Controllers\FavoritController::class, 'store'])
        ->name('user.favorit.store');

    Route::delete('/user/favorit/{id}', [App\Http\Controllers\FavoritController::class, 'destroy'])
        ->name('user.favorit.delete');

});





// ================= ADMIN =================
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/admin/databuku', [BukuController::class, 'index'])
    ->name('admin.databuku');

Route::get('/admin/tambahbuku', [BukuController::class, 'create'])
    ->name('admin.tambahbuku');

Route::post('/admin/tambahbuku', [BukuController::class, 'store']);

Route::get('/admin/editbuku/{id}', [BukuController::class, 'edit'])
    ->name('admin.editbuku');

Route::put('/admin/editbuku/{id}', [BukuController::class, 'update'])
    ->name('admin.updatebuku');

Route::delete('/admin/hapusbuku/{id}', [BukuController::class, 'destroy'])
    ->name('admin.hapusbuku');

// Data Petugas
Route::get('/admin/petugas', [AdminPetugasController::class, 'index'])
    ->name('admin.petugas');

Route::get('/admin/petugas/create', [AdminPetugasController::class, 'create'])
    ->name('admin.petugas.create');

Route::post('/admin/petugas', [AdminPetugasController::class, 'store'])
    ->name('admin.petugas.store');

Route::get('/admin/petugas/{id}/edit', [AdminPetugasController::class, 'edit'])
    ->name('admin.petugas.edit');

Route::put('/admin/petugas/{id}', [AdminPetugasController::class, 'update'])
    ->name('admin.petugas.update');

Route::delete('/admin/petugas/{id}', [AdminPetugasController::class, 'destroy'])
    ->name('admin.petugas.delete');

// Data User
Route::get('/admin/user', [AdminUserController::class, 'index'])
    ->name('admin.user');

Route::delete('/admin/user/{id}', [AdminUserController::class, 'destroy'])
    ->name('admin.user.delete');

Route::get('/admin/generate_laporan', [DashboardController::class, 'generatePDF'])
    ->name('generate_laporan');

Route::get('/admin/kategori', [KategoriController::class, 'index'])
    ->name('admin.kategori');

Route::get('/admin/kategori/create', [KategoriController::class, 'create'])
    ->name('admin.kategori.create');

Route::post('/admin/kategori', [KategoriController::class, 'store'])
    ->name('admin.kategori.store');

Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])
    ->name('admin.kategori.delete');

    

Route::get('/admin/ulasan', [AdminUlasanController::class, 'index'])
    ->name('admin.ulasan');

Route::delete('/admin/ulasan/{id}', [AdminUlasanController::class, 'destroy'])
    ->name('admin.ulasan.delete');

Route::get('/admin/peminjaman', [PeminjamanController::class, 'index'])
    ->name('admin.peminjaman');

Route::post('/admin/peminjaman/{id}/setuju', [PeminjamanController::class, 'setuju'])
    ->name('admin.peminjaman.setuju');

Route::post('/admin/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak'])
    ->name('admin.peminjaman.tolak');

Route::delete('/admin/peminjaman/{id}', [PeminjamanController::class, 'destroy'])
    ->name('admin.peminjaman.delete');

Route::get('/admin/pengembalian', [PengembalianController::class, 'index'])
    ->name('admin.pengembalian');

Route::post('/admin/pengembalian/{id}/konfirmasi', [PengembalianController::class, 'konfirmasi'])
    ->name('admin.pengembalian.konfirmasi');

Route::post('/admin/pengembalian/{id}/kembalikan', [PengembalianController::class, 'kembalikan'])
    ->name('admin.pengembalian.kembalikan');

Route::delete('/admin/pengembalian/{id}', [PengembalianController::class, 'destroy'])
    ->name('admin.pengembalian.delete');


// ================= PETUGAS =================
Route::get('/petugas', [PetugasController::class, 'dashboard'])
    ->name('petugas.dashboard');

Route::get('/petugas/databuku', [PetugasController::class, 'databuku'])
    ->name('petugas.databuku');

Route::get('/petugas/peminjaman', [PetugasController::class, 'peminjaman'])
    ->name('petugas.peminjaman');

Route::post('/petugas/peminjaman/{id}/setuju', [PetugasController::class, 'setujuPeminjaman'])
    ->name('petugas.peminjaman.setuju');

Route::post('/petugas/peminjaman/{id}/tolak', [PetugasController::class, 'tolakPeminjaman'])
    ->name('petugas.peminjaman.tolak');

Route::delete('/petugas/peminjaman/{id}', [PetugasController::class, 'hapusPeminjaman'])
    ->name('petugas.peminjaman.delete');

Route::get('/petugas/pengembalian', [PetugasController::class, 'pengembalian'])
    ->name('petugas.pengembalian');

Route::post('/petugas/pengembalian/{id}/konfirmasi', [PetugasController::class, 'konfirmasiPengembalian'])
    ->name('petugas.pengembalian.konfirmasi');

Route::post('/petugas/pengembalian/{id}/kembalikan', [PetugasController::class, 'kembalikanBuku'])
    ->name('petugas.pengembalian.kembalikan');

Route::delete('/petugas/pengembalian/{id}', [PetugasController::class, 'hapusPengembalian'])
    ->name('petugas.pengembalian.delete');

Route::get('/petugas/ulasan', [PetugasController::class, 'ulasan'])
    ->name('petugas.ulasan');

Route::get('/edit-profile', function () {
    return view('profile.edit-profile');
})->name('edit-profile');
