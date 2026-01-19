<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Post;
use App\Models\Page;
use App\Models\GlobalBlock;
use App\Observers\PostObserver;
use App\Observers\PageObserver;
use App\Observers\GlobalBlockObserver;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Js;
use Filament\Support\Assets\Css;

class AppServiceProvider extends ServiceProvider
{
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
    public function boot(): void
    {
        // Registrar observers para generar estáticos automáticamente
        Post::observe(PostObserver::class);
        Page::observe(PageObserver::class);
        GlobalBlock::observe(GlobalBlockObserver::class);

        // Registrar JavaScript y CSS personalizados
        FilamentAsset::register([
            // JavaScript para copiar/pegar bloques
            // Js::make('block-copy-paste', resource_path('js/block-copy-paste.js')),
            Js::make('block-copy-paste-debug', resource_path('js/block-copy-paste-debug.js')),

            // JavaScript para organizar el picker de bloques en acordeones
            Js::make('block-picker-organizer', resource_path('js/block-picker-organizer.js')),

            // CSS para agrupar bloques
            Css::make('block-groups', resource_path('css/block-groups.css')),
        ]);
    }
}
