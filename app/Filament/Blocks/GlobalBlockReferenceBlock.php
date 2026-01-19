<?php

namespace App\Filament\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Select;
use App\Models\GlobalBlock;

class GlobalBlockReferenceBlock
{
    public static function make(): Block
    {
        return Block::make('global_block_reference')
            ->label('🌐 Bloque Global')
            ->icon('heroicon-o-cube')
            ->schema([
                Select::make('global_block_id')
                    ->label('Seleccionar Bloque Global')
                    ->options(function () {
                        return GlobalBlock::active()
                            ->pluck('name', 'id')
                            ->toArray();
                    })
                    ->required()
                    ->searchable()
                    ->helperText('Selecciona un bloque global. Los cambios en el bloque se reflejarán automáticamente aquí.')
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $globalBlock = GlobalBlock::find($state);
                            if ($globalBlock) {
                                $set('preview_name', $globalBlock->name);
                                $set('preview_description', $globalBlock->description);
                            }
                        }
                    }),

                Select::make('preview_name')
                    ->label('Nombre del Bloque')
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn ($get) => !empty($get('global_block_id')))
                    ->helperText('Vista previa - Este contenido se gestiona en Bloques Globales'),

                Select::make('preview_description')
                    ->label('Descripción')
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn ($get) => !empty($get('global_block_id')) && !empty($get('preview_description'))),
            ]);
    }
}
