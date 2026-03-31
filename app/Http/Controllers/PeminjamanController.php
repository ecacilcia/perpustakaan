<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $peminjamans = Peminjaman::with(['buku', 'user'])
            ->when($search, function($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function setuju($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kurangi stock buku saat disetujui
        $peminjaman->buku->decrement('stock');
        
        // Update status menjadi disetujui
        $peminjaman->status = 'disetujui';
        $peminjaman->save();

        return redirect()->route('admin.peminjaman')
            ->with('success', 'Peminjaman berhasil disetujui dan stock buku dikurangi!');
    }

    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stock buku karena ditolak
        $peminjaman->buku->increment('stock');
        
        // Update status menjadi ditolak atau hapus data
        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        return redirect()->route('admin.peminjaman')
            ->with('success', 'Peminjaman ditolak dan stock buku dikembalikan!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stock buku jika dihapus
        if ($peminjaman->status != 'ditolak') {
            $peminjaman->buku->increment('stock');
        }
        
        // Hapus data peminjaman
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
