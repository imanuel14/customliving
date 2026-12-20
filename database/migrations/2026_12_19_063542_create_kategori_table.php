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
        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('slug', 60)->unique();
            $t->unsignedTinyInteger('urutan')->default(0);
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
        Schema::dropIfExists('kategori');
    }
<<<<<<< HEAD
};
=======
};
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
