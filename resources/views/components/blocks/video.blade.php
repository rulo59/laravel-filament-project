@props(['data'])

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        @if(!empty($data['titulo']))
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4 text-gray-900">
                {{ $data['titulo'] }}
            </h2>
        @endif

        <div class="max-w-4xl mx-auto">
            @if(!empty($data['url']))
                @php
                    $url = $data['url'];
                    $aspectRatio = $data['aspecto'] ?? '16/9';
                    $paddingMap = [
                        '16/9' => 'pt-[56.25%]',
                        '4/3' => 'pt-[75%]',
                        '1/1' => 'pt-[100%]',
                    ];
                    $padding = $paddingMap[$aspectRatio] ?? 'pt-[56.25%]';

                    // Convertir URL de YouTube a embed
                    if (str_contains($url, 'youtube.com/watch')) {
                        preg_match('/[?&]v=([^&]+)/', $url, $matches);
                        $videoId = $matches[1] ?? null;
                        if ($videoId) {
                            $url = "https://www.youtube.com/embed/{$videoId}";
                        }
                    } elseif (str_contains($url, 'youtu.be/')) {
                        $videoId = basename(parse_url($url, PHP_URL_PATH));
                        $url = "https://www.youtube.com/embed/{$videoId}";
                    }

                    // Convertir URL de Vimeo a embed
                    if (str_contains($url, 'vimeo.com/')) {
                        $videoId = basename(parse_url($url, PHP_URL_PATH));
                        $url = "https://player.vimeo.com/video/{$videoId}";
                    }
                @endphp

                <div class="relative {{ $padding }} rounded-lg overflow-hidden shadow-2xl">
                    @if(str_contains($url, 'iframe') || str_contains($url, '<'))
                        {!! $url !!}
                    @else
                        <iframe class="absolute top-0 left-0 w-full h-full"
                                src="{{ $url }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                        </iframe>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
