@props(['data'])

<section class="py-20" style="background-color: {{ $data['color_fondo'] ?? '#3B82F6' }}">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center text-white">
            @if(!empty($data['titulo']))
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    {{ $data['titulo'] }}
                </h2>
            @endif

            @if(!empty($data['descripcion']))
                <p class="text-xl mb-8 opacity-90">
                    {{ $data['descripcion'] }}
                </p>
            @endif

            @if(!empty($data['boton_texto']) && !empty($data['boton_url']))
                <a href="{{ $data['boton_url'] }}"
                   class="inline-block bg-white text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl">
                    {{ $data['boton_texto'] }}
                </a>
            @endif
        </div>
    </div>
</section>
