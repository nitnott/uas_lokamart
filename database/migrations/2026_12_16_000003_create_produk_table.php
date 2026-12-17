<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $t->string('nama_produk', 150)->index();
            $t->string('kode_produk', 30)->unique();
            $t->text('deskripsi')->nullable();
            $t->decimal('harga', 12, 2);
            $t->unsignedInteger('stok')->default(0);
            $t->string('gambar')->nullable();
            $t->enum('status', ['aktif', 'nonaktif'])->default('aktif')->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
