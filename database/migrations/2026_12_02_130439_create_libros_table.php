<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table-> string('isbn', 13)->unique();
            $table-> string('titulo')->nullable(false)->index();
            $table-> text('sinopsis')->nullable();
            $table-> unsignedSmallInteger('anio_publicacion')->nullable();
            $table-> unsignedInteger('paginas')->nullable();
            $table-> decimal('precio', total: 8, places: 2)->default(00000000.00);
            $table-> string('idioma', 2)->default('es')->comment('código ISO 639-1');
            $table->boolean('disponible')->default(true);
            $table->foreignId('autor_id')->constrained('autores')->restrictOnDelete();
            $table->foreignId('editorial_id')->nullable()->constrained('editoriales')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
