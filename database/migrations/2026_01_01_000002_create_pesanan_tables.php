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
            $t->string('kode', 20)->unique();
            $t->foreignId('user_id')->constrained();
            $t->unsignedBigInteger('total');
            $t->string('status', 25)->default('Menunggu Pembayaran')->index();
            $t->string('metode', 20);
            $t->string('kode_bayar', 30)->nullable();
            $t->string('penerima', 100);
            $t->string('telepon', 20);
            $t->text('alamat');
            $t->dateTime('batas_bayar')->nullable();
            $t->dateTime('dibayar_at')->nullable();
            $t->timestamps();
        });

        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $t->string('nama', 120);
            $t->unsignedInteger('harga');
            $t->unsignedSmallInteger('qty');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
