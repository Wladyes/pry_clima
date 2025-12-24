<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clima extends Model
{
    use HasFactory;
    // Nombre de la tabla
    protected $table = 'climas';

    protected $fillable = [
        'ciudad',
        'latitud',
        'longitud',
        'temperatura',
        'humedad',
        'viento',
        'codigo_clima',
        'descripcion',
        'fecha_consulta'
    ];
      // Casts
    protected $casts = [
        'fecha_consulta' => 'datetime',
    ];
}
