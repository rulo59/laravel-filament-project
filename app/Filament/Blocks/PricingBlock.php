<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class PricingBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('pricing')
            ->label('💰 Tabla de Precios')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título Principal')
                    ->default('Nuestros Planes'),
                Forms\Components\Repeater::make('planes')
                    ->label('Planes')
                    ->schema([
                        Forms\Components\TextInput::make('nombre')
                            ->label('Nombre del Plan')
                            ->required(),
                        Forms\Components\TextInput::make('precio')
                            ->label('Precio')
                            ->required()
                            ->placeholder('Ej: $29'),
                        Forms\Components\TextInput::make('periodo')
                            ->label('Periodo')
                            ->placeholder('Ej: /mes'),
                        Forms\Components\Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(2),
                        Forms\Components\Textarea::make('caracteristicas')
                            ->label('Características (una por línea)')
                            ->rows(5)
                            ->helperText('Escribe cada característica en una línea nueva'),
                        Forms\Components\Toggle::make('destacado')
                            ->label('Plan Destacado')
                            ->default(false),
                        Forms\Components\TextInput::make('boton_texto')
                            ->label('Texto del Botón')
                            ->default('Elegir Plan'),
                        Forms\Components\TextInput::make('boton_url')
                            ->label('URL del Botón')
                            ->url(),
                    ])
                    ->columns(2)
                    ->defaultItems(3)
                    ->collapsible(),
            ]);
    }
}
