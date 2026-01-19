<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class ComponentSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Navbar Settings
        Setting::set('navbar_links', [
            ['label' => 'Inicio', 'url' => '/'],
            ['label' => 'Blog', 'url' => '/blog'],
            ['label' => 'Sobre Nosotros', 'url' => '/sobre-nosotros'],
            ['label' => 'Contacto', 'url' => '/contacto'],
        ], 'navbar');

        // Footer Settings
        Setting::set('footer_description', 'Soluciones innovadoras para tu negocio. Transformamos ideas en realidad.', 'footer');
        Setting::set('footer_copyright', '© ' . date('Y') . ' TuEmpresa. Todos los derechos reservados.', 'footer');
        Setting::set('footer_columns', [
            [
                'title' => 'Enlaces Rápidos',
                'links' => [
                    ['label' => 'Inicio', 'url' => '/'],
                    ['label' => 'Blog', 'url' => '/blog'],
                    ['label' => 'Servicios', 'url' => '/servicios'],
                ]
            ],
            [
                'title' => 'Recursos',
                'links' => [
                    ['label' => 'Ayuda', 'url' => '/ayuda'],
                    ['label' => 'FAQ', 'url' => '/faq'],
                    ['label' => 'Términos', 'url' => '/terminos'],
                ]
            ],
        ], 'footer');

        // WhatsApp Settings
        Setting::set('whatsapp_number', '34600000000', 'whatsapp');
        Setting::set('whatsapp_message', '¡Hola! Estoy interesado en sus servicios.', 'whatsapp');

        // Contact Form Settings
        Setting::set('contact_email', 'info@tuempresa.com', 'contact');
        Setting::set('contact_title', 'Contáctanos', 'contact');
        Setting::set('contact_subtitle', 'Déjanos un mensaje y te responderemos pronto.', 'contact');
    }
}
