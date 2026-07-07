<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = ['trabajador_id', 'monto', 'fecha_pago', 'estado'];

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class);
    }

    public function cosechas()
    {
        return $this->belongsToMany(Cosecha::class, 'cosecha_pago');
    }
}