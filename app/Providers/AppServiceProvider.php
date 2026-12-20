<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('cl.pengaturan', function () {
            try {
                return Cache::rememberForever(
                    'pengaturan',
                    fn () => Pengaturan::pluck('value', 'key')->all()
                );
            } catch (QueryException) {
                // Tabel belum ada (mis. sebelum migrasi): pakai teks bawaan dari config
                return [];
            }
        });
    }

    public function boot(): void
    {
        //
    }
}