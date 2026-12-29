<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use App\Models\ContactMessage;
use App\Models\CustomProject;
use App\Models\Produk;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStats extends StatsOverviewWidget
{
    protected static ?int $sort = -2;

    protected function getStats(): array
    {
        $totalProduk = Produk::query()->count();

        $totalProyek = CustomProject::query()->count();

        $pesanBelumDibaca = ContactMessage::query()
            ->whereNull('read_at')
            ->count();

        $totalBerita = Berita::query()->count();

        return [
            Stat::make('Total Produk', number_format($totalProduk))
                ->description('Seluruh produk furniture')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Total Proyek', number_format($totalProyek))
                ->description('Seluruh proyek custom')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('success'),

            Stat::make('Pesan Belum Dibaca', number_format($pesanBelumDibaca))
                ->description('Pesan dari pengunjung website')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning'),

            Stat::make('Total Berita', number_format($totalBerita))
                ->description('Artikel berita tersimpan')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('info'),
        ];
    }
}
