@props(['data'])

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        @if(!empty($data['items']))
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-{{ min(count($data['items']), 4) }} gap-8">
                @foreach($data['items'] as $item)
                    <div class="text-center">
                        <div class="text-5xl md:text-6xl font-bold text-blue-600 mb-2">
                            {{ $item['numero'] ?? '0' }}{{ $item['sufijo'] ?? '' }}
                        </div>
                        <div class="text-gray-600 text-lg">
                            {{ $item['titulo'] ?? '' }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
