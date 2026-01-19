<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Blog Posts';

    protected static ?string $modelLabel = 'Post';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información del Post')
                    ->schema([
                        Forms\Components\TextInput::make('titular')
                            ->label('Título')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                if ($operation === 'create') {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            })
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Se genera automáticamente del título, pero puedes modificarlo')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('cabecera')
                            ->label('Imagen de Cabecera')
                            ->image()
                            ->imageEditor()
                            ->directory('posts/headers')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('contenido')
                            ->label('Contenido')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                            ]),

                        Forms\Components\Toggle::make('publicado')
                            ->label('Publicar')
                            ->default(false)
                            ->inline(false),
                    ]),

                Forms\Components\Section::make('Redes Sociales')
                    ->schema([
                        Forms\Components\TextInput::make('facebook')
                            ->label('Facebook')
                            ->url()
                            ->placeholder('https://facebook.com/tu-perfil')
                            ->prefixIcon('heroicon-o-globe-alt'),

                        Forms\Components\TextInput::make('twitter')
                            ->label('Twitter/X')
                            ->url()
                            ->placeholder('https://twitter.com/tu-usuario')
                            ->prefixIcon('heroicon-o-globe-alt'),

                        Forms\Components\TextInput::make('instagram')
                            ->label('Instagram')
                            ->url()
                            ->placeholder('https://instagram.com/tu-usuario')
                            ->prefixIcon('heroicon-o-globe-alt'),

                        Forms\Components\TextInput::make('linkedin')
                            ->label('LinkedIn')
                            ->url()
                            ->placeholder('https://linkedin.com/in/tu-perfil')
                            ->prefixIcon('heroicon-o-globe-alt'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cabecera')
                    ->label('Imagen')
                    ->circular(),

                Tables\Columns\TextColumn::make('titular')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\IconColumn::make('publicado')
                    ->label('Publicado')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('publicado')
                    ->label('Publicado')
                    ->boolean()
                    ->trueLabel('Solo publicados')
                    ->falseLabel('Solo borradores')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Ver')
                    ->icon('heroicon-o-eye')
                    ->url(fn (\App\Models\Post $record) => route('blog.show', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('regenerate')
                    ->label('Regenerar Estático')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (\App\Models\Post $record) {
                        app(\App\Services\StaticGenerator::class)->generatePost($record);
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
                    ->beforeReplicaSaved(function (\App\Models\Post $replica): void {
                        $replica->titular = $replica->titular . ' (Copia)';
                        $replica->slug = \Illuminate\Support\Str::slug($replica->titular) . '-' . time();
                        $replica->publicado = false;
                    })
                    ->successNotificationTitle('Post duplicado correctamente'),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
