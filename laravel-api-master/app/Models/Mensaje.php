<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mensaje extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'mensajes';

    protected $fillable = [
        'cliente_id',
        'contenido',
        'fecha_envio',
        'leido',
        'de_entrenador',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'fecha_envio' => 'datetime',
            'leido' => 'boolean',
            'de_entrenador' => 'boolean',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }
}
