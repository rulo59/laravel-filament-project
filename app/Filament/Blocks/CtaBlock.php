<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class CtaBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('cta')
            ->label('📢 Call to Action')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título')
                    ->required(),
                Forms\Components\Textarea::make('descripcion')
                    ->label('Descripción')
                    ->rows(3),
                Forms\Components\TextInput::make('boton_texto')
                    ->label('Texto del Botón')
                    ->required(),
                Forms\Components\TextInput::make('boton_url')
                    ->label('URL del Botón')
                    ->url()
                    ->required(),
                Forms\Components\ColorPicker::make('color_fondo')
                    ->label('Color de Fondo')
                    ->default('#3B82F6'),
            ])
            ->columns(2);
    }
}
