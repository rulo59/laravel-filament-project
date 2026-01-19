<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class FaqBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('faq')
            ->label('❓ Preguntas Frecuentes (FAQ)')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título Principal')
                    ->default('Preguntas Frecuentes'),
                Forms\Components\Repeater::make('preguntas')
                    ->label('Preguntas')
                    ->schema([
                        Forms\Components\TextInput::make('pregunta')
                            ->label('Pregunta')
                            ->required(),
                        Forms\Components\Textarea::make('respuesta')
                            ->label('Respuesta')
                            ->required()
                            ->rows(3),
                    ])
                    ->defaultItems(3)
                    ->collapsible(),
            ]);
    }
}
