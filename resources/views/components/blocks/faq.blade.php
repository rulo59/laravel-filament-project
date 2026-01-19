@props(['data'])

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            @if(!empty($data['titulo']))
                <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900">
                    {{ $data['titulo'] }}
                </h2>
            @endif

            @if(!empty($data['preguntas']))
                <div class="space-y-4">
                    @foreach($data['preguntas'] as $index => $item)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <button type="button"
                                    class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition faq-toggle"
                                    onclick="toggleFaq({{ $index }})">
                                <span class="font-semibold text-gray-900 text-lg">
                                    {{ $item['pregunta'] ?? '' }}
                                </span>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform faq-icon-{{ $index }}"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div class="px-6 pb-4 hidden faq-content-{{ $index }}">
                                <p class="text-gray-600">
                                    {{ $item['respuesta'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<script>
function toggleFaq(index) {
    const content = document.querySelector(`.faq-content-${index}`);
    const icon = document.querySelector(`.faq-icon-${index}`);

    content.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}
</script>
