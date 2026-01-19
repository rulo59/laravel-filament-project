@extends('layouts.app')

@section('title', $page->titulo)

@section('content')
    @if(!empty($page->bloques))
        @foreach($page->bloques as $bloque)
            @php
                $tipo = $bloque['type'] ?? null;
                $data = $bloque['data'] ?? [];
            @endphp

            @if($tipo === 'global_block_reference')
                {{-- Renderizar bloque global --}}
                @php
                    $globalBlockId = $data['global_block_id'] ?? null;
                    $globalBlock = $globalBlockId ? \App\Models\GlobalBlock::active()->find($globalBlockId) : null;
                @endphp
                
                @if($globalBlock && !empty($globalBlock->blocks))
                    @foreach($globalBlock->blocks as $globalBloque)
                        @php
                            $globalTipo = $globalBloque['type'] ?? null;
                            $globalData = $globalBloque['data'] ?? [];
                        @endphp

                        @if($globalTipo === 'hero')
                            <x-blocks.hero :data="$globalData" />
                        @elseif($globalTipo === 'texto')
                            <x-blocks.texto :data="$globalData" />
                        @elseif($globalTipo === 'galeria')
                            <x-blocks.galeria :data="$globalData" />
                        @elseif($globalTipo === 'cta')
                            <x-blocks.cta :data="$globalData" />
                        @elseif($globalTipo === 'estadisticas')
                            <x-blocks.estadisticas :data="$globalData" />
                        @elseif($globalTipo === 'features')
                            <x-blocks.features :data="$globalData" />
                        @elseif($globalTipo === 'faq')
                            <x-blocks.faq :data="$globalData" />
                        @elseif($globalTipo === 'pricing')
                            <x-blocks.pricing :data="$globalData" />
                        @elseif($globalTipo === 'video')
                            <x-blocks.video :data="$globalData" />
                        @elseif($globalTipo === 'team')
                            <x-blocks.team :data="$globalData" />
                        @elseif($globalTipo === 'newsletter')
                            <x-blocks.newsletter :data="$globalData" />
                        @elseif($globalTipo === 'columnas')
                            <x-blocks.columnas :data="$globalData" />
                        @elseif($globalTipo === 'html')
                            <x-blocks.html :data="$globalData" />
                        @endif
                    @endforeach
                @endif
            @elseif($tipo === 'hero')
                <x-blocks.hero :data="$data" />
            @elseif($tipo === 'texto')
                <x-blocks.texto :data="$data" />
            @elseif($tipo === 'galeria')
                <x-blocks.galeria :data="$data" />
            @elseif($tipo === 'cta')
                <x-blocks.cta :data="$data" />
            @elseif($tipo === 'estadisticas')
                <x-blocks.estadisticas :data="$data" />
            @elseif($tipo === 'features')
                <x-blocks.features :data="$data" />
            @elseif($tipo === 'faq')
                <x-blocks.faq :data="$data" />
            @elseif($tipo === 'pricing')
                <x-blocks.pricing :data="$data" />
            @elseif($tipo === 'video')
                <x-blocks.video :data="$data" />
            @elseif($tipo === 'team')
                <x-blocks.team :data="$data" />
            @elseif($tipo === 'newsletter')
                <x-blocks.newsletter :data="$data" />
            @elseif($tipo === 'columnas')
                <x-blocks.columnas :data="$data" />
            @elseif($tipo === 'html')
                <x-blocks.html :data="$data" />
            @endif
        @endforeach
    @else
        <div class="min-h-screen flex items-center justify-center">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $page->titulo }}</h1>
                <p class="text-gray-600">Esta página aún no tiene contenido.</p>
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in {
        animation: fade-in 1s ease-out;
    }
</style>
@endpush
