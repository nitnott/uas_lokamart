<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $t->string('kode_pesanan', 40)->unique();
            $t->dateTime('tanggal_pesanan')->index();
            $t->decimal('total_harga', 14, 2);
            $t->enum('status', ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu')->index();
            $t->text('alamat_pengiriman');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
