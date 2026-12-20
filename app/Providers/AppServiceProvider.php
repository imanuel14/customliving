<?php

namespace App\Providers;

<<<<<<< HEAD
use App\Models\Pengaturan;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
=======
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
<<<<<<< HEAD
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

=======
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
    public function boot(): void
    {
        //
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> 88b3e7734639031110daa4aad16d67c2118d59a4
