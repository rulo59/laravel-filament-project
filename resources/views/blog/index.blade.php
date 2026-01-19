@extends('layouts.app')

@section('title', 'Blog')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Blog</h1>
            <p class="text-gray-600">Descubre nuestros últimos artículos</p>
        </header>

        <!-- Grid de Posts -->
        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                @foreach($posts as $post)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <!-- Imagen -->
                        @if($post->cabecera)
                            <img src="{{ Storage::url($post->cabecera) }}"
                                 alt="{{ $post->titular }}"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                        @endif

                        <!-- Contenido -->
                        <div class="p-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors">
                                <a href="{{ route('blog.show', $post) }}">{{ $post->titular }}</a>
                            </h2>

                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ Str::limit(strip_tags($post->contenido), 150) }}
                            </p>

                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">
                                    {{ $post->created_at->format('d M, Y') }}
                                </span>

                                <a href="{{ route('blog.show', $post) }}"
                                   class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                    Leer más →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Paginación (solo si hay paginación) -->
            @if(method_exists($posts, 'links'))
                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-2xl font-semibold text-gray-700 mb-2">No hay posts publicados</h3>
                <p class="text-gray-500">Vuelve pronto para ver nuevos contenidos</p>
            </div>
        @endif
    </div>
@endsection
