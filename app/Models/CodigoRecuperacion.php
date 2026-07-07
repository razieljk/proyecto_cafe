<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodigoRecuperacion extends Model
{
    protected $table = 'codigos_recuperacion';

    protected $fillable = [
        'usuario_id',
        'codigo',
        'metodo',
        'expira_en',
        'usado',
    ];

    protected $casts = [
        'expira_en' => 'datetime',
        'usado'     => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function estaVigente(): bool
    {
        return !$this->usado && $this->expira_en->isFuture();
    }
}
