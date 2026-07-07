<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    protected $fillable = ['finca_id', 'nombre', 'variedad', 'num_arboles', 'fecha_siembra'];

    public function finca()
    {
        return $this->belongsTo(Finca::class);
    }

    public function cosechas()
    {
        return $this->hasMany(Cosecha::class);
    }

    public function aplicaciones()
    {
        return $this->hasMany(Aplicacion::class);
    }
}