<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman; // pastikan ada model Peminjaman
use Barryvdh\DomPDF\Facade\Pdf;


class DashboardController extends Controller
{
    public function index()
{
    $totalBuku = Buku::count();
    $totalAnggota = User::count();

    // Jangan pakai SoftDeletes kalau kolom deleted_at tidak ada
    $totalPeminjaman = Peminjaman::count(); 

    $bukuTersedia = Buku::sum('stok');

    return view('admin.dashboard', compact(
        'totalBuku',
        'totalAnggota',
        'totalPeminjaman',
        'bukuTersedia'
    ));
}

public function generatePDF()
{
    $bukus = Buku::with('kategori')->get();
    
    // Pisahkan user berdasarkan role
    $admins = User::where('role', 'admin')->get();
    $petugas = User::where('role', 'petugas')->get();
    $users = User::where('role', 'user')->get();
    
    // Ambil data peminjaman dengan relasi user dan buku
    $peminjamans = Peminjaman::with(['user', 'buku.kategori'])
        ->where('status', 'disetujui')
        ->get();
    
    // Ambil data pengembalian (status dikembalikan)
    $pengembalians = Peminjaman::with(['user', 'buku.kategori'])
        ->where('status', 'dikembalikan')
        ->get();

    $totalBuku = $bukus->count();
    $totalAdmin = $admins->count();
    $totalPetugas = $petugas->count();
    $totalUser = $users->count();
    $totalAnggota = $totalAdmin + $totalPetugas + $totalUser;
    $totalPeminjaman = $peminjamans->count();
    
    // Hitung total stock semua buku
    $totalStock = $bukus->sum('stock');
    
    // Hitung total buku yang sedang dipinjam (status disetujui)
    $totalBukuDipinjam = $peminjamans->count();
    
    // Hitung sisa stock tersedia
    $sisaBuku = $totalStock - $totalBukuDipinjam;
    
    // Group peminjaman by user untuk statistik (hanya role 'user')
    $peminjamByUser = $peminjamans->filter(function($item) {
        return $item->user && $item->user->role === 'user';
    })->groupBy('user_id')->map(function($items) {
        return [
            'user' => $items->first()->user,
            'count' => $items->count(),
            'books' => $items->pluck('buku.judul')->toArray()
        ];
    });
    
    // Group pengembalian by user untuk statistik (hanya role 'user')
    $pengembalianByUser = $pengembalians->filter(function($item) {
        return $item->user && $item->user->role === 'user';
    })->groupBy('user_id')->map(function($items) {
        return [
            'user' => $items->first()->user,
            'count' => $items->count(),
            'books' => $items->pluck('buku.judul')->toArray()
        ];
    });
    
    // Group buku by kategori
    $bukuByKategori = $bukus->groupBy('kategori.nama_kategori')->map(function($items) {
        return [
            'count' => $items->count(),
            'stock' => $items->sum('stock')
        ];
    });
    
    $bukuTersedia = $totalStock;

    $pdf = Pdf::loadView('admin.laporan_dashboard', compact(
        'bukus',
        'admins',
        'petugas',
        'users',
        'peminjamans',
        'pengembalians',
        'totalBuku',
        'totalAdmin',
        'totalPetugas',
        'totalUser',
        'totalAnggota',
        'totalPeminjaman',
        'bukuTersedia',
        'totalBukuDipinjam',
        'sisaBuku',
        'peminjamByUser',
        'pengembalianByUser',
        'bukuByKategori'
    ))->setPaper('a4', 'portrait');

    return $pdf->download('laporan_perpustakaan_' . date('Y-m-d') . '.pdf');
}
}