<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Finca extends Model
{
    protected $fillable = ['nombre', 'ubicacion', 'area_hectareas'];

    public function lotes()
    {
        return $this->hasMany(Lote::class);
    }
}