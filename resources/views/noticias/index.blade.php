@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-16 text-center">
        <span class="text-coral text-xs font-bold uppercase tracking-[4px] bg-coral/5 px-4 py-2 rounded-full">Actualidad Municipal</span>
        <h2 class="text-5xl font-serif font-bold text-chocolate mt-6">Noticias y Avisos</h2>
        <p class="text-marron/60 mt-4 text-lg max-w-2xl mx-auto italic">
            Mantente informado sobre las últimas novedades, campañas y eventos de bienestar animal en nuestro municipio.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($noticias as $noticia)
            <article class="group bg-white rounded-[2.5rem] overflow-hidden border border-cremaClaro shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 flex flex-col">
                
                <div class="relative h-64 overflow-hidden">
                    @if($noticia->imagen)
                        <img src="{{ asset('storage/' . $noticia->imagen) }}" 
                             alt="{{ $noticia->titulo }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full bg-orange-50 flex items-center justify-center text-4xl">📰</div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur-md text-chocolate text-[10px] font-bold uppercase tracking-widest px-4 py-2 rounded-xl shadow-sm">
                            {{ $noticia->created_at->format('d M, Y') }}
                        </span>
                    </div>
                </div>

                <div class="p-8 flex-grow flex flex-col">
                    <h3 class="text-xl font-serif font-bold text-chocolate group-hover:text-coral transition-colors leading-tight mb-4">
                        {{ $noticia->titulo }}
                    </h3>
                    
                    <p class="text-marron/70 text-sm leading-relaxed mb-6 line-clamp-3">
                        {{ $noticia->resumen }}
                    </p>

                    <div class="mt-auto pt-6 border-t border-cremaClaro/50">
                        <a href="{{ route('noticias.show', $noticia->slug) }}" 
                           class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-marron hover:text-coral transition-colors">
                            Leer noticia completa
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full py-20 text-center">
                <span class="text-5xl mb-4 block">🍃</span>
                <h3 class="text-xl font-serif text-marron/50 italic">No hay noticias publicadas en este momento.</h3>
            </div>
        @endforelse
    </div>

    <div class="mt-16">
        {{ $noticias->links() }}
    </div>
</div>
@endsection