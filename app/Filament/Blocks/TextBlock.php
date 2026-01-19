<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class TextBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('texto')
            ->label('📝 Bloque de Texto')
            ->schema([
                Forms\Components\RichEditor::make('contenido')
                    ->label('Contenido')
                    ->required()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'strike',
                        'link',
                        'bulletList',
                        'orderedList',
                        'h2',
                        'h3',
                        'blockquote',
                    ]),
            ]);
    }
}
