<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class ColumnsBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('columnas')
            ->label('📐 Columnas')
            ->schema([
                Forms\Components\Select::make('numero_columnas')
                    ->label('Número de Columnas')
                    ->options([
                        '2' => '2 Columnas',
                        '3' => '3 Columnas',
                        '4' => '4 Columnas',
                    ])
                    ->default('2')
                    ->required(),
                Forms\Components\Repeater::make('columnas')
                    ->label('Contenido de las Columnas')
                    ->schema([
                        Forms\Components\TextInput::make('titulo')
                            ->label('Título (opcional)'),
                        Forms\Components\RichEditor::make('contenido')
                            ->label('Contenido')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'link',
                                'bulletList',
                                'orderedList',
                            ]),
                    ])
                    ->collapsible()
                    ->defaultItems(2),
            ]);
    }
}
