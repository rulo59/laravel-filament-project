<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GlobalBlockResource\Pages;
use App\Filament\Resources\GlobalBlockResource\RelationManagers;
use App\Models\GlobalBlock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

// Importar bloques
use App\Filament\Blocks\HeroBlock;
use App\Filament\Blocks\TextBlock;
use App\Filament\Blocks\GalleryBlock;
use App\Filament\Blocks\CtaBlock;
use App\Filament\Blocks\StatsBlock;
use App\Filament\Blocks\FeaturesBlock;
use App\Filament\Blocks\FaqBlock;
use App\Filament\Blocks\PricingBlock;
use App\Filament\Blocks\VideoBlock;
use App\Filament\Blocks\TeamBlock;
use App\Filament\Blocks\NewsletterBlock;
use App\Filament\Blocks\ColumnsBlock;
use App\Filament\Blocks\HtmlBlock;

class GlobalBlockResource extends Resource
{
    protected static ?string $model = GlobalBlock::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Bloques Globales';

    protected static ?string $modelLabel = 'Bloque Global';

    protected static ?int $navigationSort = 50;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información del Bloque Global')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                if ($operation === 'create') {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            })
                            ->helperText('Nombre descriptivo del bloque global'),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Identificador único (se genera automáticamente)'),

                        Forms\Components\Textarea::make('description')
                            ->label('Descripción')
                            ->rows(2)
                            ->columnSpanFull()
                            ->helperText('Descripción opcional para identificar el uso de este bloque'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Activo')
                            ->default(true)
                            ->helperText('Solo los bloques activos pueden usarse en páginas'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Contenido del Bloque')
                    ->description('Define el contenido que se reutilizará en todas las páginas que usen este bloque')
                    ->schema([
                        Forms\Components\Builder::make('blocks')
                            ->label('')
                            ->blocks([
                                HeroBlock::make(),
                                TextBlock::make(),
                                GalleryBlock::make(),
                                CtaBlock::make(),
                                StatsBlock::make(),
                                FeaturesBlock::make(),
                                FaqBlock::make(),
                                PricingBlock::make(),
                                VideoBlock::make(),
                                TeamBlock::make(),
                                NewsletterBlock::make(),
                                ColumnsBlock::make(),
                                HtmlBlock::make(),
                            ])
                            ->collapsible()
                            ->cloneable()
                            ->reorderable()
                            ->blockNumbers(false)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Descripción')
                    ->limit(50)
                    ->toggleable(),
                    
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('blocks')
                    ->label('Bloques')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state) . ' bloque(s)' : '0 bloques')
                    ->badge()
                    ->color('success'),
                    
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Última modificación')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Estado')
                    ->placeholder('Todos')
                    ->trueLabel('Activos')
                    ->falseLabel('Inactivos'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ReplicateAction::make()
                    ->excludeAttributes(['slug'])
                    ->beforeReplicaSaved(function (GlobalBlock $replica): void {
                        $replica->name = $replica->name . ' (Copia)';
                        $replica->slug = \Illuminate\Support\Str::slug($replica->name) . '-' . time();
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGlobalBlocks::route('/'),
            'create' => Pages\CreateGlobalBlock::route('/create'),
            'edit' => Pages\EditGlobalBlock::route('/{record}/edit'),
        ];
    }
}
