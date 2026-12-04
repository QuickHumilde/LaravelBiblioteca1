<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Table('generos')]
class Genero extends Model
{
    protected $fillable = ['nombre'];
}
