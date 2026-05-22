<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ColoniaController;
use App\Http\Controllers\GatoController;
use App\Http\Controllers\PerroController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\MensajeGeneralController;
use Illuminate\Support\Facades\Route;

// --- ZONA PÚBLICA ---
Route::get('/', function () {
    // Importante: Asegúrate de que arriba del archivo web.php esté: use App\Models\Noticia;
    $noticias = \App\Models\Noticia::where('publicado', true)
                ->latest()
                ->take(3)
                ->get();

    return view('home', compact('noticias'));
})->name('home');

// Rutas para ciudadanos (Gatos)
Route::get('/adopcion/gatos', [ColoniaController::class, 'publicIndex'])->name('public.colonias');
Route::get('/adopcion/gatos/colonia/{colonia}', [ColoniaController::class, 'publicShow'])->name('public.colonias.show');

// Rutas para ciudadanos (Perros)
Route::get('/adopcion/perros', [PerroController::class, 'publicIndex'])->name('public.perros');

// Formulario de Contacto General
Route::get('/contacto', [MensajeGeneralController::class, 'index'])->name('contacto.index');
Route::post('/contacto', [MensajeGeneralController::class, 'store'])->name('contacto.general.store');

// Noticias públicas
Route::get('/noticias', [NoticiaController::class, 'publicIndex'])->name('noticias.public');
Route::get('/noticias/{noticia:slug}', [NoticiaController::class, 'show'])->name('noticias.show');

// Contacto específico adopción
Route::post('/contacto-adopcion', [ContactoController::class, 'store'])->name('contacto.store');

//Selección de idioma
Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['es', 'ca'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    return redirect()->back();
})->name('lang.switch');

// --- ZONA PRIVADA (AYUNTAMIENTO) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestión de Recursos Principales
    Route::resource('colonias', ColoniaController::class);
    Route::resource('perros', PerroController::class);
    Route::resource('gatos', GatoController::class);

    // Gestión de Fotos
    Route::post('/perros/{perro}/fotos', [FotoController::class, 'storePerro'])->name('perros.fotos.store');
    Route::post('/gatos/{gato}/fotos', [FotoController::class, 'storeGato'])->name('gatos.fotos.store');
    Route::delete('/fotos/{foto}', [FotoController::class, 'destroy'])->name('fotos.destroy');

    // Gestión de Usuarios
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('users.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');

    // Perfil de Usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Noticias admin
    Route::get('/admin/noticias', [NoticiaController::class, 'adminIndex'])->name('admin.noticias.index');
    Route::get('/admin/noticias/crear', [NoticiaController::class, 'create'])->name('admin.noticias.create');
    Route::post('/admin/noticias', [NoticiaController::class, 'store'])->name('admin.noticias.store');
    Route::get('/admin/noticias/{noticia}/editar', [NoticiaController::class, 'edit'])->name('admin.noticias.edit');
    Route::put('/admin/noticias/{noticia}', [NoticiaController::class, 'update'])->name('admin.noticias.update');
    Route::delete('/admin/noticias/{noticia}', [NoticiaController::class, 'destroy'])->name('admin.noticias.destroy');

    // Buzón de Solicitudes de Adopción
    Route::get('/admin/solicitudes', [ContactoController::class, 'index'])->name('admin.solicitudes.index');
    Route::patch('/admin/solicitudes/{solicitud}/leer', [ContactoController::class, 'markAsRead'])->name('admin.solicitudes.read');
    Route::delete('/admin/solicitudes/{solicitud}', [ContactoController::class, 'destroy'])->name('admin.solicitudes.destroy');

    // Buzón de Mensajes Generales
    Route::get('/admin/mensajes-generales', [MensajeGeneralController::class, 'adminIndex'])->name('admin.mensajes.index');
    Route::patch('/admin/mensajes-generales/{mensaje}/leer', [MensajeGeneralController::class, 'markAsRead'])->name('admin.mensajes.read');
    Route::delete('/admin/mensajes-generales/{mensaje}', [MensajeGeneralController::class, 'destroy'])->name('admin.mensajes.destroy');
});

require __DIR__.'/auth.php';