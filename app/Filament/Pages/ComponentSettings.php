<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use App\Models\Setting;

class ComponentSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.component-settings';

    protected static ?string $navigationLabel = 'Componentes Globales';

    protected static ?string $title = 'Configuración de Componentes';

    protected static ?int $navigationSort = 99;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            // Navbar
            'navbar_logo' => Setting::get('navbar_logo', ''),
            'navbar_links' => Setting::get('navbar_links', [
                ['label' => 'Inicio', 'url' => '/'],
                ['label' => 'Blog', 'url' => '/blog'],
            ]),

            // Footer
            'footer_copyright' => Setting::get('footer_copyright', '© 2026 Tu Empresa. Todos los derechos reservados.'),
            'footer_description' => Setting::get('footer_description', 'Descripción de tu empresa aquí.'),
            'footer_columns' => Setting::get('footer_columns', [
                [
                    'title' => 'Empresa',
                    'links' => [
                        ['label' => 'Nosotros', 'url' => '/nosotros'],
                        ['label' => 'Contacto', 'url' => '/contacto'],
                    ]
                ],
            ]),

            // WhatsApp
            'whatsapp_number' => Setting::get('whatsapp_number', '34600000000'),
            'whatsapp_message' => Setting::get('whatsapp_message', '¡Hola! Estoy interesado en sus servicios.'),

            // Contact Form
            'contact_email' => Setting::get('contact_email', 'info@tuempresa.com'),
            'contact_title' => Setting::get('contact_title', 'Contáctanos'),
            'contact_subtitle' => Setting::get('contact_subtitle', 'Envíanos un mensaje y te responderemos pronto.'),

            // Logo Carousel
            'logos' => Setting::get('logos', []),

            // Testimonials
            'testimonials' => Setting::get('testimonials', []),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Components')
                    ->tabs([
                        // Tab 1: Navbar
                        Forms\Components\Tabs\Tab::make('🧭 Navbar')
                            ->schema([
                                Forms\Components\Section::make('Configuración del Navbar')
                                    ->schema([
                                        Forms\Components\FileUpload::make('navbar_logo')
                                            ->label('Logo')
                                            ->image()
                                            ->disk('public')
                                            ->directory('settings')
                                            ->imageEditor(),

                                        Forms\Components\Repeater::make('navbar_links')
                                            ->label('Enlaces del Menú')
                                            ->schema([
                                                Forms\Components\TextInput::make('label')
                                                    ->label('Texto')
                                                    ->required(),
                                                Forms\Components\TextInput::make('url')
                                                    ->label('URL')
                                                    ->required()
                                                    ->placeholder('/pagina'),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(3)
                                            ->reorderable()
                                            ->collapsible(),
                                    ]),
                            ]),

                        // Tab 2: Footer
                        Forms\Components\Tabs\Tab::make('🦶 Footer')
                            ->schema([
                                Forms\Components\Section::make('Configuración del Footer')
                                    ->schema([
                                        Forms\Components\Textarea::make('footer_description')
                                            ->label('Descripción')
                                            ->rows(3),

                                        Forms\Components\Repeater::make('footer_columns')
                                            ->label('Columnas del Footer')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Título de la Columna')
                                                    ->required(),
                                                Forms\Components\Repeater::make('links')
                                                    ->label('Enlaces')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('label')
                                                            ->label('Texto')
                                                            ->required(),
                                                        Forms\Components\TextInput::make('url')
                                                            ->label('URL')
                                                            ->required(),
                                                    ])
                                                    ->columns(2)
                                                    ->defaultItems(2)
                                                    ->collapsible(),
                                            ])
                                            ->defaultItems(3)
                                            ->collapsible(),

                                        Forms\Components\TextInput::make('footer_copyright')
                                            ->label('Texto de Copyright')
                                            ->required(),
                                    ]),
                            ]),

                        // Tab 3: WhatsApp
                        Forms\Components\Tabs\Tab::make('💬 WhatsApp')
                            ->schema([
                                Forms\Components\Section::make('Botón de WhatsApp')
                                    ->schema([
                                        Forms\Components\TextInput::make('whatsapp_number')
                                            ->label('Número de WhatsApp')
                                            ->required()
                                            ->placeholder('34600000000')
                                            ->helperText('Sin espacios ni caracteres especiales. Incluye código de país.'),

                                        Forms\Components\Textarea::make('whatsapp_message')
                                            ->label('Mensaje Predeterminado')
                                            ->rows(3)
                                            ->required(),
                                    ]),
                            ]),

                        // Tab 4: Formulario de Contacto
                        Forms\Components\Tabs\Tab::make('📧 Formulario de Contacto')
                            ->schema([
                                Forms\Components\Section::make('Configuración del Formulario')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_email')
                                            ->label('Email de Destino')
                                            ->email()
                                            ->required()
                                            ->helperText('A este email llegarán los mensajes del formulario'),

                                        Forms\Components\TextInput::make('contact_title')
                                            ->label('Título del Formulario')
                                            ->required(),

                                        Forms\Components\Textarea::make('contact_subtitle')
                                            ->label('Subtítulo')
                                            ->rows(2),
                                    ]),
                            ]),

                        // Tab 5: Carrusel de Logos
                        Forms\Components\Tabs\Tab::make('🏢 Carrusel de Logos')
                            ->schema([
                                Forms\Components\Section::make('Logos de Empresas/Clientes')
                                    ->schema([
                                        Forms\Components\Repeater::make('logos')
                                            ->label('Logos')
                                            ->schema([
                                                Forms\Components\FileUpload::make('image')
                                                    ->label('Logo')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('logos')
                                                    ->required(),
                                                Forms\Components\TextInput::make('alt')
                                                    ->label('Texto Alternativo')
                                                    ->required()
                                                    ->placeholder('Nombre de la empresa'),
                                                Forms\Components\TextInput::make('url')
                                                    ->label('URL (opcional)')
                                                    ->url(),
                                            ])
                                            ->columns(3)
                                            ->defaultItems(0)
                                            ->reorderable()
                                            ->collapsible(),
                                    ]),
                            ]),

                        // Tab 6: Testimonios
                        Forms\Components\Tabs\Tab::make('⭐ Testimonios')
                            ->schema([
                                Forms\Components\Section::make('Testimonios de Clientes')
                                    ->schema([
                                        Forms\Components\Repeater::make('testimonials')
                                            ->label('Testimonios')
                                            ->schema([
                                                Forms\Components\FileUpload::make('photo')
                                                    ->label('Foto')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('testimonials')
                                                    ->avatar()
                                                    ->imageEditor(),
                                                Forms\Components\TextInput::make('name')
                                                    ->label('Nombre')
                                                    ->required(),
                                                Forms\Components\TextInput::make('position')
                                                    ->label('Cargo/Empresa')
                                                    ->required(),
                                                Forms\Components\Textarea::make('content')
                                                    ->label('Testimonio')
                                                    ->required()
                                                    ->rows(4),
                                                Forms\Components\Select::make('rating')
                                                    ->label('Calificación')
                                                    ->options([
                                                        5 => '5 estrellas',
                                                        4 => '4 estrellas',
                                                        3 => '3 estrellas',
                                                    ])
                                                    ->default(5)
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->reorderable()
                                            ->collapsible(),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            $group = $this->determineGroup($key);
            Setting::set($key, $value, $group);
        }

        Notification::make()
            ->title('Configuración guardada')
            ->success()
            ->send();
    }

    protected function determineGroup(string $key): string
    {
        if (str_starts_with($key, 'navbar_')) {
            return 'navbar';
        } elseif (str_starts_with($key, 'footer_')) {
            return 'footer';
        } elseif (str_starts_with($key, 'whatsapp_')) {
            return 'whatsapp';
        } elseif (str_starts_with($key, 'contact_')) {
            return 'contact';
        } elseif ($key === 'logos') {
            return 'logos';
        } elseif ($key === 'testimonials') {
            return 'testimonials';
        }

        return 'general';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar Cambios')
                ->action('save'),
        ];
    }
}
