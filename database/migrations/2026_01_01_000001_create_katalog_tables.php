<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('slug', 80)->unique();
            $t->timestamps();
        });

        Schema::create('produk', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategori');
            $t->string('nama', 120);
            $t->string('slug', 150)->unique();
            $t->text('deskripsi')->nullable();
            $t->unsignedInteger('harga');
            $t->unsignedTinyInteger('diskon')->default(0);
            $t->unsignedInteger('stok')->default(0);
            $t->string('foto')->nullable();
            $t->decimal('rating', 2, 1)->default(0);
            $t->unsignedInteger('terjual')->default(0);
            $t->timestamps();
            $t->index('terjual');
        });

        Schema::create('keranjang', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $t->unsignedSmallInteger('qty')->default(1);
            $t->timestamps();
            $t->unique(['user_id', 'produk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
    }
};
