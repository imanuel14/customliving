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
        Schema::create('berita', function (Blueprint $t) {
            $t->id();
<<<<<<< HEAD
            $t->string('judul', 160);      // judul di bawah gambar
            $t->string('caption', 160);    // teks overlay pada gambar
=======
            $t->string('judul', 160);        // judul di bawah gambar
            $t->string('caption', 160);      // teks overlay pada gambar
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
            $t->string('gambar', 80);
            $t->date('tanggal');
            $t->timestamps();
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
        Schema::dropIfExists('berita');
    }
<<<<<<< HEAD
};
=======
};
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
