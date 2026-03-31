<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorit;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    // Halaman daftar favorit
    public function index()
    {
        $favorits = Favorit::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.favorit.index', compact('favorits'));
    }

    // Tambah ke favorit
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id'
        ]);

        // Cek apakah sudah ada di favorit
        $exists = Favorit::where('user_id', Auth::id())
            ->where('buku_id', $request->buku_id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Buku sudah ada di favorit!');
        }

        Favorit::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke favorit!');
    }

    // Hapus dari favorit
    public function destroy($id)
    {
        $favorit = Favorit::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $favorit->delete();

        return back()->with('success', 'Buku berhasil dihapus dari favorit!');
    }
}
