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
        Schema::create('socios', function (Blueprint $table) {
            $table->id();
            $table->string('dni', 9)->unique();
            $table-> string('nombre');
            $table-> string('apellidos');
            $table-> string('email')->unique();
            $table-> string('telefono')->unique();
            $table->enum('tipo',['alumno','profesor','personal'])->default('alumno');
            $table->timestamps('fecha_alta');
            $table->timestamps()->useCurrent()->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('socios');
    }
};
