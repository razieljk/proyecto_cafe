<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trabajador extends Model
{
    protected $table = 'trabajadores';

    protected $fillable = ['nombre', 'documento', 'telefono', 'tipo_contrato', 'tarifa_por_kg'];

    public function cosechas()
    {
        return $this->hasMany(Cosecha::class);
    }

    public function aplicaciones()
    {
        return $this->hasMany(Aplicacion::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }
}