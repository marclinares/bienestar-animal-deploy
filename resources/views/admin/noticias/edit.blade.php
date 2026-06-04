@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    
    <div class="mb-10">
        <a href="{{ route('admin.noticias.index') }}" class="text-marron text-xs font-bold uppercase tracking-widest hover:text-orange-600 transition-colors flex items-center gap-2">
            {{ __('layout.admin_noticias_edit_volver') }}
        </a>
        <h2 class="text-4xl font-serif font-bold text-chocolate mt-4">{{ __('layout.admin_noticias_edit_titulo') }}</h2>
        <p class="text-marron/60 mt-2 italic">{{ __('layout.admin_noticias_edit_subtitulo') }}</p>
    </div>

    <form action="{{ route('admin.noticias.update', $noticia) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-cremaClaro">
            <div class="grid grid-cols-1 gap-8">
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-[2px] text-marron/50 mb-3 ml-2">{{ __('layout.admin_noticias_edit_campo_titulo') }}</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $noticia->titulo) }}" required
                        class="w-full bg-cremaClaro/20 border-2 border-cremaClaro rounded-2xl p-4 focus:border-orange-500 focus:ring-0 outline-none text-chocolate font-medium transition-all">
                    @error('titulo') <p class="text-red-500 text-xs mt-2 ml-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-[2px] text-marron/50 mb-3 ml-2">{{ __('layout.admin_noticias_edit_campo_resumen') }}</label>
                    <textarea name="resumen" rows="2" required
                        class="w-full bg-cremaClaro/20 border-2 border-cremaClaro rounded-2xl p-4 focus:border-orange-500 focus:ring-0 outline-none text-chocolate transition-all">{{ old('resumen', $noticia->resumen) }}</textarea>
                    @error('resumen') <p class="text-red-500 text-xs mt-2 ml-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-[2px] text-marron/50 mb-3 ml-2">{{ __('layout.admin_noticias_edit_campo_contenido') }}</label>
                    <textarea name="contenido" rows="10" required
                        class="w-full bg-cremaClaro/20 border-2 border-cremaClaro rounded-2xl p-4 focus:border-orange-500 focus:ring-0 outline-none text-chocolate transition-all">{{ old('contenido', $noticia->contenido) }}</textarea>
                    @error('contenido') <p class="text-red-500 text-xs mt-2 ml-2">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-[2px] text-marron/50 mb-3 ml-2">{{ __('layout.admin_noticias_edit_campo_imagen') }}</label>
                        
                        @if($noticia->imagen)
                            <div class="mb-4 relative w-32 h-32">
                                <img src="{{ asset('storage/' . $noticia->imagen) }}" class="w-full h-full object-cover rounded-2xl border-2 border-cremaClaro">
                                <span class="absolute -top-2 -right-2 bg-chocolate text-white text-[10px] px-2 py-1 rounded-lg">{{ __('layout.admin_noticias_edit_imagen_actual') }}</span>
                            </div>
                        @endif

                        <div class="relative group">
                            <input type="file" name="imagen" accept="image/*"
                                class="w-full bg-cremaClaro/10 border-2 border-dashed border-cremaClaro rounded-2xl p-8 text-center cursor-pointer hover:border-orange-500 transition-colors file:hidden">
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none opacity-60">
                                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2"/></svg>
                                <span class="text-xs font-bold">{{ __('layout.admin_noticias_edit_imagen_cambiar') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center bg-orange-50/50 rounded-3xl p-6 border border-orange-100">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="publicado" value="1" class="w-6 h-6 rounded border-orange-300 text-orange-600 focus:ring-orange-500" 
                                {{ old('publicado', $noticia->publicado) ? 'checked' : '' }}>
                            <span class="ml-3">
                                <span class="block text-sm font-bold text-chocolate uppercase tracking-wide">{{ __('layout.admin_noticias_edit_publicado') }}</span>
                                <span class="block text-xs text-marron/60">{{ __('layout.admin_noticias_edit_publicado_desc') }}</span>
                            </span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-chocolate hover:bg-orange-600 text-white px-10 py-4 rounded-2xl font-bold uppercase tracking-widest text-sm transition-all shadow-xl active:scale-95">
                {{ __('layout.admin_noticias_edit_guardar') }}
            </button>
        </div>
    </form>
</div>
@endsection