<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Kategori;

class UpdateBukuKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Kategori::first();
        if ($kategori) {
            Buku::whereNull('kategori_id')->update(['kategori_id' => $kategori->id]);
            echo "Updated " . Buku::where('kategori_id', $kategori->id)->count() . " buku\n";
        } else {
            echo "Tidak ada kategori ditemukan\n";
        }
    }
}
