<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class NewsletterBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('newsletter')
            ->label('📧 Newsletter')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título')
                    ->default('Suscríbete a nuestro newsletter')
                    ->required(),
                Forms\Components\Textarea::make('descripcion')
                    ->label('Descripción')
                    ->default('Recibe las últimas noticias y actualizaciones directamente en tu correo.')
                    ->rows(2),
                Forms\Components\TextInput::make('placeholder')
                    ->label('Placeholder del campo')
                    ->default('tu@email.com'),
                Forms\Components\TextInput::make('boton_texto')
                    ->label('Texto del Botón')
                    ->default('Suscribirse'),
                Forms\Components\ColorPicker::make('color_fondo')
                    ->label('Color de Fondo')
                    ->default('#3b82f6'),
                Forms\Components\ColorPicker::make('color_texto')
                    ->label('Color del Texto')
                    ->default('#ffffff'),
            ]);
    }
}
