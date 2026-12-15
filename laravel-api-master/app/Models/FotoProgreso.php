<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoProgreso extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'fotos_progreso';

    protected $fillable = [
        'cliente_id',
        'fecha',
        'semana',
        'url',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'fecha' => 'date',
            'semana' => 'integer',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }
}
