<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class VideoBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('video')
            ->label('🎥 Video')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título (opcional)'),
                Forms\Components\TextInput::make('url')
                    ->label('URL del Video (YouTube o Vimeo)')
                    ->required()
                    ->url()
                    ->placeholder('https://www.youtube.com/watch?v=...'),
                Forms\Components\Select::make('aspecto')
                    ->label('Relación de Aspecto')
                    ->options([
                        '16:9' => '16:9 (Horizontal)',
                        '4:3' => '4:3 (Clásico)',
                        '1:1' => '1:1 (Cuadrado)',
                        '9:16' => '9:16 (Vertical)',
                    ])
                    ->default('16:9'),
                Forms\Components\Textarea::make('descripcion')
                    ->label('Descripción (opcional)')
                    ->rows(3),
            ]);
    }
}
