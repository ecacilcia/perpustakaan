<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Ulasan;

class PetugasController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'user')->count();
        $totalPeminjaman = Peminjaman::count();
        $bukuTersedia = Buku::sum('stock');

        return view('petugas.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'bukuTersedia'
        ));
    }

    // Data Buku
    public function databuku(Request $request)
    {
        $search = $request->get('search');

        $bukus = Buku::when($search, function($query, $search) {
            return $query->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%");
        })->get();

        return view('petugas.databuku', compact('bukus'));
    }

    // Peminjaman
    public function peminjaman(Request $request)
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

        return view('petugas.peminjaman', compact('peminjamans'));
    }

    public function setujuPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kurangi stock buku saat disetujui
        $peminjaman->buku->decrement('stock');
        
        // Update status menjadi disetujui
        $peminjaman->status = 'disetujui';
        $peminjaman->save();

        return redirect()->route('petugas.peminjaman')
            ->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function tolakPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stock buku karena ditolak
        $peminjaman->buku->increment('stock');
        
        // Update status menjadi ditolak
        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        return redirect()->route('petugas.peminjaman')
            ->with('success', 'Peminjaman ditolak!');
    }

    public function hapusPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stock buku jika dihapus
        if ($peminjaman->status != 'ditolak') {
            $peminjaman->buku->increment('stock');
        }
        
        $peminjaman->delete();

        return redirect()->route('petugas.peminjaman')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }

    // Pengembalian
    public function pengembalian(Request $request)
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

        return view('petugas.pengembalian', compact('pengembalians'));
    }

    public function konfirmasiPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stock buku
        $peminjaman->buku->increment('stock');
        
        // Update status menjadi dikembalikan
        $peminjaman->status = 'dikembalikan';
        $peminjaman->save();

        return redirect()->route('petugas.pengembalian')
            ->with('success', 'Pengembalian buku berhasil dikonfirmasi!');
    }

    public function hapusPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('petugas.pengembalian')
            ->with('success', 'Data pengembalian berhasil dihapus!');
    }

    // Ulasan
    public function ulasan(Request $request)
    {
        $search = $request->get('search');

        $ulasans = Ulasan::with('user', 'buku')
            ->when($search, function($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('petugas.ulasan', compact('ulasans'));
    }
}
