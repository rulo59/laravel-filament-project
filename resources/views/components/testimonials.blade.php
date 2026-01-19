@props(['title' => 'Lo que dicen nuestros clientes'])

@php
    $testimonials = \App\Models\Setting::get('testimonials', []);
@endphp

@if(count($testimonials) > 0)
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-12">{{ $title }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
                <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition">
                    <div class="flex items-center mb-4">
                        @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "{{ $testimonial['content'] }}"
                    </p>
                    <div class="flex items-center">
                        @if($testimonial['photo'] ?? false)
                            <img src="{{ Storage::url($testimonial['photo']) }}"
                                 alt="{{ $testimonial['name'] }}"
                                 class="w-12 h-12 rounded-full mr-4 object-cover">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($testimonial['name']) }}&background=3B82F6&color=fff"
                                 alt="{{ $testimonial['name'] }}"
                                 class="w-12 h-12 rounded-full mr-4">
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $testimonial['name'] }}</p>
                            <p class="text-sm text-gray-500">{{ $testimonial['position'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
                        <p class="font-semibold text-gray-900">Ana Martínez</p>
                        <p class="text-sm text-gray-500">Fundadora, DesignHub</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
