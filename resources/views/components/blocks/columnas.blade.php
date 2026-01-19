@props(['data'])

@php
    $numColumnas = $data['cantidad_columnas'] ?? '2';
    $gridClass = match($numColumnas) {
        '2' => 'md:grid-cols-2',
        '3' => 'md:grid-cols-3',
        '4' => 'md:grid-cols-2 lg:grid-cols-4',
        default => 'md:grid-cols-2'
    };
@endphp

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        @if(!empty($data['columnas']))
            <div class="grid grid-cols-1 {{ $gridClass }} gap-8">
                @foreach($data['columnas'] as $columna)
                    <div class="bg-white rounded-lg shadow-md p-8 hover:shadow-xl transition">
                        @if(!empty($columna['imagen']))
                            <img src="{{ Storage::url($columna['imagen']) }}"
                                 alt="{{ $columna['titulo'] ?? '' }}"
                                 class="w-full h-48 object-cover rounded-lg mb-6">
                        @endif

                        @if(!empty($columna['titulo']))
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                {{ $columna['titulo'] }}
                            </h3>
                        @endif

                        @if(!empty($columna['contenido']))
                            <div class="prose text-gray-600">
                                {!! $columna['contenido'] !!}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
