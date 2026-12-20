<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

<<<<<<< HEAD
return new class extends Migration
{
=======
return new class extends Migration {
    /**
     * Run the migrations.
     */
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
    public function up(): void
    {
        Schema::create('produk_furniture', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_kategori')->constrained('kategori')->cascadeOnDelete();
            $t->string('nama', 120);
            $t->string('bahan', 160);
            $t->string('dimensi', 80);
<<<<<<< HEAD
            $t->decimal('harga', 12, 2)->nullable();   // disimpan, belum ditampilkan di website
            $t->enum('status', ['ready', 'preorder'])->default('ready');
            $t->timestamps();

=======
            $t->decimal('harga', 12, 2)->nullable();   // disimpan, belum ditampilkan
            $t->enum('status', ['ready', 'preorder'])->default('ready');
            $t->timestamps();
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
            $t->index(['id_kategori', 'status']);
            $t->index('status');
        });
    }

<<<<<<< HEAD
=======
    /**
     * Reverse the migrations.
     */
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
    public function down(): void
    {
        Schema::dropIfExists('produk_furniture');
    }
<<<<<<< HEAD
};
=======
};
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
