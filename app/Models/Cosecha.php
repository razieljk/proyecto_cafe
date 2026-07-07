<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cosecha extends Model
{
    protected $fillable = ['lote_id', 'trabajador_id', 'fecha', 'kg_recolectados', 'tipo_cafe'];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class);
    }

    public function pagos()
    {
        return $this->belongsToMany(Pago::class, 'cosecha_pago');
    }

    public function venta()
    {
        return $this->hasOne(Venta::class);
    }
}