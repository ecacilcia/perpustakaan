<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('bukus', function (Blueprint $table) {
        $table->id();

        $table->foreignIdFor(User::class)
            ->constrained()
            ->cascadeOnDelete();

        $table->string('judul');
        $table->string('penulis');
        $table->string('penerbit');
        $table->string('tahun_terbit');

        $table->enum('kategori_id', ['fiksi', 'nonfiksi']);
        $table->enum('genre', [
            'romantis',
            'horor',
            'fantasi',
            'komedi',
            'angst',
            'misteri',
            'sejarah',
            'biografi'
        ]);

        $table->integer('stock')->default(0); // ← kolom stock ditambahkan

        $table->string('foto')->nullable();

        $table->timestamps();
        $table->softDeletes();
    });
} // ← hapus tanda ;
};