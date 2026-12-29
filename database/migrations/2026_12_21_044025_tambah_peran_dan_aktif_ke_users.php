<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            // Nilai bawaan 'admin' dan true: akun yang sudah ada tetap bisa masuk.
            // Hapus nilai bawaan 'admin' saat peran Editor ditambahkan, supaya
            // akun baru tidak otomatis menjadi admin.
            $t->string('peran', 20)->default('admin')->after('password');
            $t->boolean('aktif')->default(true)->after('peran');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['peran', 'aktif']);
        });
    }
};