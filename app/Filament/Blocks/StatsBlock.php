<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class StatsBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('estadisticas')
            ->label('📊 Estadísticas/Contadores')
            ->schema([
                Forms\Components\Repeater::make('items')
                    ->label('Estadísticas')
                    ->schema([
                        Forms\Components\TextInput::make('numero')
                            ->label('Número')
                            ->required(),
                        Forms\Components\TextInput::make('sufijo')
                            ->label('Sufijo')
                            ->placeholder('Ej: +, K, M'),
                        Forms\Components\TextInput::make('titulo')
                            ->label('Título')
                            ->required(),
                    ])
                    ->columns(3)
                    ->defaultItems(3)
                    ->minItems(2)
                    ->maxItems(6),
            ]);
    }
}
