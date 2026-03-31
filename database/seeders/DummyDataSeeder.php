<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kategori
        $kategori1 = Kategori::create(['nama' => 'Novel']);
        $kategori2 = Kategori::create(['nama' => 'Teknologi']);
        $kategori3 = Kategori::create(['nama' => 'Sejarah']);

        // 2. Buat User Dummy
        $user1 = User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);

        $user2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);

        $user3 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);

        // 3. Buat Buku Dummy
        $buku1 = Buku::create([
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'penerbit' => 'Bentang Pustaka',
            'tahun_terbit' => '2005',
            'stock' => 5,
            'kategori_id' => $kategori1->id
        ]);

        $buku2 = Buku::create([
            'judul' => 'Clean Code',
            'penulis' => 'Robert C. Martin',
            'penerbit' => 'Prentice Hall',
            'tahun_terbit' => '2008',
            'stock' => 3,
            'kategori_id' => $kategori2->id
        ]);

        $buku3 = Buku::create([
            'judul' => 'Sejarah Indonesia Modern',
            'penulis' => 'M.C. Ricklefs',
            'penerbit' => 'Gadjah Mada University Press',
            'tahun_terbit' => '2008',
            'stock' => 4,
            'kategori_id' => $kategori3->id
        ]);

        // 4. Buat Peminjaman Dummy dengan berbagai status
        
        // Peminjaman Pending (Menunggu Persetujuan)
        Peminjaman::create([
            'user_id' => $user1->id,
            'buku_id' => $buku1->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'pending'
        ]);

        Peminjaman::create([
            'user_id' => $user2->id,
            'buku_id' => $buku2->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'pending'
        ]);

        // Peminjaman Disetujui
        Peminjaman::create([
            'user_id' => $user3->id,
            'buku_id' => $buku3->id,
            'tanggal_pinjam' => now()->subDays(3),
            'tanggal_kembali' => now()->addDays(4),
            'status' => 'disetujui'
        ]);

        // Peminjaman Menunggu Konfirmasi Pengembalian
        Peminjaman::create([
            'user_id' => $user1->id,
            'buku_id' => $buku2->id,
            'tanggal_pinjam' => now()->subDays(10),
            'tanggal_kembali' => now()->subDays(3),
            'status' => 'menunggu_konfirmasi'
        ]);

        // Peminjaman Sudah Dikembalikan
        $peminjamanSelesai = Peminjaman::create([
            'user_id' => $user2->id,
            'buku_id' => $buku1->id,
            'tanggal_pinjam' => now()->subDays(15),
            'tanggal_kembali' => now()->subDays(8),
            'status' => 'dikembalikan'
        ]);

        // 5. Buat Ulasan Dummy
        Ulasan::create([
            'user_id' => $user2->id,
            'bukus_id' => $buku1->id,
            'rating' => 5,
            'isi' => 'Buku yang sangat menginspirasi! Cerita tentang perjuangan anak-anak Belitung sangat menyentuh hati.'
        ]);

        Ulasan::create([
            'user_id' => $user1->id,
            'bukus_id' => $buku2->id,
            'rating' => 4,
            'isi' => 'Buku wajib untuk programmer. Banyak tips praktis untuk menulis kode yang bersih dan mudah dipahami.'
        ]);

        Ulasan::create([
            'user_id' => $user3->id,
            'bukus_id' => $buku3->id,
            'rating' => 4,
            'isi' => 'Penjelasan sejarah Indonesia yang komprehensif. Sangat membantu untuk memahami perkembangan bangsa.'
        ]);

        echo "✅ Data dummy berhasil dibuat!\n";
        echo "📚 Kategori: 3 item\n";
        echo "👥 User: 3 item\n";
        echo "📖 Buku: 3 item\n";
        echo "📋 Peminjaman: 5 item (berbagai status)\n";
        echo "⭐ Ulasan: 3 item\n";
    }
}