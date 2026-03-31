<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        
        // Hitung statistik
        $bukuDipinjam = Peminjaman::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();
            
        $menungguPersetujuan = Peminjaman::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();
            
        $ditolak = Peminjaman::where('user_id', $userId)
            ->where('status', 'ditolak')
            ->count();

        $totalDikembalikan = Peminjaman::where('user_id', $userId)
            ->where('status', 'dikembalikan')
            ->count();
            
        $totalBuku = Buku::count();
        
        // Ambil aktivitas terbaru (recent activity)
        $recentActivity = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('user.dashboard', compact(
            'bukuDipinjam',
            'menungguPersetujuan',
            'ditolak',
            'totalDikembalikan',
            'totalBuku',
            'recentActivity'
        ));
    }

    public function editProfil()
    {
        $user = Auth::user();
        return view('user.editprofil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.editprofil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
