<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('editoriales')]
class Editorial extends Model
{
    protected $fillable = ['nombre'];
}
