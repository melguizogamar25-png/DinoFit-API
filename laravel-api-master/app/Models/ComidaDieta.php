<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComidaDieta extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'comidas_dieta';

    protected $fillable = [
        'dieta_id',
        'alimento_id',
        'dia',
        'tipo_comida',
        'cantidad',
    ];

    protected function casts(): array
    {
        return [
            'dieta_id' => 'integer',
            'alimento_id' => 'integer',
            'cantidad' => 'float',
        ];
    }

    public function dieta(): BelongsTo
    {
        return $this->belongsTo(Dieta::class, 'dieta_id');
    }

    public function alimento(): BelongsTo
    {
        return $this->belongsTo(Alimento::class, 'alimento_id');
    }

    public function registroItems(): HasMany
    {
        return $this->hasMany(RegistroItem::class, 'comida_dieta_id');
    }
}
