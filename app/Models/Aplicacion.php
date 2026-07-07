<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aplicacion extends Model
{
    protected $table = 'aplicaciones';

    protected $fillable = ['lote_id', 'trabajador_id', 'tipo', 'producto', 'cantidad', 'fecha', 'costo'];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class);
    }
}