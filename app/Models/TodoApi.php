<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TodoApi extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria',
        'cantidad',
        'precio',
        'fecha',
        'estado'
    ];
}