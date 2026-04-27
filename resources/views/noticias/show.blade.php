@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
        <a href="{{ route('noticias.public') }}" class="group inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[2px] text-marron/60 hover:text-coral transition-colors">
            <span class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm group-hover:bg-coral group-hover:text-white transition-all">←</span>
            Volver a Actualidad
        </a>
        <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-widest text-marron/40">
            <span>Publicado el {{ $noticia->created_at->format('d \d\e F, Y') }}</span>
        </div>
    </div>

    <article class="animate-fade-in">
        <header class="mb-12">
            <h1 class="text-4xl md:text-6xl font-serif font-bold text-chocolate leading-tight mb-8">
                {{ $noticia->titulo }}
            </h1>
            
            <p class="text-xl md:text-2xl text-marron/70 font-serif italic leading-relaxed border-l-4 border-coral pl-6 py-2">
                {{ $noticia->resumen }}
            </p>
        </header>

        @if($noticia->imagen)
        <div class="mb-16 rounded-[3rem] overflow-hidden shadow-2xl border-8 border-white">
            <img src="{{ asset('storage/' . $noticia->imagen) }}" 
                 alt="{{ $noticia->titulo }}" 
                 class="w-full h-auto object-cover max-h-[500px]">
        </div>
        @endif

        <div class="bg-white/50 backdrop-blur-sm rounded-[3rem] p-8 md:p-16 border border-white/40 shadow-sm">
            <div class="prose prose-lg prose-stone max-w-none text-chocolate/80 leading-loose">
                {{-- Usamos nl2br para respetar los saltos de línea del textarea --}}
                {!! nl2br(e($noticia->contenido)) !!}
            </div>
            
            <div class="mt-16 pt-8 border-t border-cremaClaro flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-crema flex items-center justify-center text-xl">🏛️</div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-chocolate">Gabinete de Comunicación</p>
                    <p class="text-[10px] text-marron/50 uppercase tracking-[2px]">Excmo. Ayuntamiento - Bienestar Animal</p>
                </div>
            </div>
        </div>
    </article>

</div>
@endsection