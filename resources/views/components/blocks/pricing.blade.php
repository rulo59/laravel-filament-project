@props(['data'])

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        @if(!empty($data['titulo']))
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900">
                {{ $data['titulo'] }}
            </h2>
        @endif

        @if(!empty($data['planes']))
            <div class="grid grid-cols-1 md:grid-cols-{{ min(count($data['planes']), 3) }} gap-8 max-w-6xl mx-auto">
                @foreach($data['planes'] as $plan)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden {{ ($plan['destacado'] ?? false) ? 'ring-4 ring-blue-600 transform scale-105' : '' }} hover:shadow-2xl transition">
                        @if($plan['destacado'] ?? false)
                            <div class="bg-blue-600 text-white text-center py-2 font-semibold">
                                Más Popular
                            </div>
                        @endif

                        <div class="p-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                {{ $plan['nombre'] ?? '' }}
                            </h3>

                            <div class="mb-6">
                                <span class="text-5xl font-bold text-gray-900">
                                    {{ $plan['precio'] ?? '' }}
                                </span>
                                @if(!empty($plan['periodo']))
                                    <span class="text-gray-600">{{ $plan['periodo'] }}</span>
                                @endif
                            </div>

                            @if(!empty($plan['descripcion']))
                                <p class="text-gray-600 mb-6">
                                    {{ $plan['descripcion'] }}
                                </p>
                            @endif

                            @if(!empty($plan['caracteristicas']))
                                <ul class="space-y-3 mb-8">
                                    @foreach(explode("\n", $plan['caracteristicas']) as $caracteristica)
                                        @if(trim($caracteristica))
                                            <li class="flex items-start">
                                                <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-gray-700">{{ trim($caracteristica) }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif

                            @if(!empty($plan['boton_texto']))
                                <a href="{{ $plan['boton_url'] ?? '#' }}"
                                   class="block w-full text-center {{ ($plan['destacado'] ?? false) ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-900 hover:bg-gray-800' }} text-white py-3 rounded-lg font-semibold transition">
                                    {{ $plan['boton_texto'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
