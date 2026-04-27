@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    
    <div class="relative overflow-hidden rounded-[3rem] bg-[#F0DEC4] mb-16 shadow-sm border border-[#7A4F2D]/10">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-[#E8937A]/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-64 h-64 bg-[#7A4F2D]/5 rounded-full blur-2xl"></div>

        <div class="relative z-10 px-8 py-16 md:py-20 text-center">
            <span class="inline-block bg-[#D94F3D]/10 text-[#D94F3D] font-bold text-[10px] uppercase tracking-[4px] px-5 py-2 rounded-full mb-6 border border-[#D94F3D]/20">
                Comunicación Oficial
            </span>
            <h2 class="text-4xl md:text-6xl font-serif font-bold text-[#4A2810] leading-tight mb-6">
                Actualidad y <span class="italic font-normal text-[#7A4F2D]">Noticias</span>
            </h2>
            <p class="text-[#7A4F2D] text-lg max-w-2xl mx-auto leading-relaxed italic opacity-90">
                Sigue el día a día de las iniciativas, eventos y avisos importantes sobre la protección animal en nuestro municipio.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($noticias as $noticia)
            <article class="group bg-white rounded-[2.5rem] overflow-hidden border border-[#7A4F2D]/10 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col relative">
                
                <div class="absolute top-5 right-5 z-20">
                    <div class="bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl shadow-sm border border-white/50 text-center">
                        <span class="block text-[#D94F3D] font-bold text-lg leading-none">{{ $noticia->created_at->format('d') }}</span>
                        <span class="block text-[#4A2810] text-[9px] uppercase font-bold tracking-tighter">{{ $noticia->created_at->format('M') }}</span>
                    </div>
                </div>

                <div class="relative h-72 overflow-hidden">
                    @if($noticia->imagen)
                        <img src="{{ asset('storage/' . $noticia->imagen) }}" 
                             alt="{{ $noticia->titulo }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 ease-out">
                    @else
                        <div class="w-full h-full bg-[#F5E6D3] flex items-center justify-center">
                            <span class="text-6xl opacity-20">🐾</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-[#4A2810]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="p-8 flex-grow flex flex-col bg-white relative">
                    <h3 class="text-2xl font-serif font-bold text-[#4A2810] group-hover:text-[#D94F3D] transition-colors leading-tight mb-4">
                        {{ $noticia->titulo }}
                    </h3>
                    
                    <p class="text-[#7A4F2D]/80 text-sm leading-relaxed mb-8 line-clamp-3">
                        {{ $noticia->resumen }}
                    </p>

                    <div class="mt-auto pt-6 border-t border-[#F5E6D3]">
                        <a href="{{ route('noticias.show', $noticia->slug) }}" 
                           class="inline-flex items-center gap-3 text-[10px] font-bold uppercase tracking-[2px] text-[#7A4F2D] group-hover:text-[#D94F3D] transition-colors">
                            Continuar leyendo
                            <span class="w-8 h-8 rounded-full bg-[#F5E6D3] flex items-center justify-center group-hover:bg-[#D94F3D] group-hover:text-white transition-all transform group-hover:translate-x-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full py-32 text-center bg-white/30 rounded-[3rem] border-2 border-dashed border-[#7A4F2D]/10">
                <div class="w-20 h-20 bg-[#F0DEC4] rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl">📭</span>
                </div>
                <h3 class="text-2xl font-serif text-[#4A2810] mb-2">No hay noticias hoy</h3>
                <p class="text-[#7A4F2D]/60 italic">Vuelve pronto para conocer las novedades del municipio.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-20 flex justify-center">
        <div class="inline-block bg-white px-6 py-4 rounded-3xl shadow-sm border border-[#7A4F2D]/5">
            {{ $noticias->links() }}
        </div>
    </div>
</div>

<style>
    /* Personalización sutil para la paginación de Laravel */
    .pagination { @apply flex gap-2; }
    .page-item { @apply rounded-xl overflow-hidden; }
    .page-link { @apply border-none bg-transparent text-[#7A4F2D] font-bold text-xs; }
    .active .page-link { @apply bg-[#D94F3D] text-white; }
</style>
@endsection