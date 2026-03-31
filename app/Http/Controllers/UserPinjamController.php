<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;

class UserPinjamController extends Controller
{
    // ================= DAFTAR BUKU =================
    public function index(Request $request)
    {
        $search = $request->get('search');

        $bukus = Buku::with('kategoriRelasi')
            ->when($search, function($query, $search) {
                return $query->where('judul', 'like', "%{$search}%")
                            ->orWhere('penulis', 'like', "%{$search}%");
            })
            ->get();

        $peminjamanUser = Peminjaman::where('user_id', auth()->id())
            ->whereNotNull('tanggal_pinjam')
            ->pluck('buku_id')
            ->toArray();

        // Ambil ID buku yang sudah difavoritkan
        $favoritUser = \App\Models\Favorit::where('user_id', auth()->id())
            ->pluck('buku_id')
            ->toArray();

        return view('user.daftarbuku', compact('bukus', 'peminjamanUser', 'favoritUser'));
    }

    // ================= FORM PINJAM =================
    public function formPinjam($id)
    {
        $buku = Buku::findOrFail($id);
        return view('user.pinjam', compact('buku'));
    }

    // ================= SIMPAN =================
    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam'
        ]);

        $buku = Buku::findOrFail($id);

        // Cek stock (bukan stok)
        if ($buku->stock <= 0) {
            return back()->with('error', 'Stock habis!');
        }

        // SIMPAN DATA dengan status pending
        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending'
        ]);

        // JANGAN kurangi stock dulu, tunggu admin setujui
        // $buku->decrement('stock');

        // Redirect ke halaman konfirmasi dengan ID peminjaman
        return redirect()->route('user.konfirmasi', $peminjaman->id);
    }

    // ================= HALAMAN KONFIRMASI =================
    public function konfirmasi($id)
    {
        $peminjaman = Peminjaman::with('buku', 'user')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('user.konfirmasi', compact('peminjaman'));
    }

    // ================= BUKU DIPINJAM =================
    public function bukuDipinjam()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', auth()->id())
            ->where('status', 'disetujui') // Hanya tampilkan yang sudah disetujui
            ->whereNotNull('tanggal_pinjam')
            ->get();

        return view('user.bukudipinjam', compact('peminjamans'));
    }

    // ================= STATUS PEMINJAMAN =================
    public function statusPeminjaman()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'disetujui', 'ditolak'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.statuspeminjaman', compact('peminjamans'));
    }

    // ================= RIWAYAT PENGEMBALIAN =================
    public function riwayatPengembalian()
    {
        $pengembalians = Peminjaman::with('buku')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['menunggu_konfirmasi', 'dikembalikan'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // Ambil ulasan user dengan relasi buku
        $ulasanUser = \App\Models\Ulasan::where('user_id', auth()->id())
            ->with('buku')
            ->get()
            ->keyBy('bukus_id'); // Key by buku_id untuk mudah akses

        return view('user.riwayatpengembalian', compact('pengembalians', 'ulasanUser'));
    }

    // ================= KEMBALIKAN =================
    public function kembalikan($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        // Update status menjadi menunggu_konfirmasi (belum tambah stock)
        $pinjam->status = 'menunggu_konfirmasi';
        $pinjam->save();

        // JANGAN tambah stock dulu, tunggu petugas konfirmasi
        // $pinjam->buku->increment('stock');

        return redirect()->route('user.bukudipinjam')
            ->with('success', 'Permintaan pengembalian berhasil dikirim! Menunggu konfirmasi petugas.');
    }
}