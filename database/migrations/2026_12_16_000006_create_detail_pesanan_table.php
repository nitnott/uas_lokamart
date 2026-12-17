<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $t->unsignedInteger('jumlah');
            $t->decimal('harga', 12, 2);
            $t->decimal('subtotal', 14, 2);
            $t->unique(['pesanan_id', 'produk_id']);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
