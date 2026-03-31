<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // ===== HALAMAN LIST KATEGORI =====
    public function index(Request $request)
{
    $search = $request->search;

    $kategoris = Kategori::when($search, function ($query) use ($search) {
        return $query->where('nama_kategori', 'like', "%$search%");
    })->get();

    return view('admin.kategori.index', compact('kategoris'));
}

    // ===== SIMPAN DATA =====
    public function store(Request $request)
{
    $request->validate([
        'nama_kategori' => 'required'
    ]);

    Kategori::create([
        'nama_kategori' => $request->nama_kategori
    ]);

    return redirect()->route('admin.kategori')
                     ->with('success', 'Kategori berhasil ditambahkan!');
}

    // ===== HAPUS =====
    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('admin.kategori');
    }
}