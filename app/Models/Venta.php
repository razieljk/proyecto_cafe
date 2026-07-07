<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = ['cosecha_id', 'comprador', 'kg_vendidos', 'precio_por_kg', 'fecha_venta'];

    public function cosecha()
    {
        return $this->belongsTo(Cosecha::class);
    }
}