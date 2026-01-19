<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

// Importar todas las clases de bloques
use App\Filament\Blocks\GlobalBlockReferenceBlock;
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

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Páginas';

    protected static ?string $modelLabel = 'Página';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Página')
                    ->schema([
                        Forms\Components\TextInput::make('titulo')
                            ->label('Título')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                if ($operation === 'create') {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Se genera automáticamente del título'),

                        Forms\Components\Toggle::make('publicado')
                            ->label('Publicar')
                            ->default(false)
                            ->inline(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Constructor de Página')
                    ->schema([
                        Forms\Components\Builder::make('bloques')
                            ->label('')
                            ->blockPickerColumns(2)
                            ->blockPickerWidth('3xl')
                            ->blocks([
                                // Bloque Global (se mostrará primero y destacado)
                                GlobalBlockReferenceBlock::make(),

                                // Bloques de Contenido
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
                Tables\Columns\TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\IconColumn::make('publicado')
                    ->label('Publicado')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('publicado')
                    ->label('Publicado')
                    ->boolean()
                    ->trueLabel('Solo publicadas')
                    ->falseLabel('Solo borradores')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Ver')
                    ->icon('heroicon-o-eye')
                    ->url(fn (\App\Models\Page $record) => route('page.show', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('regenerate')
                    ->label('Regenerar Estático')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (\App\Models\Page $record) {
                        app(\App\Services\StaticGenerator::class)->generatePage($record);
                        \Filament\Notifications\Notification::make()
                            ->title('Estático regenerado')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\ReplicateAction::make()
                    ->label('Duplicar')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('gray')
                    ->excludeAttributes(['slug'])
                    ->beforeReplicaSaved(function (\App\Models\Page $replica): void {
                        $replica->titulo = $replica->titulo . ' (Copia)';
                        $replica->slug = \Illuminate\Support\Str::slug($replica->titulo) . '-' . time();
                        $replica->publicado = false;
                    })
                    ->successNotificationTitle('Página duplicada correctamente'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('regenerate_all')
                    ->label('🔄 Regenerar Todos los Estáticos')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Regenerar todos los archivos estáticos')
                    ->modalDescription('Esto regenerará todos los posts, páginas y el índice del blog. Puede tardar unos segundos.')
                    ->action(function () {
                        $stats = app(\App\Services\StaticGenerator::class)->regenerateAll();
                        \Filament\Notifications\Notification::make()
                            ->title('Todos los estáticos regenerados')
                            ->body("Posts: {$stats['posts']} | Páginas: {$stats['pages']}")
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
