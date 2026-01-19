@props(['data'])

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        @if(!empty($data['titulo']))
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900">
                {{ $data['titulo'] }}
            </h2>
        @endif

        @if(!empty($data['imagenes']))
            @php
                $columnas = $data['columnas'] ?? '3';
                $gridCols = [
                    '2' => 'grid-cols-1 md:grid-cols-2',
                    '3' => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
                    '4' => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4',
                ];
            @endphp

            <div class="grid {{ $gridCols[$columnas] ?? $gridCols['3'] }} gap-6">
                @foreach($data['imagenes'] as $imagen)
                    <div class="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-2xl transition-shadow duration-300">
                        <img src="{{ Storage::url($imagen) }}"
                             alt="Imagen de galería"
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
