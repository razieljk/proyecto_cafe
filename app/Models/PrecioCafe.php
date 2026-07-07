<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrecioCafe extends Model
{
    protected $table = 'precios_cafe';

    protected $fillable = ['fecha', 'precio_por_kg', 'tipo_cafe'];
}