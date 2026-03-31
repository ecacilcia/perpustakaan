<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    // Halaman daftar ulasan user
    public function index()
    {
        $ulasans = Ulasan::with('buku')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.ulasan.index', compact('ulasans'));
    }

    // Form tambah ulasan
    public function create()
    {
        // Ambil ID buku yang sudah diulas user ini
        $bukuDiulas = Ulasan::where('user_id', Auth::id())
            ->pluck('bukus_id')
            ->toArray();

        // Ambil buku yang sudah pernah dipinjam user dan belum diulas
        $bukus = Buku::whereHas('peminjaman', function($query) {
            $query->where('user_id', Auth::id())
                  ->where('status', 'dikembalikan');
        })
        ->whereNotIn('id', $bukuDiulas)
        ->get();

        return view('user.ulasan.create', compact('bukus'));
    }

    // Simpan ulasan
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'rating' => 'required|integer|min:1|max:5',
            'isi_ulasan' => 'required|string|max:500'
        ]);

        // Cek apakah user sudah pernah mengulas buku ini
        $existingUlasan = Ulasan::where('user_id', Auth::id())
            ->where('bukus_id', $request->buku_id)
            ->first();

        if ($existingUlasan) {
            return redirect()->route('user.riwayatpengembalian')
                ->with('error', 'Anda sudah memberikan ulasan untuk buku ini!');
        }

        Ulasan::create([
            'user_id' => Auth::id(),
            'bukus_id' => $request->buku_id,
            'rating' => $request->rating,
            'isi' => $request->isi_ulasan
        ]);

        return redirect()->route('user.riwayatpengembalian')
            ->with('success', 'Ulasan berhasil ditambahkan!');
    }

    // Hapus ulasan
    public function destroy($id)
    {
        $ulasan = Ulasan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $ulasan->delete();

        return redirect()->route('user.riwayatpengembalian')
            ->with('success', 'Ulasan berhasil dihapus! Anda bisa memberikan ulasan baru.');
    }
}
