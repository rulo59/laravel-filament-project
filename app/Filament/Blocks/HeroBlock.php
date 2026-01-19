<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class HeroBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('hero')
            ->label('🎯 Hero/Banner')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título')
                    ->required(),
                Forms\Components\Textarea::make('subtitulo')
                    ->label('Subtítulo')
                    ->rows(2),
                Forms\Components\FileUpload::make('imagen')
                    ->label('Imagen de Fondo')
                    ->image()
                    ->directory('pages/hero'),
                Forms\Components\TextInput::make('boton_texto')
                    ->label('Texto del Botón'),
                Forms\Components\TextInput::make('boton_url')
                    ->label('URL del Botón')
                    ->url(),
            ])
            ->columns(2);
    }
}
