@props(['data'])

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        @if(!empty($data['titulo']))
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900">
                {{ $data['titulo'] }}
            </h2>
        @endif

        @if(!empty($data['miembros']))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min(count($data['miembros']), 4) }} gap-8">
                @foreach($data['miembros'] as $miembro)
                    <div class="text-center group">
                        @if(!empty($miembro['foto']))
                            <img src="{{ Storage::url($miembro['foto']) }}"
                                 alt="{{ $miembro['nombre'] ?? '' }}"
                                 class="w-40 h-40 rounded-full mx-auto mb-4 object-cover border-4 border-gray-200 group-hover:border-blue-600 transition">
                        @else
                            <div class="w-40 h-40 rounded-full mx-auto mb-4 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-5xl font-bold border-4 border-gray-200 group-hover:border-blue-600 transition">
                                {{ strtoupper(substr($miembro['nombre'] ?? 'U', 0, 1)) }}
                            </div>
                        @endif

                        <h3 class="text-xl font-bold text-gray-900 mb-1">
                            {{ $miembro['nombre'] ?? '' }}
                        </h3>

                        <p class="text-blue-600 font-semibold mb-3">
                            {{ $miembro['cargo'] ?? '' }}
                        </p>

                        @if(!empty($miembro['bio']))
                            <p class="text-gray-600 text-sm mb-4">
                                {{ $miembro['bio'] }}
                            </p>
                        @endif

                        @if(!empty($miembro['linkedin']) || !empty($miembro['twitter']))
                            <div class="flex justify-center space-x-3">
                                @if(!empty($miembro['linkedin']))
                                    <a href="{{ $miembro['linkedin'] }}"
                                       target="_blank"
                                       class="text-gray-400 hover:text-blue-700 transition">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                        </svg>
                                    </a>
                                @endif

                                @if(!empty($miembro['twitter']))
                                    <a href="{{ $miembro['twitter'] }}"
                                       target="_blank"
                                       class="text-gray-400 hover:text-sky-500 transition">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
