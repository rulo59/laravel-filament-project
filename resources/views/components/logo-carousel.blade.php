@props(['speed' => 'slow'])

@php
    $duration = match($speed) {
        'fast' => '20s',
        'normal' => '30s',
        'slow' => '40s',
        default => '30s'
    };

    $logos = \App\Models\Setting::get('logos', []);
@endphp

@if(count($logos) > 0)
<section class="py-12 bg-white overflow-hidden">
    <div class="container mx-auto px-4">
        <h3 class="text-2xl font-bold text-center text-gray-900 mb-8">Nuestros Clientes</h3>

        <div class="relative">
            <div class="flex animate-scroll" style="animation-duration: {{ $duration }}">
                <!-- Logos (duplicados para efecto infinito) -->
                <div class="flex space-x-12 min-w-max">
                    @for($i = 0; $i < 2; $i++)
                        @foreach($logos as $logo)
                            <div class="flex items-center justify-center h-24 w-40 grayscale hover:grayscale-0 transition">
                                @if($logo['url'] ?? false)
                                    <a href="{{ $logo['url'] }}" target="_blank" rel="noopener">
                                        <img src="{{ Storage::url($logo['image']) }}" alt="{{ $logo['alt'] }}" class="max-h-full max-w-full">
                                    </a>
                                @else
                                    <img src="{{ Storage::url($logo['image']) }}" alt="{{ $logo['alt'] }}" class="max-h-full max-w-full">
                                @endif
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<style>
    @keyframes scroll {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }
    .animate-scroll {
        animation: scroll linear infinite;
    }
    .animate-scroll:hover {
        animation-play-state: paused;
    }
</style>
