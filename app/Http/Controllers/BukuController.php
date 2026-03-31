<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // ===============================
    // 📚 DATA BUKU + SEARCH
    // ===============================
    public function index(Request $request)
    {
        $search = $request->search;

        $bukus = Buku::with('kategoriRelasi')->when($search, function ($query, $search) {
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%");
        })->get();

        return view('admin.databuku', compact('bukus'));
    }

    // ===============================
    // ➕ TAMBAH BUKU
    // ===============================
    public function create()
    {
        $kategoris = \App\Models\Kategori::all();
        return view('admin.tambahbuku', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'kategori_id' => 'required',
            'stock' => 'required|integer|min:0',
            'foto' => 'nullable|image'
        ]);

        $data = $request->only([
            'judul',
            'penulis',
            'penerbit',
            'tahun_terbit',
            'kategori_id',
            'stock'
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('admin.databuku')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // ===============================
    // ✏️ EDIT BUKU
    // ===============================
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategoris = \App\Models\Kategori::all();
        return view('admin.editbuku', compact('buku', 'kategoris'));
    }

    // ===============================
    // 🔄 UPDATE BUKU
    // ===============================
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'kategori_id' => 'required',
            'stock' => 'required|integer|min:0',
            'foto' => 'nullable|image'
        ]);

        $data = $request->only([
            'judul',
            'penulis',
            'penerbit',
            'tahun_terbit',
            'kategori_id',
            'stock'
        ]);

        if ($request->hasFile('foto')) {
            if ($buku->foto) {
                Storage::disk('public')->delete($buku->foto);
            }
            $data['foto'] = $request->file('foto')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.databuku')
            ->with('success', 'Buku berhasil diupdate');
    }

    // ===============================
    // 🗑️ HAPUS BUKU
    // ===============================
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->foto) {
            Storage::disk('public')->delete($buku->foto);
        }

        $buku->delete();

        return redirect()->route('admin.databuku')
            ->with('success', 'Buku berhasil dihapus');
    }

    // ===============================
    // 📖 PINJAM PAGE
    // ===============================
    public function pinjamPage($id)
    {
        $buku = Buku::findOrFail($id);
        return view('user.pinjam', compact('buku'));
    }
}
