<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistroDiario extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'registros_diarios';

    protected $fillable = [
        'cliente_id',
        'fecha',
        'cerrado',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'fecha' => 'date',
            'cerrado' => 'boolean',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function registroItems(): HasMany
    {
        return $this->hasMany(RegistroItem::class, 'registro_diario_id');
    }
}
