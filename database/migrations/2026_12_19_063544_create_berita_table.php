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
        Schema::create('berita', function (Blueprint $t) {
            $t->id();
            $t->string('judul', 160);        // judul di bawah gambar
            $t->string('caption', 160);      // teks overlay pada gambar
            $t->string('gambar', 80);
            $t->date('tanggal');
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
