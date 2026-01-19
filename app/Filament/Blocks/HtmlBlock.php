<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class HtmlBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('html')
            ->label('💻 HTML Personalizado')
            ->schema([
                Forms\Components\Textarea::make('codigo')
                    ->label('Código HTML')
                    ->required()
                    ->rows(10)
                    ->helperText('⚠️ Cuidado: El HTML se renderizará tal cual. Asegúrate de que sea seguro.')
                    ->placeholder('<div class="mi-clase">
    <h2>Mi contenido</h2>
    <p>Aquí va mi HTML personalizado</p>
</div>'),
            ]);
    }
}
