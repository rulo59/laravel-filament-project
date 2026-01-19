@props(['transparent' => false])

@php
    $logo = \App\Models\Setting::get('navbar_logo');
    $links = \App\Models\Setting::get('navbar_links', [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Blog', 'url' => '/blog'],
    ]);
@endphp

<nav class="{{ $transparent ? 'bg-transparent absolute w-full z-50' : 'bg-white shadow-md' }}">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-bold {{ $transparent ? 'text-white' : 'text-gray-900' }}">
                    @if($logo)
                        <img src="{{ Storage::url($logo) }}" alt="Logo" class="h-12">
                    @else
                        TuLogo
                    @endif
                </a>
            </div>

            <!-- Menú Desktop -->
            <div class="hidden md:flex items-center space-x-8">
                @foreach($links as $link)
                    <a href="{{ $link['url'] }}" class="hover:text-blue-600 transition {{ $transparent ? 'text-white' : 'text-gray-700' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>

            <!-- Botón CTA -->
            <div class="hidden md:block">
                <a href="#contacto" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Comenzar
                </a>
            </div>

            <!-- Botón Menú Mobile -->
            <button id="mobile-menu-button" class="md:hidden {{ $transparent ? 'text-white' : 'text-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Menú Mobile -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            @foreach($links as $link)
                <a href="{{ $link['url'] }}" class="block py-2 {{ $transparent ? 'text-white' : 'text-gray-700' }} hover:text-blue-600">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        document.getElementById('mobile-menu')?.classList.toggle('hidden');
    });
</script>
