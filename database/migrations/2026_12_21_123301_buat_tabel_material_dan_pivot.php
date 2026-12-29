<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('slug', 60)->unique();
            $t->unsignedTinyInteger('urutan')->default(0);
        });

        // Satu produk bisa punya banyak material, satu material dipakai banyak produk
        Schema::create('produk_material', function (Blueprint $t) {
            $t->foreignId('id_produk')->constrained('produk_furniture')->cascadeOnDelete();
            $t->foreignId('id_material')->constrained('material')->cascadeOnDelete();
            $t->primary(['id_produk', 'id_material']);
            $t->index('id_material');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_material');
        Schema::dropIfExists('material');
    }
};
