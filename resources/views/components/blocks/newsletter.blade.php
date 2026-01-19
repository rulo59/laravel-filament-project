@props(['data'])

<section class="py-16" style="background-color: {{ $data['color_fondo'] ?? '#1F2937' }}">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center text-white">
            @if(!empty($data['titulo']))
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    {{ $data['titulo'] }}
                </h2>
            @endif

            @if(!empty($data['descripcion']))
                <p class="text-lg mb-8 opacity-90">
                    {{ $data['descripcion'] }}
                </p>
            @endif

            <form action="/newsletter" method="POST" class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                @csrf
                <input type="email"
                       name="email"
                       required
                       placeholder="{{ $data['placeholder'] ?? 'Tu correo electrónico' }}"
                       class="flex-1 px-6 py-4 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                <button type="submit"
                        class="bg-white text-gray-900 px-8 py-4 rounded-lg hover:bg-gray-100 transition font-semibold whitespace-nowrap">
                    {{ $data['boton_texto'] ?? 'Suscribirse' }}
                </button>
            </form>

            <p class="text-sm opacity-75 mt-4">
                No spam. Solo contenido de calidad directamente a tu inbox.
            </p>
        </div>
    </div>
</section>
