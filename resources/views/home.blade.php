@extends('layouts.app')

@section('content')

<div class="relative overflow-hidden rounded-3xl bg-[#F0DEC4] mb-12 shadow-sm border border-[#7A4F2D]/10">
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-[#E8937A]/20 rounded-full blur-3xl"></div>
    
    <div class="max-w-5xl mx-auto px-8 py-16 md:py-24 relative z-10">
        <div class="text-center">
            <span class="inline-block bg-[#D94F3D]/10 text-[#D94F3D] font-bold text-xs uppercase tracking-[3px] px-4 py-1.5 rounded-full mb-6 border border-[#D94F3D]/20">
                Área de Salud y Medio Ambiente
            </span>
            <h1 class="text-4xl md:text-6xl font-serif font-bold text-[#4A2810] leading-tight mb-6">
                Comprometidos con el <br>
                <span class="text-[#7A4F2D] italic font-normal">Bienestar Animal</span>
            </h1>
            <p class="text-lg text-[#7A4F2D] mb-10 leading-relaxed max-w-2xl mx-auto">
                Portal oficial para el fomento de la adopción responsable, la gestión de colonias felinas y la protección de los derechos de los animales en nuestro municipio.
            </p>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/adopcion/perros" class="bg-[#7A4F2D] hover:bg-[#4A2810] text-[#F0DEC4] px-8 py-4 rounded-xl font-bold transition-all shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Conoce a nuestros perros
                </a>
                <a href="/adopcion/gatos" class="bg-white hover:bg-[#F0DEC4] text-[#4A2810] px-8 py-4 rounded-xl font-bold transition-all border border-[#7A4F2D]/20 shadow-sm flex items-center gap-2">
                    Gatos que buscan familia
                </a>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-20 px-4">
    <div class="text-center">
        <div class="text-3xl font-bold text-[#D94F3D] mb-1">Cero</div>
        <div class="text-[10px] uppercase tracking-widest font-bold text-[#7A4F2D]/60">Sacrificio Animal</div>
    </div>
    <div class="text-center border-l border-[#7A4F2D]/10">
        <div class="text-3xl font-bold text-[#4A2810] mb-1">100%</div>
        <div class="text-[10px] uppercase tracking-widest font-bold text-[#7A4F2D]/60">Identificados</div>
    </div>
    <div class="text-center border-l border-[#7A4F2D]/10">
        <div class="text-3xl font-bold text-[#D94F3D] mb-1">+300</div>
        <div class="text-[10px] uppercase tracking-widest font-bold text-[#7A4F2D]/60">Adopciones/Año</div>
    </div>
    <div class="text-center border-l border-[#7A4F2D]/10">
        <div class="text-3xl font-bold text-[#4A2810] mb-1">24h</div>
        <div class="text-[10px] uppercase tracking-widest font-bold text-[#7A4F2D]/60">Servicio de Recogida</div>
    </div>
</div>



<div class="mb-20">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
        <div>
            <span class="text-[#D94F3D] font-bold text-xs uppercase tracking-[3px] mb-2 block">Actualidad</span>
            <h2 class="text-3xl font-serif font-bold text-[#4A2810]">Últimas Noticias y Avisos</h2>
        </div>
        <a href="{{ route('noticias.public') }}" class="text-[#7A4F2D] font-bold text-[10px] uppercase tracking-widest flex items-center gap-2 group">
            Ver todas las noticias 
            <span class="bg-[#F0DEC4] w-8 h-8 rounded-full flex items-center justify-center group-hover:bg-[#D94F3D] group-hover:text-white transition-all transform group-hover:translate-x-1">→</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($noticias as $noticia)
            <article class="group bg-white rounded-3xl overflow-hidden border border-[#7A4F2D]/10 hover:shadow-xl transition-all duration-500 flex flex-col">
                <div class="relative h-48 overflow-hidden">
                    @if($noticia->imagen)
                        <img src="{{ asset('storage/' . $noticia->imagen) }}" alt="{{ $noticia->titulo }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full bg-[#F5E6D3] flex items-center justify-center text-2xl">📰</div>
                    @endif
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-white/90 backdrop-blur-sm text-[#4A2810] text-[9px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-lg shadow-sm">
                            {{ $noticia->created_at->format('d M, Y') }}
                        </span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-lg font-serif font-bold text-[#4A2810] mb-3 group-hover:text-[#D94F3D] transition-colors line-clamp-2">
                        {{ $noticia->titulo }}
                    </h3>
                    <p class="text-[#7A4F2D]/70 text-xs leading-relaxed mb-6 line-clamp-2">
                        {{ $noticia->resumen }}
                    </p>
                    <a href="{{ route('noticias.show', $noticia->slug) }}" class="mt-auto text-[#D94F3D] font-bold text-[10px] uppercase tracking-widest flex items-center gap-2">
                        Leer más <span>→</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white/50 border-2 border-dashed border-[#7A4F2D]/10 rounded-3xl py-12 text-center">
                <p class="text-[#7A4F2D]/50 italic text-sm font-serif">Próximamente publicaremos nuevas actualizaciones.</p>
            </div>
        @endforelse
    </div>
</div>

<div class="bg-[#7A4F2D] rounded-[2rem] p-10 md:p-16 mb-20 text-[#F5E6D3] flex flex-col md:flex-row items-center gap-12 relative overflow-hidden">
    <div class="absolute right-0 bottom-0 opacity-5 -mb-20 -mr-20">
        <svg class="w-80 h-80 fill-current" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z"/></svg>
    </div>

    <div class="md:w-1/2">
        <h2 class="text-3xl font-serif font-bold mb-6">Bienestar Animal</h2>
        <div class="space-y-4">
            <div class="flex gap-4">
                <div class="mt-1 text-[#E8937A]">✓</div>
                <p class="text-sm leading-relaxed italic opacity-90 text-balance">"Un animal no es un juguete, es un compromiso para toda su vida."</p>
            </div>
            <p class="text-sm opacity-80 leading-relaxed">
                Adoptar conlleva la responsabilidad de garantizar cuidados veterinarios, alimentación adecuada y, sobre todo, el tiempo y cariño que cada especie requiere. Conoce las pautas de convivencia municipal.
            </p>
        </div>
    </div>
    
    <div class="md:w-1/2 grid grid-cols-2 gap-4">
        <div class="bg-[#4A2810]/30 p-6 rounded-2xl border border-white/10">
            <div class="text-xl font-bold mb-1">Salud</div>
            <p class="text-xs opacity-60 italic">Vacunación y desparasitación.</p>
        </div>
        <div class="bg-[#4A2810]/30 p-6 rounded-2xl border border-white/10 text-balance">
            <div class="text-xl font-bold mb-1">Cuidado</div>
            <p class="text-xs opacity-60 italic">Respeto y protección animal.</p>
        </div>
    </div>
</div>

<div class="text-center py-20 relative">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-3xl font-serif font-bold text-[#4A2810] mb-4">¿Estás listo para ampliar la familia?</h2>
        <p class="text-[#7A4F2D]/70 mb-10">Muchos compañeros esperan en nuestro centro una segunda oportunidad. El proceso de adopción está supervisado por profesionales para asegurar la mejor compatibilidad.</p>
        
        <div class="inline-flex p-1 bg-[#F0DEC4] rounded-2xl gap-2">
            <a href="/adopcion/perros" class="bg-[#D94F3D] text-white px-8 py-4 rounded-xl font-bold shadow-xl hover:scale-105 transition-transform text-sm">
                Adoptar un perro
            </a>
            <a href="/adopcion/gatos" class="bg-[#4A2810] text-white px-8 py-4 rounded-xl font-bold shadow-xl hover:scale-105 transition-transform text-sm">
                Adoptar un gato
            </a>
        </div>
        
        <p class="mt-6 text-[10px] text-[#7A4F2D]/50 uppercase tracking-[2px] font-bold">Sin ánimo de lucro · Por un municipio animal friendly</p>
    </div>
</div>

@endsection