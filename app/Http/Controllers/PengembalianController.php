<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Tampilkan yang menunggu konfirmasi DAN yang sudah dikembalikan
        $pengembalians = Peminjaman::with(['buku', 'user'])
            ->whereIn('status', ['menunggu_konfirmasi', 'dikembalikan'])
            ->when($search, function($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.pengembalian.index', compact('pengembalians'));
    }

    public function konfirmasi($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stock buku
        $peminjaman->buku->increment('stock');
        
        // Update status menjadi dikembalikan
        $peminjaman->status = 'dikembalikan';
        $peminjaman->save();

        return redirect()->route('admin.pengembalian')
            ->with('success', 'Pengembalian buku berhasil dikonfirmasi!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('admin.pengembalian')
            ->with('success', 'Data pengembalian berhasil dihapus!');
    }
}
