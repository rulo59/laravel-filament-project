@props(['data'])

<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <!-- Imagen de fondo -->
    @if(!empty($data['imagen']))
        <div class="absolute inset-0 z-0">
            <img src="{{ Storage::url($data['imagen']) }}"
                 alt="{{ $data['titulo'] ?? '' }}"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div>
        </div>
    @else
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-blue-600 to-purple-600"></div>
    @endif

    <!-- Contenido -->
    <div class="relative z-10 container mx-auto px-4 text-center text-white">
        @if(!empty($data['titulo']))
            <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fade-in">
                {{ $data['titulo'] }}
            </h1>
        @endif

        @if(!empty($data['subtitulo']))
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto opacity-90">
                {{ $data['subtitulo'] }}
            </p>
        @endif

        @if(!empty($data['boton_texto']) && !empty($data['boton_url']))
            <a href="{{ $data['boton_url'] }}"
               class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl">
                {{ $data['boton_texto'] }}
            </a>
        @endif
    </div>
</section>
