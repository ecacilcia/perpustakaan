<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class AdminUlasanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $ulasans = Ulasan::with('user', 'buku')
            ->when($search, function($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.ulasan.index', compact('ulasans'));
    }

    public function destroy($id)
    {
        Ulasan::findOrFail($id)->delete();
        return redirect()->route('admin.ulasan')
               ->with('success','Ulasan berhasil dihapus');
    }
}