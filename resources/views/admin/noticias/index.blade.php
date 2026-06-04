@extends('layouts.app')

@section('content')
<div class="mb-10 flex items-center justify-between">
    <div>
        <a href="{{ route('dashboard') }}" class="text-marron text-xs font-bold uppercase tracking-widest hover:text-orange-600 transition-colors">{{ __('layout.admin_noticias_volver') }}</a>
        <h1 class="text-3xl font-serif font-bold text-chocolate mt-4">{{ __('layout.admin_noticias_titulo') }}</h1>
        <p class="text-marron/60 font-medium">{{ __('layout.admin_noticias_subtitulo') }}</p>
    </div>
    <a href="{{ route('admin.noticias.create') }}"
        class="flex items-center gap-2 bg-orange-600 hover:bg-[#4A2810] text-white text-xs font-bold uppercase tracking-widest px-6 py-3 rounded-xl transition-all shadow-lg">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round"/>
        </svg>
        {{ __('layout.admin_noticias_nueva') }}
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-2xl px-5 py-4 flex items-center gap-3">
        <span class="text-green-500 text-lg">✓</span>
        <p class="text-sm font-bold text-green-700">{{ session('success') }}</p>
    </div>
@endif

<div class="bg-white rounded-3xl border border-[#F0DEC4] shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-[#F5E6D3]/30 text-marron text-[10px] uppercase tracking-[2px] font-bold">
                    <th class="px-8 py-4">{{ __('layout.admin_noticias_th_titulo') }}</th>
                    <th class="px-8 py-4">{{ __('layout.admin_noticias_th_estado') }}</th>
                    <th class="px-8 py-4">{{ __('layout.admin_noticias_th_fecha') }}</th>
                    <th class="px-8 py-4 text-right">{{ __('layout.admin_noticias_th_acciones') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0DEC4]">
                @forelse($noticias as $noticia)
                <tr class="hover:bg-[#F5E6D3]/10 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-3">
                            @if($noticia->imagen)
                                <img src="{{ asset('storage/' . $noticia->imagen) }}"
                                    class="w-12 h-12 object-cover rounded-xl border border-[#F0DEC4]">
                            @else
                                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-xl">📰</div>
                            @endif
                            <div>
                                <span class="font-bold text-chocolate block">{{ $noticia->titulo }}</span>
                                <span class="text-marron/50 text-xs">{{ Str::limit($noticia->resumen, 60) }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        @if($noticia->publicado)
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold uppercase">{{ __('layout.admin_noticias_publicada') }}</span>
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-[10px] font-bold uppercase">{{ __('layout.admin_noticias_borrador') }}</span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-marron text-sm">
                        {{ $noticia->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('admin.noticias.edit', $noticia) }}"
                                class="text-marron hover:text-orange-600 transition-colors p-1" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"/>
                                </svg>
                            </a>
                            <form action="{{ route('admin.noticias.destroy', $noticia) }}" method="POST"
                                onsubmit="return confirm('{{ __('layout.admin_noticias_confirmar') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-marron hover:text-[#D94F3D] transition-colors p-1" title="Eliminar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-12 text-center text-marron/50 italic">
                        {{ __('layout.admin_noticias_vacia') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8 flex justify-center">
    {{ $noticias->links() }}
</div>

@endsection