@extends('layouts.app')

@section('title', 'Ejemplo de Componentes')

@section('content')
    <!-- Hero con Navbar Transparente -->
    <section class="relative h-screen flex items-center justify-center bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="relative z-10 container mx-auto px-4 text-center text-white">
            <h1 class="text-5xl md:text-7xl font-bold mb-6">
                Bienvenido a Tu Sitio
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto opacity-90">
                Descubre cómo nuestros componentes pueden transformar tu experiencia web
            </p>
            <a href="#contacto" class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl">
                Comenzar Ahora
            </a>
        </div>
    </section>

    <!-- Carousel de Logos -->
    <x-logo-carousel speed="normal" />

    <!-- Testimonios -->
    <x-testimonials title="Lo que dicen nuestros clientes" />

    <!-- Formulario de Contacto -->
    <x-contact-form
        title="¿Tienes alguna pregunta?"
        description="Estamos aquí para ayudarte. Déjanos un mensaje y te responderemos pronto."
    />
@endsection

@push('scripts')
<script>
    // Navbar transparente solo en el hero
    const navbar = document.querySelector('nav');
    const hero = document.querySelector('section');

    window.addEventListener('scroll', function() {
        if (window.scrollY > hero.offsetHeight - 100) {
            navbar.classList.remove('bg-transparent', 'absolute');
            navbar.classList.add('bg-white', 'shadow-md', 'sticky', 'top-0');
        } else {
            navbar.classList.add('bg-transparent', 'absolute');
            navbar.classList.remove('bg-white', 'shadow-md', 'sticky', 'top-0');
        }
    });
</script>
@endpush
