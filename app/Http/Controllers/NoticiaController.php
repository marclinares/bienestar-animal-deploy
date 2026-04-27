<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NoticiaController extends Controller
{

    // ─── PÚBLICO ─────────────────────────────────────────────────
    
    public function publicIndex()
    {
        // Obtenemos solo las publicadas para los ciudadanos
        $noticias = Noticia::where('publicado', true)->latest()->paginate(9);
        return view('noticias.index', compact('noticias'));
    }

    public function show(Noticia $noticia)
    {
        // Ver el detalle de una noticia
        return view('noticias.show', compact('noticia'));
    }


    // ─── ADMIN ───────────────────────────────────────────────────

    public function adminIndex()
    {
        $noticias = Noticia::latest()->paginate(10);
        return view('admin.noticias.index', compact('noticias'));
    }

    public function create()
    {
        return view('admin.noticias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'    => 'required|max:255',
            'resumen'   => 'required|max:500',
            'contenido' => 'required',
            'imagen'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $noticia = new Noticia();
        $noticia->titulo    = $request->titulo;
        $noticia->resumen   = $request->resumen;
        $noticia->contenido = $request->contenido;
        $noticia->slug      = Str::slug($request->titulo);
        $noticia->publicado = $request->has('publicado');

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('noticias', 'public');
            $noticia->imagen = $path;
        }

        $noticia->save();

        return redirect()->route('admin.noticias.index')
            ->with('success', '¡Noticia publicada correctamente!');
    }

    public function edit(Noticia $noticia)
    {
        return view('admin.noticias.edit', compact('noticia'));
    }

    public function update(Request $request, Noticia $noticia)
    {
        $request->validate([
            'titulo'    => 'required|max:255',
            'resumen'   => 'required|max:500',
            'contenido' => 'required',
            'imagen'    => 'nullable|image|max:2048',
        ]);

        $noticia->titulo    = $request->titulo;
        $noticia->resumen   = $request->resumen;
        $noticia->contenido = $request->contenido;
        $noticia->slug      = Str::slug($request->titulo);
        $noticia->publicado = $request->has('publicado');

        if ($request->hasFile('imagen')) {
            if ($noticia->imagen) {
                Storage::disk('public')->delete($noticia->imagen);
            }
            $noticia->imagen = $request->file('imagen')->store('noticias', 'public');
        }

        $noticia->save();

        return redirect()->route('admin.noticias.index')
            ->with('success', 'Noticia actualizada correctamente.');
    }

    public function destroy(Noticia $noticia)
    {
        if ($noticia->imagen) {
            Storage::disk('public')->delete($noticia->imagen);
        }
        $noticia->delete();

        return redirect()->route('admin.noticias.index')
            ->with('success', 'Noticia eliminada.');
    }
}