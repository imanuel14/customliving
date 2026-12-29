<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticker_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_produk')->unique()->constrained('produk_furniture')->cascadeOnDelete();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        $produkBeranda = DB::table('produk_furniture')
            ->where('tampilkan_di_ticker', true)
            ->orderBy('id')
            ->get(['id']);
        $waktuSekarang = now();

        foreach ($produkBeranda as $urutan => $produk) {
            DB::table('ticker_produk')->insert([
                'id_produk' => $produk->id,
                'urutan' => $urutan,
                'aktif' => true,
                'created_at' => $waktuSekarang,
                'updated_at' => $waktuSekarang,
            ]);
        }

        Schema::table('produk_furniture', function (Blueprint $table) {
            $table->dropColumn('tampilkan_di_ticker');
        });
    }

    public function down(): void
    {
        Schema::table('produk_furniture', function (Blueprint $table) {
            $table->boolean('tampilkan_di_ticker')->default(true);
        });

        DB::table('produk_furniture')->update(['tampilkan_di_ticker' => false]);
        DB::table('produk_furniture')
            ->whereIn('id', DB::table('ticker_produk')->select('id_produk')->where('aktif', true))
            ->update(['tampilkan_di_ticker' => true]);

        // The legacy visibility flag cannot preserve custom ticker ordering during rollback.
        Schema::dropIfExists('ticker_produk');
    }
};
