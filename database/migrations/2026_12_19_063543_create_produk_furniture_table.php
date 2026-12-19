<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produk_furniture', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_kategori')->constrained('kategori')->cascadeOnDelete();
            $t->string('nama', 120);
            $t->string('bahan', 160);
            $t->string('dimensi', 80);
            $t->decimal('harga', 12, 2)->nullable();   // disimpan, belum ditampilkan
            $t->enum('status', ['ready', 'preorder'])->default('ready');
            $t->timestamps();
            $t->index(['id_kategori', 'status']);
            $t->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_furniture');
    }
};
