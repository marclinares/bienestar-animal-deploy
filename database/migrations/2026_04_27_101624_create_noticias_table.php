<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('slug')->unique(); // Para URLs limpias como /noticias/campana-adopcion
            $table->text('resumen'); // Descripción corta para la tarjeta
            $table->longText('contenido'); // El texto completo de la noticia
            $table->string('imagen')->nullable(); // Ruta de la foto principal
            $table->boolean('publicado')->default(true); // Para poder ocultar noticias si es necesario
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};