<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';
    protected $fillable = [
        'isbn',
        'titulo',
        'sinopsis',
        'anio_publicacion',
        'paginas',
        'precio',
        'idioma',
        'disponible',
        'autor_id',
        'editorial_id'
    ];
}
