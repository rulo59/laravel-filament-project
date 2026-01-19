<?php

namespace App\Filament\Blocks;

use Filament\Forms;

class TeamBlock
{
    public static function make(): Forms\Components\Builder\Block
    {
        return Forms\Components\Builder\Block::make('team')
            ->label('👥 Equipo')
            ->schema([
                Forms\Components\TextInput::make('titulo')
                    ->label('Título de la Sección')
                    ->default('Nuestro Equipo'),
                Forms\Components\Textarea::make('descripcion')
                    ->label('Descripción')
                    ->rows(2),
                Forms\Components\Repeater::make('miembros')
                    ->label('Miembros del Equipo')
                    ->schema([
                        Forms\Components\FileUpload::make('foto')
                            ->label('Foto')
                            ->image()
                            ->disk('public')
                            ->directory('team'),
                        Forms\Components\TextInput::make('nombre')
                            ->label('Nombre')
                            ->required(),
                        Forms\Components\TextInput::make('cargo')
                            ->label('Cargo')
                            ->required(),
                        Forms\Components\Textarea::make('bio')
                            ->label('Biografía')
                            ->rows(3),
                        Forms\Components\TextInput::make('twitter')
                            ->label('Twitter')
                            ->url(),
                        Forms\Components\TextInput::make('linkedin')
                            ->label('LinkedIn')
                            ->url(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email(),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
