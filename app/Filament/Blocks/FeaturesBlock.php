<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class FeaturesBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('features')
            ->label('⭐ Características/Features')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título Principal'),
                Forms\Components\Repeater::make('items')
                    ->label('Características')
                    ->schema([
                        Forms\Components\Select::make('icono')
                            ->label('Icono')
                            ->options([
                                'rocket' => '🚀 Rocket',
                                'star' => '⭐ Estrella',
                                'heart' => '❤️ Corazón',
                                'lightning' => '⚡ Rayo',
                                'shield' => '🛡️ Escudo',
                                'clock' => '⏱️ Reloj',
                                'chart' => '📊 Gráfico',
                                'lock' => '🔒 Candado',
                            ])
                            ->default('star'),
                        Forms\Components\TextInput::make('titulo')
                            ->label('Título')
                            ->required(),
                        Forms\Components\Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(2),
                    ])
                    ->columns(3)
                    ->defaultItems(3)
                    ->minItems(2)
                    ->maxItems(8),
            ]);
    }
}
