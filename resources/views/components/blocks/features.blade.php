@props(['data'])

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        @if(!empty($data['titulo']))
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900">
                {{ $data['titulo'] }}
            </h2>
        @endif

        @if(!empty($data['items']))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($data['items'] as $item)
                    <div class="text-center group">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 transition-colors">
                            <span class="text-4xl">
                                @switch($item['icono'] ?? 'star')
                                    @case('rocket') 🚀 @break
                                    @case('star') ⭐ @break
                                    @case('heart') ❤️ @break
                                    @case('lightning') ⚡ @break
                                    @case('shield') 🛡️ @break
                                    @case('clock') ⏱️ @break
                                    @case('chart') 📊 @break
                                    @case('lock') 🔒 @break
                                    @default ⭐
                                @endswitch
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            {{ $item['titulo'] ?? '' }}
                        </h3>
                        @if(!empty($item['descripcion']))
                            <p class="text-gray-600">
                                {{ $item['descripcion'] }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
