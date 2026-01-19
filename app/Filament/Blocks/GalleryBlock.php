<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class GalleryBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('galeria')
            ->label('🖼️ Galería de Imágenes')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título de la Galería'),
                Forms\Components\FileUpload::make('imagenes')
                    ->label('Imágenes')
                    ->image()
                    ->multiple()
                    ->directory('pages/gallery')
                    ->reorderable()
                    ->maxFiles(12),
                Forms\Components\Select::make('columnas')
                    ->label('Columnas')
                    ->options([
                        '2' => '2 columnas',
                        '3' => '3 columnas',
                        '4' => '4 columnas',
                    ])
                    ->default('3'),
            ]);
    }
}
