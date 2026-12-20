<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $t) {
            $t->id();
            $t->string('key', 80)->unique();
            $t->longText('value')->nullable();
            $t->timestamps();
        });

        Schema::create('slide_hero', function (Blueprint $t) {
            $t->id();
            $t->string('gambar');
            $t->string('alt', 160)->nullable();
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        Schema::create('poin_keunggulan', function (Blueprint $t) {
            $t->id();
            $t->string('judul', 120);
            $t->text('isi');
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        Schema::table('produk_furniture', function (Blueprint $t) {
            $t->string('gambar')->nullable()->after('status');
        });

        Schema::table('berita', function (Blueprint $t) {
            $t->string('gambar', 255)->change();
        });

        // Gambar berita lama tanpa folder (mis. "villa.webp") dipindah ke format path baru
        DB::table('berita')
            ->where('gambar', 'not like', '%/%')
            ->update(['gambar' => DB::raw("CONCAT('images/berita/', gambar)")]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('slide_hero');
        Schema::dropIfExists('poin_keunggulan');

        Schema::table('produk_furniture', function (Blueprint $t) {
            $t->dropColumn('gambar');
        });
    }
};