@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    <div class="mb-8 flex justify-between items-end">
        <div>
            <nav class="flex mb-4 text-[10px] font-bold uppercase tracking-widest text-[#7A4F2D]/40">
                <ol class="flex items-center space-x-2">
                    @foreach(explode(' / ', __('layout.admin_sol_breadcrumb')) as $i => $crumb)
                        @if($i > 0)<li>/</li>@endif
                        <li class="{{ $i === 1 ? 'text-[#D94F3D]' : '' }}">{{ trim($crumb) }}</li>
                    @endforeach
                </ol>
            </nav>
            <h1 class="text-3xl font-serif font-bold text-[#4A2810]">{{ __('layout.admin_sol_titulo') }}</h1>
            <p class="text-[#7A4F2D]/70 font-medium">{{ __('layout.admin_sol_subtitulo') }}</p>
        </div>

        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 bg-white border border-[#F0DEC4] px-6 py-3 rounded-2xl text-[#4A2810] font-bold text-xs uppercase tracking-widest hover:border-[#7A4F2D] hover:shadow-md transition-all">
            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            {{ __('layout.admin_sol_volver') }}
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl shadow-sm animate-fade-in flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-xl">✨</span>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-[#F0DEC4] shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F5E6D3]/30 text-[#7A4F2D] text-[10px] uppercase tracking-[2px] font-bold">
                        <th class="px-8 py-5 border-b border-[#F0DEC4]">{{ __('layout.admin_sol_th_estado') }}</th>
                        <th class="px-8 py-5 border-b border-[#F0DEC4]">{{ __('layout.admin_sol_th_interesado') }}</th>
                        <th class="px-8 py-5 border-b border-[#F0DEC4]">{{ __('layout.admin_sol_th_animal') }}</th>
                        <th class="px-8 py-5 border-b border-[#F0DEC4]">{{ __('layout.admin_sol_th_mensaje') }}</th>
                        <th class="px-8 py-5 border-b border-[#F0DEC4] text-right">{{ __('layout.admin_sol_th_acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0DEC4]">
                    @forelse($solicitudes as $solicitud)
                    <tr class="hover:bg-[#F5E6D3]/10 transition-colors {{ !$solicitud->leido ? 'bg-[#D94F3D]/5' : '' }}">
                        <td class="px-8 py-6">
                            @if(!$solicitud->leido)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#D94F3D] text-white rounded-full text-[9px] font-bold uppercase tracking-widest animate-pulse">
                                    {{ __('layout.admin_sol_nuevo') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-[9px] font-bold uppercase tracking-widest">
                                    {{ __('layout.admin_sol_gestionado') }}
                                </span>
                            @endif
                        </td>

                        <td class="px-8 py-6">
                            <div class="flex flex-col">
                                <span class="font-bold text-[#4A2810] text-sm">{{ $solicitud->nombre }}</span>
                                <span class="text-[11px] text-[#7A4F2D] opacity-80">{{ $solicitud->email }}</span>
                                @if($solicitud->telefono)
                                    <span class="text-[11px] font-bold text-[#D94F3D] mt-1 italic">📞 {{ $solicitud->telefono }}</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-8 py-6">
                            @if($solicitud->especie === 'gato')
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 px-3 py-1 rounded-lg text-[10px] font-bold uppercase border border-blue-100 shadow-sm w-fit">
                                        🐱 {{ __('layout.gatos_titulo') }}: {{ $solicitud->gato_nombre }}
                                    </span>
                                    @php
                                        $gatoVinculado = $gatosInfo[$solicitud->gato_nombre] ?? null;
                                    @endphp
                                    @if($gatoVinculado && $gatoVinculado->colonia)
                                        <span class="text-[10px] text-[#7A4F2D] font-bold flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            </svg>
                                            {{ __('layout.admin_sol_colonia') }} {{ $gatoVinculado->colonia->nombre }}
                                        </span>
                                    @else
                                        <span class="text-[9px] text-[#7A4F2D]/50 italic">{{ __('layout.admin_sol_sin_colonia') }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 px-3 py-1 rounded-lg text-[10px] font-bold uppercase border border-orange-100 shadow-sm w-fit">
                                    🐶 {{ __('layout.dash_mod_perros_titulo') }}: {{ $solicitud->gato_nombre }}
                                </span>
                            @endif

                            <span class="block text-[9px] text-[#7A4F2D]/50 mt-1 uppercase font-bold tracking-tighter">
                                {{ $solicitud->created_at->diffForHumans() }}
                            </span>
                        </td>

                        <td class="px-8 py-6">
                            <p class="text-xs text-[#4A2810] leading-relaxed max-w-xs italic">
                                "{{ $solicitud->mensaje }}"
                            </p>
                        </td>

                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                @if(!$solicitud->leido)
                                <form action="{{ route('admin.solicitudes.read', $solicitud) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="bg-white border border-[#F0DEC4] hover:border-[#D94F3D] hover:text-[#D94F3D] p-2 rounded-xl transition-all shadow-sm" title="{{ __('layout.admin_sol_marcar') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                @endif

                                <form action="{{ route('admin.solicitudes.destroy', $solicitud) }}" method="POST"
                                    onsubmit="return confirm('{{ __('layout.admin_sol_confirmar') }}')">
                                    @csrf @method('DELETE')
                                    <button class="bg-white border border-[#F0DEC4] hover:bg-red-50 hover:text-red-600 p-2 rounded-xl transition-all shadow-sm" title="{{ __('layout.admin_sol_borrar') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="text-6xl mb-4 opacity-20">📩</div>
                            <p class="text-[#7A4F2D] font-serif italic text-lg">{{ __('layout.admin_sol_vacio') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection