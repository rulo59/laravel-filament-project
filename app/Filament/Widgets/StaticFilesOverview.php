<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Services\StaticGenerator;
use App\Models\Post;
use App\Models\Page;

class StaticFilesOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $generator = app(StaticGenerator::class);
        $metadata = $generator->getMetadata();

        $lastBuild = $metadata
            ? \Carbon\Carbon::parse($metadata['last_build'])->diffForHumans()
            : 'Nunca';

        $totalStatic = ($metadata['stats']['posts'] ?? 0) + ($metadata['stats']['pages'] ?? 0);
        $totalPublished = Post::where('publicado', true)->count() + Page::where('publicado', true)->count();

        return [
            Stat::make('📄 Archivos Estáticos', $totalStatic)
                ->description('Posts y páginas en caché')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('⚡ Última Generación', $lastBuild)
                ->description('Tiempo desde última build')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('📊 Estado', $totalStatic === $totalPublished ? 'Sincronizado' : 'Desincronizado')
                ->description("{$totalStatic} de {$totalPublished} generados")
                ->descriptionIcon($totalStatic === $totalPublished ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-circle')
                ->color($totalStatic === $totalPublished ? 'success' : 'danger'),
        ];
    }
}
