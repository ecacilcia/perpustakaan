<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminPetugasController extends Controller
{
    // Tampilkan daftar petugas
    public function index()
    {
        $petugas = User::where('role', 'petugas')->orderBy('created_at', 'desc')->get();
        return view('admin.petugas.index', compact('petugas'));
    }

    // Form tambah petugas
    public function create()
    {
        return view('admin.petugas.create');
    }

    // Simpan petugas baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas'
        ]);

        return redirect()->route('admin.petugas')
            ->with('success', 'Petugas berhasil ditambahkan!');
    }

    // Form edit petugas
    public function edit($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        return view('admin.petugas.edit', compact('petugas'));
    }

    // Update petugas
    public function update(Request $request, $id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed'
        ]);

        $petugas->name = $request->name;
        $petugas->email = $request->email;
        
        if ($request->filled('password')) {
            $petugas->password = Hash::make($request->password);
        }
        
        $petugas->save();

        return redirect()->route('admin.petugas')
            ->with('success', 'Data petugas berhasil diupdate!');
    }

    // Hapus petugas
    public function destroy($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        $petugas->delete();

        return redirect()->route('admin.petugas')
            ->with('success', 'Petugas berhasil dihapus!');
    }
}
